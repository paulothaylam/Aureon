/**
 * Servidor local do Aureon: entrega o site estático e faz proxy seguro para a Gemini API
 * (a chave fica só em .env, nunca no navegador). Alinhado ao restante do projeto: Node ESM + Express.
 *
 * Ordem das rotas: `express.json` → `/api/*` → ficheiros em `/assets` e `/src` → `index.html` em `/` e `/index.html`.
 */
import dotenv from 'dotenv';
import express from 'express';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const envPath = path.join(__dirname, '.env');
dotenv.config({ path: envPath, override: true });

const app = express();
const PORT = Number(process.env.PORT) || 8080;
const GEMINI_API_KEY = String(process.env.GEMINI_API_KEY || '')
    .replace(/^\uFEFF/, '')
    .trim()
    .replace(/^["']|["']$/g, '');
const GEMINI_MODEL = String(process.env.GEMINI_MODEL || 'gemini-2.5-flash').trim() || 'gemini-2.5-flash';

/** Ordem de tentativa se o modelo do .env falhar (nome antigo, sem suporte ou cota só noutro ID). */
const MODEL_FALLBACKS = [
  'gemini-2.5-flash',
  'gemini-2.0-flash',
  'gemini-2.0-flash-lite',
  'gemini-2.5-flash-lite',
];

function modelTryOrder(primary) {
  const out = [];
  const seen = new Set();
  for (const m of [primary, ...MODEL_FALLBACKS]) {
    const id = String(m || '').trim();
    if (!id || seen.has(id)) continue;
    seen.add(id);
    out.push(id);
  }
  return out;
}

function isRetryableModelOrQuota(data, httpStatus) {
  const msg = String(data?.error?.message || '');
  const status = String(data?.error?.status || '');
  if (httpStatus === 404) return true;
  if (status === 'NOT_FOUND') return true;
  if (/not found|is not supported for generateContent|invalid model/i.test(msg)) return true;
  if (httpStatus === 429) return true;
  if (status === 'RESOURCE_EXHAUSTED') return true;
  if (/quota|rate limit|exceeded your current quota|free_tier/i.test(msg)) return true;
  return false;
}

// #region Prompt do assistente (mesmo discurso do README / protótipo)
const SYSTEM_INSTRUCTION = `Você é o assistente do Aureon, protótipo de plataforma web para universitários trocarem habilidades e orientação acadêmica.
Seja breve, cordial e em português do Brasil. Não invente funcionalidades que não existem: hoje é só página estática com chat de demonstração.
Se perguntarem algo fora do escopo educacional/comunidade, responda educadamente e ofereça ajuda dentro do tema Aureon.`;
// #endregion

const MAX_MESSAGES = 24;
const MAX_TEXT_PER_PART = 8000;

/** Limite simples por IP para /api/chat (evita gasto abusivo da chave Gemini se o servidor for exposto). */
const CHAT_RATE_WINDOW_MS = 60_000;
const CHAT_RATE_MAX = 48;
const chatRateByIp = new Map();

function allowChatRate(ip) {
  const now = Date.now();
  let row = chatRateByIp.get(ip);
  if (!row || now - row.t > CHAT_RATE_WINDOW_MS) {
    chatRateByIp.set(ip, { n: 1, t: now });
    return true;
  }
  row.n += 1;
  if (row.n > CHAT_RATE_MAX) return false;
  chatRateByIp.set(ip, row);
  return true;
}

function clientIp(req) {
  const x = req.headers['x-forwarded-for'];
  if (typeof x === 'string' && x.trim()) return x.split(',')[0].trim();
  return req.socket?.remoteAddress || 'unknown';
}

app.use(express.json({ limit: '256kb' }));

// #region GET /api/health — diagnóstico local (confirma se o .env foi lido; não expõe a chave)
app.get('/api/health', (_req, res) => {
  res.json({
    ok: true,
    geminiConfigured: Boolean(GEMINI_API_KEY),
    model: GEMINI_MODEL,
  });
});
// #endregion

// #region Conversão do histórico do chat (frontend) para o formato da API Gemini
function toGeminiContents(messages) {
  const contents = [];
  for (const m of messages) {
    const role = m.role === 'assistant' || m.role === 'model' ? 'model' : 'user';
    const text = String(m.text || '').slice(0, MAX_TEXT_PER_PART);
    if (!text.trim()) continue;
    contents.push({ role, parts: [{ text }] });
  }
  return contents;
}
// #endregion

// #region POST /api/chat — proxy para Google Generative Language API
app.post('/api/chat', async (req, res) => {
  const ip = clientIp(req);
  if (!allowChatRate(ip)) {
    return res.status(429).json({
      error: 'rate_limit',
      message: 'Muitas mensagens em pouco tempo. Aguarde cerca de um minuto e tente de novo.',
    });
  }

  if (!GEMINI_API_KEY) {
    return res.status(503).json({
      error: 'missing_key',
      message: 'Configure GEMINI_API_KEY no arquivo .env e reinicie o servidor.',
    });
  }

  const messages = req.body?.messages;
  if (!Array.isArray(messages) || messages.length === 0) {
    return res.status(400).json({ error: 'invalid_body', message: 'Envie { messages: [{ role, text }, ...] }.' });
  }

  if (messages.length > MAX_MESSAGES) {
    return res.status(400).json({ error: 'too_long', message: 'Histórico excede o limite do protótipo.' });
  }

  const contents = toGeminiContents(messages);
  if (contents.length === 0 || contents[contents.length - 1].role !== 'user') {
    return res.status(400).json({
      error: 'invalid_turns',
      message: 'A última mensagem deve ser do usuário.',
    });
  }

  const body = {
    systemInstruction: { parts: [{ text: SYSTEM_INSTRUCTION }] },
    contents,
    generationConfig: {
      temperature: 0.7,
      maxOutputTokens: 1024,
    },
  };

  const modelsTried = modelTryOrder(GEMINI_MODEL);
  let lastProblem = '';

  try {
    for (let mi = 0; mi < modelsTried.length; mi++) {
      const modelId = modelsTried[mi];
      const url = `https://generativelanguage.googleapis.com/v1beta/models/${encodeURIComponent(
        modelId
      )}:generateContent?key=${encodeURIComponent(GEMINI_API_KEY)}`;

      const r = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body),
      });

      const data = await r.json().catch(() => ({}));

      if (r.ok) {
        const text =
          data?.candidates?.[0]?.content?.parts
            ?.map((p) => p.text)
            .filter(Boolean)
            .join('') || '';

        if (!text) {
          const block = data?.candidates?.[0]?.finishReason;
          lastProblem = block
            ? `Resposta vazia (finishReason: ${block}).`
            : 'Resposta vazia do modelo.';
          if (mi < modelsTried.length - 1) {
            console.warn(`Gemini: modelo ${modelId} devolveu resposta vazia. A tentar o próximo…`);
            continue;
          }
          return res.status(502).json({
            error: 'empty_response',
            message: lastProblem,
          });
        }

        return res.json({ reply: text.trim(), modelUsed: modelId });
      }

      const msg =
        data?.error?.message ||
        (typeof data === 'string' ? data : null) ||
        `Erro HTTP ${r.status}`;
      lastProblem = msg;

      const retry = isRetryableModelOrQuota(data, r.status);
      if (retry && mi < modelsTried.length - 1) {
        console.warn(`Gemini: modelo ${modelId} falhou (${r.status}). A tentar o próximo da lista…`);
        continue;
      }

      const safeMsg =
        process.env.NODE_ENV === 'production'
          ? 'O assistente não pôde responder agora. Tente mais tarde.'
          : msg;
      return res.status(502).json({ error: 'gemini_error', message: safeMsg });
    }

    return res.status(502).json({
      error: 'gemini_error',
      message:
        process.env.NODE_ENV === 'production'
          ? 'O assistente não pôde responder agora. Tente mais tarde.'
          : lastProblem || 'Nenhum modelo da lista respondeu.',
    });
  } catch (err) {
    return res.status(502).json({
      error: 'network',
      message:
        process.env.NODE_ENV === 'production'
          ? 'Falha de rede ao contatar o assistente.'
          : err instanceof Error
            ? err.message
            : 'Falha ao contatar a API do Gemini.',
    });
  }
});
// #endregion

// Só expõe pastas públicas (não serve server.mjs, package.json, .env*, etc.)
app.use('/assets', express.static(path.join(__dirname, 'assets')));
app.use('/src', express.static(path.join(__dirname, 'src')));

app.get(['/', '/index.html'], (_req, res) => {
  res.sendFile(path.join(__dirname, 'index.html'));
});

const server = app.listen(PORT, () => {
  console.log(`Aureon em http://localhost:${PORT}/`);
  if (GEMINI_API_KEY) {
    console.log(`Gemini: chave carregada do .env (modelo ${GEMINI_MODEL}).`);
  } else {
    console.warn('Aviso: GEMINI_API_KEY vazia ou ausente. O chat no navegador cairá no modo FAQ.');
    console.warn(`Arquivo esperado: ${envPath}`);
    console.warn(`Existe? ${fs.existsSync(envPath) ? 'sim' : 'não — crie o ficheiro .env nesta pasta'}`);
    console.warn('Use o ficheiro .env (não só .env.example), linha: GEMINI_API_KEY=sua_chave');
    console.warn('Reinicie o servidor após guardar o .env (Ctrl+C e npm start).');
  }
});

server.on('error', (err) => {
  if (err && err.code === 'EADDRINUSE') {
    console.error(
      `Porta ${PORT} em uso. Pare o outro processo (Ctrl+C noutro terminal) ou defina PORT=8081 (ou outra) no .env.`
    );
  } else {
    console.error(err);
  }
  process.exit(1);
});
