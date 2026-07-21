# Variáveis de ambiente e proteção de informações sensíveis

## O que são variáveis de ambiente

São valores de configuração (senhas, chaves de API, strings de conexão de banco de dados) que ficam **fora do código-fonte**, sendo fornecidos ao programa apenas no momento em que ele é executado. Isso evita que informações sensíveis fiquem expostas em um repositório público.

## Usando um arquivo `.env` localmente

1. Crie um arquivo chamado `.env` na raiz do projeto.
2. Defina as variáveis no formato `NOME=valor`, por exemplo:
   ```
   DATABASE_URL=postgresql://usuario:senha@host:5432/banco
   API_KEY=sua-chave-secreta
   ```
3. Utilize uma biblioteca apropriada para carregar essas variáveis na linguagem do projeto (ex.: `dotenv` em Node.js e Python, ou o carregamento nativo de frameworks como Next.js e Django).
4. **Nunca** envie o arquivo `.env` real para o GitHub.

## Protegendo o `.env` com `.gitignore`

Adicione a seguinte linha ao arquivo `.gitignore` do projeto:

```
.env
```

Isso impede que o Git rastreie e envie esse arquivo ao repositório remoto. Um modelo de `.gitignore` está disponível em [modelos/gitignore-padrao.txt](../modelos/gitignore-padrao.txt).

## Criando um `.env.example`

Para que outras pessoas (ou você mesmo, no futuro) saibam quais variáveis o projeto espera, crie um arquivo `.env.example` **sem valores reais**, apenas com os nomes:

```
DATABASE_URL=
API_KEY=
```

Esse arquivo pode e deve ser versionado normalmente no Git.

## Cadastrando variáveis de ambiente em produção

Cada plataforma de hospedagem oferece uma seção própria para cadastro de variáveis de ambiente, aplicadas automaticamente ao projeto publicado:

- **Vercel:** `Project Settings > Environment Variables`.
- **Netlify:** `Site configuration > Environment variables`.
- **Render:** aba `Environment` do serviço.
- **Railway:** aba `Variables` do serviço.

## Boas práticas adicionais de segurança

- Nunca reutilize a mesma senha entre serviços diferentes (banco de dados, painel de hospedagem, GitHub).
- Ative autenticação em duas etapas (2FA) na sua conta do GitHub e nas plataformas de hospedagem.
- Caso uma credencial seja enviada por engano ao repositório, considere-a comprometida: gere uma nova credencial (rotação), mesmo depois de removida do histórico do Git.
- Restrinja o acesso de tokens e chaves de API ao mínimo necessário (permissões específicas, quando o serviço permitir).
