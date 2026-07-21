# Hospedando projetos em Node.js

Aplicações Node.js "tradicionais" (um servidor Express, Fastify, NestJS, etc., que fica em execução contínua ouvindo requisições) precisam de uma plataforma que mantenha um **processo ativo** — diferente de sites estáticos, que apenas entregam arquivos prontos. GitHub Pages, Cloudflare Pages e Netlify (fora de funções serverless específicas) não atendem a esse caso. As opções abaixo foram feitas exatamente para isso.

## Render

**Para que serve:** hospedar serviços web (APIs, backends completos), sites estáticos e até cron jobs, com deploy automático a partir do GitHub.

**Vantagens:**
- Plano gratuito para "Web Services" com build e deploy automáticos a cada push.
- Certificado HTTPS automático.
- Suporta Docker, além de detecção automática de projetos Node.js.

**Limitações do plano gratuito:**
- O serviço "dorme" após um período de inatividade (cold start): a primeira requisição após esse período demora alguns segundos a mais para responder.
- Recursos de CPU/RAM limitados, adequados para projetos pequenos e médios.

**Quando vale a pena:** APIs pessoais, projetos de portfólio, protótipos e MVPs.

**Passo a passo:**
1. Crie uma conta em [render.com](https://render.com) usando seu GitHub.
2. Clique em **New > Web Service** e selecione o repositório do projeto.
3. Defina o **Build Command** (ex.: `npm install`) e o **Start Command** (ex.: `node index.js` ou `npm start`).
4. Cadastre as variáveis de ambiente necessárias na seção **Environment**.
5. Clique em **Create Web Service**. O Render fará o build e disponibilizará uma URL pública.

---

## Railway

**Para que serve:** hospedar backends completos (Node.js, Python, etc.) e bancos de dados, com uma experiência de deploy muito simples.

**Vantagens:**
- Interface moderna, com provisionamento rápido de bancos de dados (PostgreSQL, MySQL, Redis) junto com o serviço.
- Deploy automático a partir do GitHub.
- Boa opção para projetos com múltiplos serviços conectados (ex.: API + banco de dados).

**Limitações do plano gratuito:**
- Créditos mensais limitados (o plano gratuito funciona por um saldo de uso, não é ilimitado).
- Após o consumo dos créditos, o serviço pode ser pausado até o próximo ciclo ou mediante upgrade.

**Quando vale a pena:** projetos que precisam de banco de dados e backend juntos, provisionados rapidamente.

**Passo a passo:**
1. Crie uma conta em [railway.app](https://railway.app) usando seu GitHub.
2. Clique em **New Project > Deploy from GitHub repo** e selecione o repositório.
3. O Railway detecta automaticamente projetos Node.js e configura o build/start a partir do `package.json`.
4. Cadastre variáveis de ambiente na aba **Variables** do serviço.
5. Após o deploy, gere um domínio público na aba **Settings > Networking > Generate Domain**.

---

## Dica de estrutura para projetos Node.js

Certifique-se de que o `package.json` tenha um script `start` definido, por exemplo:

```json
{
  "scripts": {
    "start": "node index.js"
  }
}
```

Isso permite que a maioria das plataformas de hospedagem detecte automaticamente como iniciar sua aplicação.
