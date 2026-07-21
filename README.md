# 📚 Guia Completo de Hospedagem de Sites Gratuita

Um guia 100% em Português (Brasil), original e pensado para quem está começando, ensinando **como tirar um projeto do computador e colocá-lo no ar**, gratuitamente, não importa a tecnologia usada.

Se você já criou um site, um sistema ou um aplicativo e não sabe como publicá-lo na internet sem gastar dinheiro, este repositório foi feito para você.

---

## 📑 Índice

1. [Introdução](#-introdução)
2. [Antes de começar: Git e GitHub](#-antes-de-começar-git-e-github)
   - [Criando uma conta no GitHub](#criando-uma-conta-no-github)
   - [Instalando o Git](#instalando-o-git)
   - [Criando um repositório](#criando-um-repositório)
   - [Enviando arquivos (GitHub Desktop)](#enviando-arquivos-com-o-github-desktop)
   - [Enviando arquivos (linha de comando)](#enviando-arquivos-pela-linha-de-comando)
   - [Atualizando um projeto já publicado](#atualizando-um-projeto-já-publicado)
3. [Tecnologias e como hospedá-las](#-tecnologias-e-como-hospedá-las)
4. [Plataformas gratuitas](#-plataformas-gratuitas)
5. [Bancos de dados gratuitos](#-bancos-de-dados-gratuitos)
6. [Domínio próprio e HTTPS](#-domínio-próprio-e-https)
7. [Variáveis de ambiente e segurança](#-variáveis-de-ambiente-e-segurança)
8. [Boas práticas](#-boas-práticas)
9. [Estrutura deste repositório](#-estrutura-deste-repositório)
10. [Recursos úteis](#-recursos-úteis)
11. [Contato](#-contato)
12. [Autoria](#-autoria)

---

## 🧭 Introdução

Publicar um site já foi uma tarefa cara e complicada, exigindo servidor próprio, configuração manual e conhecimento avançado de infraestrutura. Hoje, existem dezenas de serviços que oferecem planos gratuitos capazes de colocar praticamente qualquer tipo de projeto no ar em poucos minutos.

O objetivo deste repositório é reunir, em um só lugar e em português, um caminho claro para:

- Entender **o que é** hospedagem e por que ela é necessária.
- Saber **qual serviço gratuito escolher** para cada tipo de projeto (site estático, aplicação com backend, banco de dados, etc.).
- Aprender **passo a passo** como publicar, atualizar e manter esses projetos.
- Conhecer **boas práticas** de organização, segurança e performance.

Este material não substitui a documentação oficial das ferramentas citadas, mas serve como uma porta de entrada organizada e didática para quem está começando.

---

## 🧑‍💻 Antes de começar: Git e GitHub

Antes de hospedar qualquer projeto, é importante entender duas ferramentas que aparecem em praticamente todo processo de publicação: **Git** (o sistema de controle de versão) e **GitHub** (a plataforma onde o código fica guardado e de onde muitos serviços de hospedagem "puxam" o projeto automaticamente).

### Criando uma conta no GitHub

1. Acesse [github.com](https://github.com) e clique em **Sign up**.
2. Informe um e-mail válido, crie uma senha forte e escolha um nome de usuário (esse nome aparecerá na URL do seu perfil, ex.: `github.com/seu-usuario`).
3. Confirme a verificação de segurança solicitada pela plataforma.
4. Verifique seu e-mail clicando no link de confirmação enviado pelo GitHub.
5. Pronto: sua conta está criada e você já pode criar repositórios gratuitamente.

> 💡 Dica: escolha um nome de usuário profissional, pois ele será usado publicamente em links de projetos, currículo e portfólio.

### Instalando o Git

O Git é o programa que permite versionar (guardar o histórico de alterações) e enviar arquivos para o GitHub pela linha de comando.

- **Windows:** baixe o instalador em [git-scm.com](https://git-scm.com/download/win) e siga o assistente de instalação, mantendo as opções padrão.
- **macOS:** abra o Terminal e execute `git --version` — se não estiver instalado, o macOS oferecerá a instalação automática das ferramentas de linha de comando.
- **Linux (Debian/Ubuntu):** abra o terminal e execute `sudo apt update && sudo apt install git`.

Depois de instalar, configure seu nome e e-mail (o mesmo usado no GitHub) para identificar seus commits:

```bash
git config --global user.name "Seu Nome"
git config --global user.email "seu-email@exemplo.com"
```

### Criando um repositório

1. No GitHub, clique no botão **+** no canto superior direito e selecione **New repository**.
2. Escolha um nome para o repositório (sem espaços; use hífens, ex.: `meu-projeto`).
3. Defina se ele será **Public** (qualquer pessoa pode ver) ou **Private** (apenas você e convidados).
4. Marque a opção **Add a README file** se quiser começar com um arquivo de descrição.
5. Clique em **Create repository**.

### Enviando arquivos com o GitHub Desktop

Para quem prefere uma interface visual em vez da linha de comando:

1. Baixe o [GitHub Desktop](https://desktop.github.com/).
2. Faça login com sua conta do GitHub.
3. Clique em **File > Clone Repository** e escolha o repositório criado, ou **Add > Create a New Repository** para começar do zero a partir de uma pasta local.
4. Copie os arquivos do seu projeto para a pasta do repositório clonado.
5. O GitHub Desktop detectará automaticamente os arquivos novos ou modificados.
6. Escreva uma mensagem descrevendo a alteração no campo **Summary** e clique em **Commit to main**.
7. Clique em **Push origin** para enviar as alterações para o GitHub.

### Enviando arquivos pela linha de comando

Dentro da pasta do seu projeto, execute:

```bash
git init
git add .
git commit -m "Primeiro commit"
git branch -M main
git remote add origin https://github.com/seu-usuario/seu-repositorio.git
git push -u origin main
```

Explicando cada comando:

- `git init`: transforma a pasta atual em um repositório Git.
- `git add .`: adiciona todos os arquivos da pasta à área de preparação (staging).
- `git commit -m "mensagem"`: salva um "ponto no tempo" do projeto com uma mensagem descritiva.
- `git branch -M main`: garante que a branch principal se chame `main`.
- `git remote add origin ...`: conecta o repositório local ao repositório remoto no GitHub.
- `git push -u origin main`: envia os arquivos para o GitHub.

### Atualizando um projeto já publicado

Sempre que você alterar algo localmente, o ciclo de atualização é:

```bash
git add .
git commit -m "Descreva o que foi alterado"
git push
```

Se estiver usando o GitHub Desktop, basta revisar as mudanças na aba **Changes**, escrever a mensagem do commit, clicar em **Commit to main** e depois em **Push origin**.

---

## 🛠️ Tecnologias e como hospedá-las

Cada tecnologia tem características diferentes, e isso influencia diretamente onde ela pode ser hospedada gratuitamente. Um site estático (HTML/CSS/JS) não tem as mesmas exigências de um sistema com backend em PHP ou Node.js conectado a um banco de dados.

| Tecnologia | Precisa de servidor com backend? | Onde hospedar gratuitamente | Tutorial detalhado |
|---|---|---|---|
| HTML, CSS e JavaScript | Não (site estático) | GitHub Pages, Cloudflare Pages, Netlify, Vercel | [tutoriais/05-hospedagem-html-css-js.md](tutoriais/05-hospedagem-html-css-js.md) |
| PHP + MySQL | Sim | InfinityFree, 000webhost | [tutoriais/06-hospedagem-php-mysql.md](tutoriais/06-hospedagem-php-mysql.md) |
| Node.js | Sim | Render, Railway | [tutoriais/07-hospedagem-nodejs.md](tutoriais/07-hospedagem-nodejs.md) |
| React (SPA) | Não, se consumir API externa | Vercel, Netlify, Cloudflare Pages, GitHub Pages | [tutoriais/08-hospedagem-react.md](tutoriais/08-hospedagem-react.md) |
| Vue (SPA) | Não, se consumir API externa | Vercel, Netlify, Cloudflare Pages | [tutoriais/09-hospedagem-vue.md](tutoriais/09-hospedagem-vue.md) |
| Python (Flask/Django) | Sim | Render, Railway | [tutoriais/10-hospedagem-python.md](tutoriais/10-hospedagem-python.md) |

### Por que nem tudo pode ser hospedado em qualquer lugar?

Serviços como **GitHub Pages**, **Cloudflare Pages** e, em grande parte, **Netlify** e **Vercel** (nos seus planos básicos) foram projetados para **arquivos estáticos** — ou seja, HTML, CSS, JavaScript e os artefatos finais gerados por frameworks como React e Vue após o build (`npm run build`).

Eles **não executam** um servidor PHP, um processo Node.js contínuo (fora de funções serverless) ou um banco de dados. Por isso:

- **PHP e MySQL** exigem um serviço que realmente execute um servidor PHP e um servidor de banco de dados (como InfinityFree ou 000webhost).
- **Node.js "tradicional"** (um servidor Express, por exemplo, que fica rodando o tempo todo) exige uma plataforma que mantenha um processo ativo, como Render ou Railway.
- **Python com Flask/Django** segue a mesma lógica do Node.js: precisa de um serviço que rode um processo de servidor, não apenas arquivos estáticos.
- **React e Vue**, quando usados apenas no front-end (consumindo uma API externa), podem ser hospedados como sites estáticos após o build, pois o resultado final é HTML, CSS e JavaScript.

Sempre que uma tecnologia não puder ser hospedada em um serviço puramente estático, este guia indica a alternativa gratuita adequada.

---

## 🌐 Plataformas gratuitas

Resumo comparativo. Detalhes completos, limitações e passo a passo estão nos tutoriais linkados.

| Plataforma | Para que serve | Vale a pena quando... |
|---|---|---|
| [GitHub Pages](tutoriais/05-hospedagem-html-css-js.md#github-pages) | Sites estáticos direto do repositório | Você já usa GitHub e quer o caminho mais simples possível |
| [Cloudflare Pages](tutoriais/05-hospedagem-html-css-js.md#cloudflare-pages) | Sites estáticos e front-ends de frameworks | Você quer performance global (CDN) e integração com outros produtos Cloudflare |
| [Netlify](tutoriais/05-hospedagem-html-css-js.md#netlify) | Sites estáticos, front-ends e funções serverless simples | Você quer deploy automático com formulários e funções prontas |
| [Vercel](tutoriais/05-hospedagem-html-css-js.md#vercel) | Front-ends (React, Vue, Next.js) e funções serverless | Seu projeto usa Next.js ou precisa de preview automático por Pull Request |
| [Firebase Hosting](tutoriais/05-hospedagem-html-css-js.md#firebase-hosting) | Sites estáticos integrados ao ecossistema Google/Firebase | Você já usa Firestore, Auth ou outros produtos Firebase |
| [Railway](tutoriais/07-hospedagem-nodejs.md#railway) | Backends completos (Node.js, Python, etc.) e bancos de dados | Você precisa de um servidor sempre ativo com deploy simples via GitHub |
| [Render](tutoriais/07-hospedagem-nodejs.md#render) | Backends completos, sites estáticos e cron jobs | Você quer um plano gratuito generoso para APIs e serviços web |
| [Supabase](#supabase) | Banco de dados PostgreSQL + autenticação + storage "como serviço" | Você quer um backend completo sem escrever servidor do zero |
| [PlanetScale](#planetscale) | Banco de dados MySQL gerenciado | Seu projeto já usa MySQL e você quer escalabilidade sem servidor próprio |
| [Neon](#neon) | Banco de dados PostgreSQL serverless | Você quer PostgreSQL gratuito com "branching" de banco de dados |
| [Turso](#turso) | Banco de dados SQLite distribuído (edge) | Seu projeto é leve e você quer baixíssima latência global |
| [InfinityFree](tutoriais/06-hospedagem-php-mysql.md#infinityfree) | Hospedagem PHP + MySQL tradicional | Você tem um projeto PHP simples, tipo site institucional ou CMS leve |
| [000webhost](tutoriais/06-hospedagem-php-mysql.md#000webhost) | Hospedagem PHP + MySQL tradicional | Alternativa ao InfinityFree para projetos PHP pequenos |

> Cada uma dessas plataformas é detalhada — com vantagens, limitações do plano gratuito e passo a passo — nos arquivos da pasta [`tutoriais/`](tutoriais/).

---

## 🗄️ Bancos de dados gratuitos

Guia rápido — o passo a passo completo de criação, conexão, backup e restauração está em [tutoriais/11-bancos-de-dados.md](tutoriais/11-bancos-de-dados.md).

- **MySQL**: gratuito via InfinityFree/000webhost (hospedagem tradicional) ou via **PlanetScale** (gerenciado, mais próximo de produção).
- **PostgreSQL**: gratuito via **Supabase** ou **Neon**, ambos com painel visual e string de conexão pronta para usar.
- **SQLite**: ideal para projetos pequenos ou protótipos; pode ser usado localmente ou de forma distribuída com **Turso**.

O tutorial completo ensina:

- Como criar um banco em cada um desses serviços.
- Como obter a string de conexão e usá-la no seu projeto (PHP, Node.js, Python).
- Como fazer backup (`mysqldump`, `pg_dump`, cópia de arquivo `.db`).
- Como restaurar um backup em caso de perda de dados.

---

## 🔗 Domínio próprio e HTTPS

Resumo rápido — passo a passo completo em [tutoriais/12-dominio-proprio-https.md](tutoriais/12-dominio-proprio-https.md).

1. Registre um domínio em um registrador (ex.: Registro.br para `.com.br`, ou qualquer registrador internacional para `.com`).
2. Na plataforma de hospedagem escolhida (Vercel, Netlify, Cloudflare Pages, etc.), acesse as configurações do projeto e localize a opção **Custom Domain / Domínio Personalizado**.
3. Copie os registros DNS solicitados (geralmente do tipo `CNAME` ou `A`).
4. Cadastre esses registros no painel do seu registrador de domínio.
5. Aguarde a propagação do DNS (pode levar de minutos a algumas horas).
6. O HTTPS (certificado SSL) é emitido **automaticamente e gratuitamente** pela maioria dessas plataformas (via Let's Encrypt), sem nenhuma configuração manual adicional.

---

## 🔐 Variáveis de ambiente e segurança

Resumo rápido — detalhes completos em [tutoriais/13-variaveis-ambiente-seguranca.md](tutoriais/13-variaveis-ambiente-seguranca.md).

- **Nunca** coloque senhas, chaves de API ou strings de conexão diretamente no código-fonte.
- Use arquivos `.env` para armazenar essas informações localmente e **sempre** adicione `.env` ao `.gitignore`.
- Nas plataformas de hospedagem (Vercel, Netlify, Render, Railway etc.), cadastre essas mesmas variáveis no painel de **Environment Variables**, para que o projeto continue funcionando em produção sem expor os valores no código.
- Um arquivo `.env.example` (sem valores reais, apenas os nomes das variáveis) deve ser versionado no lugar do `.env` real, servindo de referência para outros desenvolvedores.

---

## ✅ Boas práticas

### Organização de projetos e estrutura de pastas

- Separe claramente código-fonte, arquivos estáticos (imagens, fontes) e arquivos de configuração.
- Use nomes de pastas e arquivos em minúsculo e sem espaços (prefira hífen ou underline).
- Mantenha um `README.md` em todo projeto, mesmo os pequenos, explicando do que se trata e como executá-lo.

### Versionamento com Git

- Faça commits pequenos e frequentes, cada um representando uma alteração lógica.
- Escreva mensagens de commit claras, no imperativo (ex.: "Corrige bug no formulário de login").
- Use um arquivo `.gitignore` adequado à tecnologia do projeto para não versionar arquivos desnecessários (`node_modules`, `.env`, arquivos de build, etc.).

### Segurança

- Nunca exponha credenciais, tokens ou chaves em código público.
- Mantenha dependências atualizadas para evitar vulnerabilidades conhecidas.
- Sempre utilize HTTPS em produção.

### Performance

- Otimize imagens antes de publicá-las (compressão, formatos modernos como WebP).
- Minifique CSS e JavaScript em produção (a maioria dos frameworks já faz isso no processo de build).
- Utilize cache do navegador e CDN sempre que a plataforma oferecer (Cloudflare Pages e Vercel, por exemplo, já entregam isso automaticamente).

### Responsividade

- Utilize unidades relativas (`%`, `rem`, `em`, `vw/vh`) em vez de valores fixos em pixels sempre que possível.
- Teste o layout em diferentes tamanhos de tela usando as ferramentas de desenvolvedor do navegador.
- Utilize `flexbox` e `grid` para criar layouts adaptáveis.

### SEO básico

- Utilize tags `<title>` e `<meta name="description">` únicas e descritivas em cada página.
- Utilize uma hierarquia correta de títulos (`<h1>`, `<h2>`, `<h3>`...).
- Gere um `sitemap.xml` e um `robots.txt` para facilitar a indexação por buscadores.
- Utilize atributos `alt` descritivos em todas as imagens.

---

## 📁 Estrutura deste repositório

```
guia-hospedagem-web-gratis/
├── README.md          # Este arquivo — visão geral e índice completo
├── imagens/            # Imagens e capturas de tela usadas nos tutoriais
├── exemplos/           # Projetos mínimos de exemplo por tecnologia
├── modelos/            # Modelos prontos para usar (.gitignore, .env.example, etc.)
├── tutoriais/          # Tutoriais detalhados por tecnologia/plataforma
└── recursos/           # Links úteis e documentação oficial
```

---

## 📚 Recursos úteis

Lista completa de links oficiais em [recursos/links-uteis.md](recursos/links-uteis.md), incluindo documentação de Git, GitHub, todas as linguagens/frameworks e todas as plataformas citadas neste guia.

---

## 📬 Contato

<p>
  <a href="https://www.instagram.com/frostbr00_/" target="_blank" rel="noopener noreferrer">📷 Instagram</a><br>
  <a href="https://discord.gg/Q8rTmxxwt4" target="_blank" rel="noopener noreferrer">💬 Discord</a><br>
  <a href="https://steamcommunity.com/id/Frostbr00/" target="_blank" rel="noopener noreferrer">🎮 Steam</a>
</p>

---

## ✍️ Autoria

**Autor:** Abner Salatiel de Oliveira

Todo o conteúdo deste repositório foi produzido de forma **original**, especificamente para fins educacionais. Ele pode ser livremente compartilhado e reutilizado, **desde que os créditos ao autor sejam mantidos**.
