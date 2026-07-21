# Bancos de dados gratuitos: criação, conexão, backup e restauração

## MySQL

### PlanetScale

**Para que serve:** banco de dados MySQL gerenciado, sem necessidade de administrar servidor próprio.

**Vantagens:** escalabilidade automática, sistema de "branches" de banco de dados semelhante ao Git (permite testar alterações de schema com segurança).

**Limitações do plano gratuito:** limite de armazenamento e de linhas processadas por mês, adequado para projetos pequenos e médios.

**Como criar um banco:**
1. Crie uma conta em [planetscale.com](https://planetscale.com).
2. Clique em **New database**, dê um nome e escolha a região mais próxima dos seus usuários.
3. Aguarde a criação e acesse a aba **Connect** para obter a string de conexão (host, usuário, senha).

**Como conectar ao projeto:** copie a string de conexão fornecida e utilize-a na variável de ambiente do seu projeto (ex.: `DATABASE_URL`), conforme a biblioteca de acesso a banco usada (mysqli, PDO, Prisma, Sequelize, etc.).

**Backup:** utilize o comando `mysqldump` apontando para o host fornecido:
```bash
mysqldump -h host-fornecido -u usuario -p nome_do_banco > backup.sql
```

**Restauração:**
```bash
mysql -h host-fornecido -u usuario -p nome_do_banco < backup.sql
```

### MySQL via InfinityFree / 000webhost

Nessas hospedagens tradicionais, o banco é criado diretamente pelo painel (cPanel), na seção **MySQL Databases**. O **phpMyAdmin** incluso permite exportar (backup) e importar (restauração) o banco através da interface gráfica, nas opções **Exportar** e **Importar**.

---

## PostgreSQL

### Supabase

**Para que serve:** banco de dados PostgreSQL "como serviço", já incluindo autenticação de usuários, armazenamento de arquivos e uma API REST gerada automaticamente.

**Vantagens:** painel visual completo, editor de SQL embutido, geração automática de API.

**Limitações do plano gratuito:** projetos inativos por um longo período podem ser pausados automaticamente; limite de armazenamento e de requisições.

**Como criar um banco:**
1. Crie uma conta em [supabase.com](https://supabase.com).
2. Clique em **New Project**, defina uma senha para o banco e escolha a região.
3. Em **Project Settings > Database**, copie a **Connection String**.

**Como conectar ao projeto:** utilize a connection string em uma variável de ambiente (ex.: `DATABASE_URL`) e conecte via biblioteca do seu backend (psycopg2, Prisma, Sequelize, node-postgres, etc.).

**Backup:**
```bash
pg_dump "string-de-conexao-completa" > backup.sql
```

**Restauração:**
```bash
psql "string-de-conexao-completa" < backup.sql
```

### Neon

**Para que serve:** banco de dados PostgreSQL serverless, com recurso de "branching" de banco de dados (cópias instantâneas para testes).

**Vantagens:** escala a zero quando não está em uso (economiza recursos), branches de banco de dados semelhantes a branches do Git.

**Limitações do plano gratuito:** limite de armazenamento e de horas de computação por mês.

**Como criar um banco:**
1. Crie uma conta em [neon.tech](https://neon.tech).
2. Clique em **Create a project**, defina um nome e a região.
3. Na aba **Connection Details**, copie a string de conexão.

**Backup e restauração:** utilize os mesmos comandos `pg_dump`/`psql` do Supabase, apontando para a string de conexão do Neon.

---

## SQLite

SQLite é um banco de dados baseado em um único arquivo, ideal para projetos pequenos, protótipos ou aplicações que não precisam de múltiplos acessos simultâneos intensos.

### Uso local

O próprio arquivo `.db` ou `.sqlite3` é o banco de dados. Basta incluir a biblioteca correspondente na linguagem escolhida (`sqlite3` em Node.js, `sqlite3` embutido no Python, `PDO_SQLITE` em PHP).

**Backup:** basta copiar o arquivo `.db`/`.sqlite3` para um local seguro.

**Restauração:** basta substituir o arquivo do projeto pela cópia de backup.

### Turso

**Para que serve:** SQLite distribuído globalmente ("edge database"), permitindo baixíssima latência para usuários em diferentes regiões.

**Vantagens:** réplicas em múltiplas regiões, compatível com bibliotecas SQLite existentes.

**Limitações do plano gratuito:** limite de número de bancos, armazenamento total e de linhas lidas/escritas por mês.

**Como criar um banco:**
1. Crie uma conta em [turso.tech](https://turso.tech).
2. Instale a CLI: siga as instruções de instalação disponíveis no site oficial para o seu sistema operacional.
3. Faça login com `turso auth login`.
4. Crie o banco: `turso db create nome-do-banco`.
5. Obtenha a URL de conexão: `turso db show nome-do-banco --url`.
6. Gere um token de acesso: `turso db tokens create nome-do-banco`.

**Como conectar ao projeto:** utilize a URL e o token gerados como variáveis de ambiente, junto com a biblioteca cliente do Turso disponível para sua linguagem.

**Backup:** utilize `turso db dump nome-do-banco` para exportar os dados.

**Restauração:** crie um novo banco e importe o dump gerado, conforme instruções da documentação oficial do Turso.
