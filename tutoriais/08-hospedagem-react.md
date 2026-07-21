# Hospedando projetos em React

Um projeto React criado como uma SPA (Single Page Application) que apenas consome APIs externas (ou não usa backend algum) é, na prática, transformado em arquivos **HTML, CSS e JavaScript estáticos** após o comando de build (`npm run build`). Isso significa que ele pode ser hospedado em qualquer uma das plataformas estáticas listadas em [05-hospedagem-html-css-js.md](05-hospedagem-html-css-js.md).

## Preparando o projeto para deploy

1. Gere a versão de produção do projeto:
   ```bash
   npm run build
   ```
2. Isso cria uma pasta (geralmente `build/` no Create React App, ou `dist/` no Vite) com os arquivos finais prontos para hospedagem.

## Vercel (recomendado para React/Next.js)

1. Crie uma conta em [vercel.com](https://vercel.com) com seu GitHub.
2. Clique em **Add New > Project** e selecione o repositório.
3. A Vercel detecta automaticamente frameworks como Create React App, Vite e Next.js, configurando o comando de build e a pasta de saída sozinha.
4. Clique em **Deploy**.

## Netlify

1. Crie uma conta em [netlify.com](https://netlify.com).
2. Clique em **Add new site > Import an existing project** e conecte o repositório.
3. Defina o **Build command** (`npm run build`) e a **Publish directory** (`build` ou `dist`, conforme sua ferramenta).
4. Clique em **Deploy site**.

## Cloudflare Pages

1. Acesse [pages.cloudflare.com](https://pages.cloudflare.com) e conecte o repositório.
2. Configure o **Build command** (`npm run build`) e o **Build output directory** (`build` ou `dist`).
3. Clique em **Save and Deploy**.

## GitHub Pages

GitHub Pages também aceita projetos React, mas exige um passo extra, pois o app precisa saber que não está na raiz do domínio (quando publicado como `usuario.github.io/nome-do-repo`):

1. Instale a dependência: `npm install --save-dev gh-pages`.
2. No `package.json`, adicione o campo `"homepage": "https://seu-usuario.github.io/nome-do-repositorio"`.
3. Adicione os scripts:
   ```json
   "scripts": {
     "predeploy": "npm run build",
     "deploy": "gh-pages -d build"
   }
   ```
4. Execute `npm run deploy` para publicar.

## E se o React tiver um backend próprio?

Se o projeto React depende de uma API própria (não externa), o front-end (estático) e o backend (Node.js, PHP, Python etc.) devem ser hospedados **separadamente**: o front-end em uma das plataformas estáticas acima, e o backend em Render, Railway ou similar (veja [07-hospedagem-nodejs.md](07-hospedagem-nodejs.md) ou [10-hospedagem-python.md](10-hospedagem-python.md)). O front-end então se comunica com o backend através da URL pública gerada por essas plataformas.
