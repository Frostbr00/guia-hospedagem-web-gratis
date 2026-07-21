# Configurando um domínio próprio e HTTPS

## O que é um domínio próprio

É o endereço personalizado do seu site (ex.: `meusite.com.br`), em vez do subdomínio gratuito oferecido pela plataforma de hospedagem (ex.: `meusite.vercel.app` ou `meusite.netlify.app`).

## Passo 1: Registrar o domínio

- Para domínios `.com.br`, `.net.br` etc., utilize o [Registro.br](https://registro.br), o registrador oficial brasileiro.
- Para domínios internacionais (`.com`, `.dev`, `.app`, etc.), qualquer registrador confiável pode ser usado.

Domínios não costumam ser gratuitos — o registro é geralmente o único custo real de todo este guia, mas não é obrigatório: qualquer projeto pode continuar usando o subdomínio gratuito da plataforma escolhida.

## Passo 2: Apontar o domínio para a hospedagem

Cada plataforma exige um tipo específico de registro DNS:

1. Acesse as configurações do projeto na plataforma de hospedagem (Vercel, Netlify, Cloudflare Pages, Render, etc.).
2. Procure por uma opção como **Custom Domain**, **Domains** ou **Domínio Personalizado**.
3. Insira o domínio desejado. A plataforma exibirá os registros DNS que precisam ser configurados — geralmente:
   - Um registro **A**, apontando para um IP fornecido pela plataforma; ou
   - Um registro **CNAME**, apontando para um endereço fornecido pela plataforma (ex.: `cname.vercel-dns.com`).
4. Acesse o painel do seu registrador de domínio (ex.: Registro.br) e localize a seção de **gerenciamento de DNS**.
5. Cadastre os registros exatamente como indicado pela plataforma de hospedagem.
6. Aguarde a propagação do DNS. Esse processo pode levar de alguns minutos até 24-48 horas, embora normalmente seja bem mais rápido.

## Passo 3: HTTPS automático

A grande maioria das plataformas gratuitas citadas neste guia (Vercel, Netlify, Cloudflare Pages, Render, Railway, GitHub Pages, Firebase Hosting) emite certificados SSL/TLS **gratuitamente e automaticamente** através da autoridade certificadora Let's Encrypt, assim que o domínio é validado. Não é necessário comprar certificado nem configurar nada manualmente — basta aguardar a emissão automática, que costuma ocorrer poucos minutos após o DNS ser reconhecido.

## Verificando se está tudo certo

- Utilize ferramentas de verificação de DNS (disponíveis publicamente online) para confirmar se os registros já propagaram.
- Acesse o site pelo novo domínio e confirme se o cadeado de conexão segura aparece na barra de endereços do navegador.
