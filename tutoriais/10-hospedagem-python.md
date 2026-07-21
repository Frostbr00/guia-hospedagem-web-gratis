# Hospedando projetos em Python (Flask ou Django) — introdução

Assim como Node.js, aplicações Python com **Flask** ou **Django** precisam de uma plataforma que execute um processo de servidor contínuo — não podem ser hospedadas em serviços puramente estáticos como GitHub Pages ou Cloudflare Pages.

## Render

**Passo a passo (Flask):**
1. Certifique-se de que o projeto tenha um arquivo `requirements.txt` com as dependências (`pip freeze > requirements.txt`).
2. Utilize um servidor de produção, como o **gunicorn**, em vez do servidor de desenvolvimento do Flask:
   ```bash
   pip install gunicorn
   ```
3. Crie uma conta em [render.com](https://render.com) e clique em **New > Web Service**, selecionando o repositório.
4. Configure o **Build Command**: `pip install -r requirements.txt`.
5. Configure o **Start Command**: `gunicorn app:app` (substitua `app:app` pelo nome do arquivo e da instância da aplicação Flask).
6. Cadastre variáveis de ambiente necessárias (ex.: `SECRET_KEY`, string de conexão do banco) na aba **Environment**.

**Passo a passo (Django):**
1. Instale o **gunicorn** e o **whitenoise** (para servir arquivos estáticos): `pip install gunicorn whitenoise`.
2. Configure `ALLOWED_HOSTS` no `settings.py` para aceitar o domínio gerado pela plataforma.
3. No Render, configure o **Build Command**: `pip install -r requirements.txt && python manage.py collectstatic --noinput`.
4. Configure o **Start Command**: `gunicorn nome_do_projeto.wsgi`.

## Railway

O processo é semelhante ao do Render:

1. Crie uma conta em [railway.app](https://railway.app) e clique em **New Project > Deploy from GitHub repo**.
2. O Railway detecta automaticamente projetos Python via `requirements.txt`.
3. Defina o comando de start em **Settings > Deploy** (ex.: `gunicorn app:app`).
4. Cadastre variáveis de ambiente na aba **Variables**.
5. Gere um domínio público em **Settings > Networking > Generate Domain**.

## Banco de dados

Tanto Flask quanto Django funcionam bem com **PostgreSQL** gratuito via Supabase ou Neon (veja [11-bancos-de-dados.md](11-bancos-de-dados.md)). No Django, basta ajustar o dicionário `DATABASES` no `settings.py` com a string de conexão fornecida pelo serviço escolhido; no Flask, normalmente isso é feito através de uma biblioteca como SQLAlchemy.

> Este tópico é uma introdução. Frameworks Python possuem particularidades (migrations, arquivos estáticos, workers assíncronos) que valem um estudo mais profundo diretamente na documentação oficial de cada framework, disponível em [recursos/links-uteis.md](../recursos/links-uteis.md).
