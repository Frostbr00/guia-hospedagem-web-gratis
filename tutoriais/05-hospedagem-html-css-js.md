# Hospedando projetos em HTML, CSS e JavaScript

Projetos escritos apenas em HTML, CSS e JavaScript "puro" (sem backend) são chamados de **sites estáticos**: o navegador do visitante recebe exatamente os arquivos que você escreveu, sem nenhum processamento no servidor. Isso os torna os mais fáceis e baratos de hospedar — praticamente todas as plataformas abaixo oferecem planos gratuitos generosos para esse tipo de projeto.

## GitHub Pages

**Para que serve:** publicar sites estáticos diretamente a partir de um repositório do GitHub.

**Vantagens:**
- Totalmente gratuito e integrado ao GitHub, sem precisar criar conta em outro serviço.
- Deploy automático a cada `git push`.
- HTTPS gratuito incluso.

**Limitações do plano gratuito:**
- Apenas sites estáticos (sem backend).
- Limite de 1 GB por repositório e 100 GB de tráfego mensal (uso razoável).
- Repositórios privados também podem publicar páginas, mas com as mesmas limitações de banda.

**Quando vale a pena:** portfólios, documentações, landing pages e qualquer site que não precise de servidor ou banco de dados.

**Passo a passo:**
1. Crie um repositório público no GitHub com seus arquivos (`index.html` na raiz).
2. Acesse **Settings > Pages** dentro do repositório.
3. Em **Source**, selecione a branch `main` e a pasta `/root` (ou `/docs`, se preferir organizar assim).
4. Clique em **Save**. Em alguns minutos, o site estará disponível em `https://seu-usuario.github.io/nome-do-repositorio/`.

---

## Cloudflare Pages

**Para que serve:** hospedar sites estáticos e front-ends de frameworks com distribuição via CDN global da Cloudflare.

**Vantagens:**
- Rede de distribuição de conteúdo (CDN) extremamente rápida em qualquer parte do mundo.
- Builds automáticos a partir do GitHub/GitLab.
- Suporta funções serverless (Cloudflare Functions) para pequenas lógicas de backend.

**Limitações do plano gratuito:**
- 500 builds por mês.
- Sem limite de banda para o conteúdo estático (sujeito à política de uso justo).

**Quando vale a pena:** quando performance global e proteção contra picos de acesso (DDoS básico) são prioridade.

**Passo a passo:**
1. Crie uma conta em [pages.cloudflare.com](https://pages.cloudflare.com).
2. Clique em **Create a project > Connect to Git** e autorize o acesso ao seu repositório GitHub.
3. Configure o comando de build (para HTML puro, deixe em branco) e a pasta de saída (ex.: `/` ou `dist`).
4. Clique em **Save and Deploy**.

---

## Netlify

**Para que serve:** hospedar sites estáticos, front-ends de frameworks e pequenas funções serverless, com foco em simplicidade de deploy.

**Vantagens:**
- Deploy por arrastar-e-soltar (drag and drop) da pasta do projeto, sem precisar nem de Git.
- Formulários prontos (Netlify Forms) sem precisar de backend próprio.
- Deploy automático a partir do GitHub.

**Limitações do plano gratuito:**
- 100 GB de banda por mês.
- 300 minutos de build por mês.

**Quando vale a pena:** projetos pequenos e médios que precisam de recursos extras como formulários de contato sem escrever backend.

**Passo a passo:**
1. Crie uma conta em [netlify.com](https://netlify.com).
2. Clique em **Add new site > Import an existing project** e conecte seu repositório GitHub.
3. Defina o comando de build e a pasta de publicação (para HTML puro, normalmente `/`).
4. Clique em **Deploy site**.

---

## Vercel

**Para que serve:** hospedar front-ends modernos (React, Vue, Next.js) e também sites estáticos simples, com foco em performance e experiência de desenvolvedor.

**Vantagens:**
- Deploy automático a cada commit, com um link de "preview" único por Pull Request.
- Excelente integração com Next.js (mesma empresa mantém o framework).
- HTTPS e CDN globais inclusos.

**Limitações do plano gratuito:**
- 100 GB de banda por mês.
- Uso comercial possui restrições no plano gratuito (Hobby) — voltado para projetos pessoais.

**Quando vale a pena:** front-ends com frameworks modernos, especialmente Next.js.

**Passo a passo:**
1. Crie uma conta em [vercel.com](https://vercel.com) usando seu GitHub.
2. Clique em **Add New > Project** e selecione o repositório.
3. Confirme o framework detectado automaticamente (ou selecione "Other" para HTML puro).
4. Clique em **Deploy**.

---

## Firebase Hosting

**Para que serve:** hospedar sites estáticos com integração nativa ao restante do ecossistema Firebase (banco de dados em tempo real, autenticação, storage).

**Vantagens:**
- Excelente se o projeto já usa outros produtos do Firebase.
- CDN global e HTTPS gratuitos.
- Ótima ferramenta de linha de comando (`firebase-tools`) para deploy.

**Limitações do plano gratuito (Spark):**
- 10 GB de armazenamento e 360 MB/dia de transferência.
- Limites mais apertados que concorrentes puramente de hospedagem estática.

**Quando vale a pena:** projetos que já usam Firestore, Firebase Auth ou Firebase Storage.

**Passo a passo:**
1. Crie um projeto em [console.firebase.google.com](https://console.firebase.google.com).
2. Instale a CLI: `npm install -g firebase-tools`.
3. Na pasta do projeto, execute `firebase login` e depois `firebase init hosting`.
4. Escolha a pasta pública (ex.: `public` ou `dist`) e responda às perguntas do assistente.
5. Execute `firebase deploy` para publicar.
