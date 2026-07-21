# Hospedando projetos em Vue (introdução)

Assim como o React, um projeto Vue construído como SPA e que apenas consome APIs externas é transformado em arquivos estáticos após o build, podendo ser hospedado nas mesmas plataformas gratuitas usadas para HTML/CSS/JS.

## Preparando o projeto para deploy

Com o Vue CLI ou o Vite, o comando de build é:

```bash
npm run build
```

O resultado é uma pasta `dist/` contendo os arquivos finais prontos para publicação.

## Vercel

1. Crie uma conta em [vercel.com](https://vercel.com) com seu GitHub.
2. Importe o repositório em **Add New > Project**.
3. A Vercel detecta automaticamente projetos Vue/Vite e configura o build (`npm run build`) e a pasta de saída (`dist`).
4. Clique em **Deploy**.

## Netlify

1. Crie uma conta em [netlify.com](https://netlify.com).
2. Importe o repositório em **Add new site > Import an existing project**.
3. Configure **Build command**: `npm run build` e **Publish directory**: `dist`.
4. Clique em **Deploy site**.

## Cloudflare Pages

1. Acesse [pages.cloudflare.com](https://pages.cloudflare.com) e conecte o repositório.
2. Configure **Build command**: `npm run build` e **Build output directory**: `dist`.
3. Clique em **Save and Deploy**.

## Ponto de atenção: rotas do Vue Router

Se o projeto usar o **Vue Router** no modo "history" (URLs sem `#`), é necessário configurar um redirecionamento de todas as rotas para o `index.html`, para que o recarregamento da página em uma rota interna (ex.: `/sobre`) não resulte em erro 404. Isso normalmente é feito com um arquivo de configuração próprio da plataforma:

- **Netlify:** crie um arquivo `_redirects` na pasta pública com o conteúdo `/* /index.html 200`.
- **Vercel:** crie um arquivo `vercel.json` com uma regra de rewrite apontando todas as rotas para `/index.html`.
- **Cloudflare Pages:** crie um arquivo `_redirects` igual ao do Netlify.

## E se o Vue tiver um backend próprio?

O front-end Vue (estático) e o backend (Node.js, PHP, Python) devem ser publicados separadamente, seguindo a mesma lógica descrita em [08-hospedagem-react.md](08-hospedagem-react.md#e-se-o-react-tiver-um-backend-próprio).
