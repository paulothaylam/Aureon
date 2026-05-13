(function () {
    // #region Chat: tenta POST /api/chat (Gemini no servidor); se falhar ou não houver chave, usa FAQ abaixo.
    const faqRules = [
        {
            keywords: ['curso', 'cursos', 'aula', 'estudar', 'aprender'],
            reply:
                'No Aureon você explora cursos e trilhas para desenvolver habilidades com outros universitários. Neste protótipo, a área “Cursos em destaque” mostra o tipo de conteúdo que a plataforma pode reunir.',
        },
        {
            keywords: ['habilidade', 'habilidades', 'trocar', 'troca', 'ensinar', 'compartilhar'],
            reply:
                'A ideia central é a troca colaborativa: quem domina um tema pode ajudar quem quer aprender, e vice-versa — fortalecendo a comunidade e reduzindo barreiras de acesso.',
        },
        {
            keywords: ['como funciona', 'funciona', 'o que é', 'explic', 'plataforma'],
            reply:
                'O Aureon conecta universitários para orientação e troca de conhecimento. Você explora interesses, encontra pessoas com perfis complementares e evolui com apoio da comunidade (recomendações e segurança entram nas próximas versões).',
        },
        {
            keywords: ['segurança', 'seguro', 'privacidade', 'dados', 'lgpd'],
            reply:
                'Segurança e privacidade fazem parte da visão do produto. Neste MVP ainda não há login nem armazenamento de dados — a versão completa deve incluir boas práticas de conta e proteção de informações.',
        },
        {
            keywords: ['conta', 'cadastr', 'registr', 'entrar', 'login'],
            reply:
                'Os botões “Entrar” e “Criar Conta” estão no layout para o fluxo futuro. Ainda não há autenticação nesta página; serve para demonstrar a experiência planejada.',
        },
        {
            keywords: ['recomenda', 'orienta', 'carreira', 'dúvida acadêmica'],
            reply:
                'O objetivo é oferecer orientação acadêmica personalizada e sugestões alinhadas ao seu perfil. Isso será refinado quando houver perfil de usuário e dados estruturados.',
        },
        {
            keywords: ['olá', 'ola', 'oi', 'hey', 'bom dia', 'boa tarde', 'boa noite'],
            reply: 'Olá! Sou o assistente do protótipo Aureon. Pergunte sobre cursos, habilidades, como funciona ou segurança.',
        },
    ];

    const fallbackReply =
        'Ainda não tenho essa informação detalhada neste protótipo. Experimente perguntar sobre: cursos, habilidades, como funciona, segurança ou criar conta.';

    const toggleBtn = document.getElementById('aureon-chat-toggle');
    const panel = document.getElementById('aureon-chat-panel');
    const closeBtn = document.getElementById('aureon-chat-close');
    const messagesEl = document.getElementById('aureon-chat-messages');
    const form = document.getElementById('aureon-chat-form');
    const input = document.getElementById('aureon-chat-input');

    if (!toggleBtn || !panel || !closeBtn || !messagesEl || !form || !input) return;

    let greetingShown = false;
    /** @type {{ role: 'user' | 'assistant', text: string }[]} */
    let geminiTurns = [];
    let geminiActive = false;
    let geminiUnavailable = false;

    function normalize(text) {
        return text
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    }

    function appendMessage(role, text) {
        const row = document.createElement('div');
        row.className = 'aureon-chat-msg aureon-chat-msg--' + (role === 'user' ? 'user' : 'bot');
        const bubble = document.createElement('p');
        bubble.className = 'aureon-chat-bubble';
        bubble.textContent = text;
        row.appendChild(bubble);
        messagesEl.appendChild(row);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function matchReply(userText) {
        const n = normalize(userText);
        for (let i = 0; i < faqRules.length; i++) {
            const rule = faqRules[i];
            for (let j = 0; j < rule.keywords.length; j++) {
                const kw = normalize(rule.keywords[j]);
                if (kw && n.includes(kw)) return rule.reply;
            }
        }
        return fallbackReply;
    }

    async function fetchHealth() {
        try {
            const r = await fetch('/api/health');
            const d = await r.json().catch(function () {
                return {};
            });
            return { ok: r.ok, data: d };
        } catch (_err) {
            return { ok: false, data: {} };
        }
    }

    async function clearGeminiUnavailableIfServerReady() {
        if (!geminiUnavailable) return;
        const { ok, data } = await fetchHealth();
        if (ok && data && data.geminiConfigured) geminiUnavailable = false;
    }

    async function showGreetingIfNeeded() {
        if (greetingShown) return;
        greetingShown = true;
        appendMessage('bot', 'Olá! Sou o assistente do Aureon (versão demonstração).');

        let second =
            'Verificando o servidor… Se você abriu com `npm start` e configurou o `.env`, já uso o Gemini; caso contrário, respondo pelo modo FAQ.';

        const { ok, data } = await fetchHealth();
        if (ok && data && data.geminiConfigured) {
            geminiUnavailable = false;
            second =
                'Gemini está ativo neste servidor (modelo ' +
                String(data.model || '—') +
                '). Pode perguntar sobre o Aureon, cursos ou troca de habilidades.';
        } else if (ok) {
            second =
                'O servidor está no ar, mas não há `GEMINI_API_KEY` no `.env` (ou está vazia). Adicione a chave do Google AI Studio, salve e reinicie com `npm start`. Enquanto isso, uso respostas fixas de FAQ.';
        } else {
            second =
                'Não consegui falar com o servidor (por exemplo, se você abriu o `index.html` sem `npm start`). Use http://localhost:8080 após `npm start` para o Gemini; senão, respondo em modo FAQ.';
        }

        appendMessage('bot', second);
    }

    function openPanel() {
        panel.hidden = false;
        toggleBtn.setAttribute('aria-expanded', 'true');
        void showGreetingIfNeeded();
        input.focus();
    }

    function closePanel() {
        panel.hidden = true;
        toggleBtn.setAttribute('aria-expanded', 'false');
        toggleBtn.focus();
    }

    /**
     * @param {{ role: 'user' | 'assistant', text: string }[]} base
     * @param {string} userText
     */
    async function fetchGeminiReply(base, userText) {
        const messages = base.concat([{ role: 'user', text: userText }]);
        const r = await fetch('/api/chat', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ messages }),
        });
        const data = await r.json().catch(function () {
            return {};
        });
        if (!r.ok) {
            const msg =
                (data && data.message) ||
                (data && data.error) ||
                (r.status === 404
                    ? 'Rota /api/chat não encontrada. Use o servidor do projeto (`npm start`), não apenas `python -m http.server`.'
                    : 'Falha ao falar com o assistente (HTTP ' + r.status + ').');
            const err = new Error(msg);
            err.code = data && data.error;
            err.status = r.status;
            throw err;
        }
        if (!data.reply) throw new Error('Resposta inválida do servidor.');
        return String(data.reply);
    }

    async function handleSend(e) {
        e.preventDefault();
        const trimmed = input.value.trim();
        if (!trimmed) return;
        appendMessage('user', trimmed);
        input.value = '';

        await clearGeminiUnavailableIfServerReady();

        if (geminiUnavailable) {
            appendMessage('bot', matchReply(trimmed));
            return;
        }

        const hadGeminiBeforeSend = geminiActive;

        try {
            const reply = await fetchGeminiReply(geminiTurns, trimmed);
            geminiActive = true;
            geminiTurns.push(
                { role: 'user', text: trimmed },
                { role: 'assistant', text: reply }
            );
            appendMessage('bot', reply);
        } catch (err) {
            if (!hadGeminiBeforeSend && err && err.status === 503 && err.code === 'missing_key') {
                geminiUnavailable = true;
                appendMessage(
                    'bot',
                    'Modo FAQ: o servidor ainda não vê `GEMINI_API_KEY` no ficheiro `.env` ao lado de `server.mjs`. Confirme o nome exato da variável, guarde o ficheiro, pare o servidor (Ctrl+C) e execute `npm start` de novo. Se já corrigir, envie outra mensagem ou atualize a página (F5).\n\n' +
                        matchReply(trimmed)
                );
                return;
            }
            if (!hadGeminiBeforeSend) {
                const hint =
                    err && typeof err.message === 'string'
                        ? 'Não consegui usar o Gemini: ' + err.message + '\n\n'
                        : 'Não consegui usar o Gemini agora.\n\n';
                appendMessage('bot', hint + matchReply(trimmed));
                return;
            }
            const msg =
                err && typeof err.message === 'string'
                    ? err.message
                    : 'Erro desconhecido ao contatar o assistente.';
            appendMessage('bot', 'Algo deu errado: ' + msg + ' Tente de novo em instantes.');
        }
    }

    toggleBtn.addEventListener('click', function () {
        if (panel.hidden) openPanel();
        else closePanel();
    });

    closeBtn.addEventListener('click', closePanel);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !panel.hidden) closePanel();
    });

    form.addEventListener('submit', handleSend);
})();
