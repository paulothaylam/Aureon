<div align="center">
<img src="./assets/images/aureon.gif" style="display: block; margin: 0 auto; width: 100%;"> </img>

<h1> AUREON – Ecossistema Inteligente de Conexão Acadêmica </h1> 
</div>

### Sobre o Aureon
O projeto Aureon é um trabalho desenvolvido para apresentação do **Projeto Interdisciplinar*** para o professor **Edilson** da faculdade Ceuma de **Engenharia da Computação** no turno da manhã
<br><br>
Participantes desse projeto: 
- Iasmin
- Paulo Thaylam
- Alef Oliveir
<br>

## Introdução

Com o avanço da tecnologia e o crescimento do ensino superior, observa-se que muitos estudantes enfrentam dificuldades acadêmicas, falta de orientação profissional e limitações financeiras para acesso a cursos complementares. Paralelamente, diversos alunos possuem habilidades e conhecimentos que poderiam ser compartilhados.
<br>
Diante desse cenário, foi desenvolvido o Aureon, uma plataforma web inteligente que promove a troca colaborativa de habilidades entre universitários, integrando sistema de recomendação acadêmica, segurança avançada e experiência humanizada.</p>
<p>O projeto foi construído utilizando tecnologias amplamente utilizadas no desenvolvimento web, atendendo aos requisitos técnicos estabelecidos.
<br>

## Objetivo Geral

Desenvolver uma plataforma web segura e inteligente que conecte universitários para troca de habilidades e ofereça orientação acadêmica personalizada, promovendo economia colaborativa e redução de barreiras educacionais.

---

## Guia para rodar em outra máquina (passo a passo)

Este projeto não abre “sozinho” como um ficheiro `.exe`. O site e o assistente com Gemini precisam do **Node.js** e de um ficheiro **`.env`** na pasta do projeto. Abaixo está a ordem recomendada para quem não costuma usar terminal.

### 1. Instalar Node.js (o `npm` vem junto)

1. Aceda a [https://nodejs.org/](https://nodejs.org/) e descarregue a versão **LTS** (recomendada).
2. Execute o instalador e aceite as opções por defeito (isso adiciona `node` e `npm` ao sistema).
3. Feche e volte a abrir o terminal (PowerShell, CMD ou Terminal no Linux/macOS).
4. Confirme que instalou corretamente, escrevendo no terminal:
   - `node -v` → deve mostrar algo como `v22.x` ou `v20.x` (precisa ser **18 ou superior**).
   - `npm -v` → deve mostrar a versão do npm.

Se estes comandos não forem reconhecidos, o Node não ficou no PATH; reinstale ou reinicie o computador e tente outra vez.

### 2. Colocar o código do Aureon na máquina

- Se recebeu um **ZIP**, extraia para uma pasta (ex.: `Documentos/Aureon`).
- Se usa **Git**: clone o repositório e entre na pasta do projeto no terminal (`cd` até à pasta onde está o `package.json`).

### 3. Instalar as dependências do projeto

Na pasta do projeto (a mesma onde existem `package.json` e `server.mjs`), no terminal:

```bash
npm install
```

Espere terminar sem erros. Isto descarrega bibliotecas locais (por exemplo Express) para a pasta `node_modules/`. Essa pasta **não** deve ser editada à mão; o `npm install` trata disso.

### 4. Criar o ficheiro `.env` (sem comprometer a segurança)

A chave da API **não** deve ir para o GitHub, para capturas de ecrã nem para conversas de chat. O repositório traz só o modelo em **`.env.example`** (sem segredos).

1. Na raiz do projeto, **duplique** o ficheiro `.env.example` e renomeie a cópia para **`.env`** (com ponto no início, sem `.txt` no fim no Windows — no Explorador pode ser preciso guardar como “todo o tipo” ou usar o VS Code/Cursor para criar `.env`).
2. Abra o `.env` num editor de texto.
3. Na linha `GEMINI_API_KEY=`, **cole só a tua chave** depois do `=`, sem aspas e sem espaços à volta. Guarda o ficheiro.

O `.env` já está listado no `.gitignore`: se fizeres `git add` por hábito, o Git **não** deve incluir o `.env`. Mesmo assim, **nunca** faças commit de ficheiros com chave.

### 5. Obter a chave Gemini (Google AI Studio)

1. Com uma conta Google, aceda a [Google AI Studio — API keys](https://aistudio.google.com/apikey).
2. Crie uma chave de API e **copie** o valor mostrado **uma vez**; guarde-o só no teu `.env` local.
3. Opcional: no `.env`, a linha `GEMINI_MODEL=gemini-2.5-flash` pode ser ajustada; o servidor tenta outros modelos se o primeiro falhar (ver `MODEL_FALLBACKS` em `server.mjs`).

### 6. Iniciar o servidor e abrir o site

No terminal, ainda na pasta do projeto:

```bash
npm start
```

Deve aparecer uma mensagem com **http://localhost:8080/**. Abra esse endereço no navegador.

- **Com chave válida no `.env`:** o assistente pode usar o Gemini (o navegador **não** recebe a chave; só o servidor a usa ao chamar a Google).
- **Sem chave ou com servidor errado:** o chat funciona em **modo FAQ** (respostas fixas).

Para ver se o servidor “vê” a chave **sem a mostrar** no ecrã, no terminal (com o `npm start` a correr noutra janela ou após testar):

```bash
curl -s http://localhost:8080/api/health
```

Se a chave estiver configurada, deve aparecer `"geminiConfigured":true` (o JSON **não** inclui a chave).

### Abrir só o HTML sem Node (limitação)

Pode abrir `index.html` com outro servidor estático ou por ficheiro, mas **o chat com Gemini não funcionará** como no ambiente completo: use sempre **`npm start`** para testar o fluxo real.

### Problema: “EADDRINUSE” / porta 8080 em uso

Significa que **outro programa** (muitas vezes outro `npm start` antigo) já usa a porta 8080.

- Pare o outro terminal onde o Node está a correr (**Ctrl+C**), ou
- No `.env`, defina outra porta, por exemplo `PORT=8081`, guarde, e volte a correr `npm start`; depois abra **http://localhost:8081/**.

---

## Organização do projeto (pastas)

- **`index.html`** — página principal na raiz.
- **`server.mjs`** — servidor Node: serve ficheiros públicos e faz de “ponte” segura para a API Gemini.
- **`src/styles/`** — CSS (`reset.css`, `mainStyle.css`).
- **`src/scripts/`** — JavaScript da página (`featuredCards.js`, `chatbot.js`).
- **`assets/fonts/`** e **`assets/images/`** — fontes e imagens (incluindo subpastas usadas pelos cards).

Ficheiros sensíveis ou de configuração local (como **`.env`**) ficam na raiz do projeto mas **não** são servidos como páginas web pelo `server.mjs` (só são lidos pelo Node).

---

## Segurança e a chave da API (resumo honesto)

**O que está bem para trabalho local e demonstração**

- A chave vive no **`.env`**, que não deve ir para o repositório.
- O **navegador nunca recebe** a chave: o site chama **`/api/chat`** no mesmo servidor; quem fala com a Google é o **Node**.
- O servidor **não expõe** a pasta inteira do disco como site; só as rotas públicas **`/assets`**, **`/src`** e a página inicial, para não servir ficheiros como `server.mjs` ou `package.json` como se fossem páginas.
- Existe um **limite simples de pedidos** por IP em `/api/chat` para reduzir abuso acidental se o servidor estiver acessível.

**O que continua responsabilidade tua**

- **Não partilhes** o `.env` nem captures ecrã com a chave visível.
- Se colocares o computador **acessível na Internet** sem firewall, **qualquer pessoa** que consiga falar com o teu `npm start` pode usar a tua cota de API através do `/api/chat`. Para uso em casa ou escola na mesma rede fechada, o risco é menor; para produção seriam precisas medidas extra (login, hospedagem gerida, etc.).

**Produção:** com `NODE_ENV=production`, o servidor devolve mensagens de erro mais genéricas ao cliente (menos detalhes internos da API).

---

## Rodar localmente (resumo rápido)

| Passo | Comando ou ação |
|--------|------------------|
| Instalar Node | [nodejs.org](https://nodejs.org/) LTS, versão ≥ 18 |
| Dependências | `npm install` |
| Configurar chave | Copiar `.env.example` → `.env`, preencher `GEMINI_API_KEY=` |
| Subir o site | `npm start` → abrir **http://localhost:8080/** |

Modelo: use um ID atual em `GEMINI_MODEL` (ex.: `gemini-2.5-flash`); IDs antigos podem falhar na API `v1beta`.

<h3 align="center">  <a href="https://paulothaylam.github.io/Aureon/">Clique para acessar o <strong> prototipo do Aureon </strong></a> </h3>
