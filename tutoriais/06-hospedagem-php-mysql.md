# Hospedando projetos em PHP e MySQL

PHP é uma linguagem que precisa ser **executada em um servidor** (diferente de HTML/CSS/JS, que o navegador já entende sozinho). Por isso, plataformas puramente estáticas como GitHub Pages ou Cloudflare Pages **não conseguem rodar PHP**. É necessário um serviço de hospedagem tradicional que ofereça um servidor com PHP e, geralmente, MySQL instalados.

## InfinityFree

**Para que serve:** hospedagem compartilhada gratuita e vitalícia (sem expiração) para projetos PHP e MySQL.

**Vantagens:**
- Sem data de expiração da hospedagem gratuita.
- Suporte a múltiplos bancos de dados MySQL.
- Painel de controle no estilo cPanel, familiar para quem já usou hospedagens pagas.

**Limitações do plano gratuito:**
- Limite de requisições por hora (uso justo) — projetos com tráfego muito alto podem sofrer bloqueios temporários.
- Sem suporte a certas extensões PHP mais avançadas.
- Domínio gratuito com sufixos específicos (ex.: `.infinityfreeapp.com`), sendo possível usar domínio próprio.

**Quando vale a pena:** sites institucionais, blogs simples em PHP puro ou pequenos sistemas administrativos com baixo tráfego.

**Passo a passo:**
1. Crie uma conta em [infinityfree.net](https://infinityfree.net).
2. No painel, clique em **Create Account** para criar um novo site/hospedagem.
3. Escolha um subdomínio gratuito ou conecte um domínio próprio.
4. Acesse o **cPanel** gerado e utilize o **Gerenciador de Arquivos** (ou FTP, com as credenciais fornecidas) para enviar os arquivos PHP para a pasta `htdocs`.
5. No cPanel, utilize a seção **MySQL Databases** para criar um banco e um usuário, e o **phpMyAdmin** para gerenciar as tabelas.
6. Atualize as credenciais de conexão do banco no seu código PHP (host, usuário, senha e nome do banco fornecidos pelo painel).

---

## 000webhost

**Para que serve:** alternativa de hospedagem gratuita para PHP e MySQL, voltada para projetos pequenos.

**Vantagens:**
- Interface simples e amigável para iniciantes.
- Inclui banco de dados MySQL no plano gratuito.

**Limitações do plano gratuito:**
- Limite de armazenamento e banda mais restritivo que concorrentes.
- Pode exigir renovação periódica da conta por inatividade.

**Quando vale a pena:** testes rápidos, protótipos ou projetos de estudo em PHP/MySQL.

**Passo a passo:**
1. Crie uma conta em [000webhost.com](https://www.000webhost.com).
2. Clique em **Create New Website** e escolha um subdomínio gratuito.
3. Utilize o **Gerenciador de Arquivos** do painel para enviar os arquivos PHP.
4. Crie um banco de dados MySQL na seção correspondente do painel e anote host, usuário, senha e nome do banco.
5. Ajuste as credenciais de conexão no código PHP.

---

## Alternativa para backends PHP mais robustos

Para projetos PHP que exigem mais recursos (frameworks como Laravel, filas, cron jobs frequentes), considere hospedar em **Railway** ou **Render** utilizando um contêiner Docker com PHP, conectando a um banco de dados PostgreSQL ou MySQL gerenciado (veja [tutoriais/11-bancos-de-dados.md](11-bancos-de-dados.md)). Essas plataformas oferecem mais controle, porém exigem um pouco mais de configuração inicial do que InfinityFree ou 000webhost.
