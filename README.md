📌 URL Shortener API — Laravel

Este é um projeto simples de API para encurtamento de URLs, desenvolvido em Laravel, com suporte a SQLite e PostgreSQL.

🚀 Como Rodar o Projeto
✔️ Pré-requisitos

PHP 8.1+

Composer

Node.js (opcional, apenas se quiser rodar front)

Extensões PDO / SQLite / PostgreSQL

Git

🔧 1. Clonar o Repositório
git clone https://github.com/ismaeloliveira-projetos/laravel-shorten-url.git
cd url-api

📦 2. Instalar Dependências
composer install

⚙️ 3. Configurar o Ambiente

Copie o arquivo .env.example:

cp .env.example .env


E gere a chave da aplicação:

php artisan key:generate

🗄️ 4. Configurar Banco de Dados
✅ Opção 1 — Usar SQLite (já configurado por padrão)

Crie o arquivo de banco:

mkdir -p database
touch database/database.sqlite


No .env, deixe assim:

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite


Rodar migrations:

php artisan migrate

🟦 Opção 2 — Usar PostgreSQL (para avaliador)

Se quiser permitir que o avaliador use PostgreSQL, altere o .env:

DB_CONNECTION=pgsql
DB_HOST=ep-twilight-wind-acu0tryt-pooler.sa-east-1.aws.neon.tech
DB_PORT=5432
DB_DATABASE=neondb
DB_USERNAME=neondb_owner
DB_PASSWORD=npg_8BhLbcNs2vuQ

# Obrigatório no Neon
DB_SSLMODE=require


String completa do banco:

postgresql://neondb_owner:npg_8BhLbcNs2vuQ@ep-twilight-wind-acu0tryt-pooler.sa-east-1.aws.neon.tech/neondb?sslmode=require&channel_binding=require


Rodar migrations:

php artisan migrate --force

▶️ 5. Iniciar o Servidor
php artisan serve


A API estará rodando em:

👉 http://127.0.0.1:8000

ou
👉 http://localhost:8000

🧪 Testar a API
Criar URL encurtada — POST /api/shorten
curl -X POST http://127.0.0.1:8000/api/shorten \
-H "Content-Type: application/json" \
-d '{"original_url": "https://www.google.com"}'

Listar URLs — GET /api/urls
curl http://127.0.0.1:8000/api/urls

Redirecionar

Se o código gerado for abc123:

http://127.0.0.1:8000/abc123


📁 Estrutura Simplificada

<img width="527" height="349" alt="Captura de tela 2025-11-24 233044" src="https://github.com/user-attachments/assets/e264fd60-94d2-418e-bd4d-8fdb09dde7ab" />


📌 Observações Importantes

As rotas da API ficam em /api/...

O redirecionamento fica na rota raiz /code.

Funciona tanto com SQLite quanto PostgreSQL.


deploy do projeto na https://railway.com
https://laravel-shorten-url-production.up.railway.app/

