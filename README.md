# EstoqueDeProdutos
Sistema criado para estoques de produtos, incluindo diversas lojas.


# Test App Dash

Projeto Laravel + Filament para dashboard administrativo.

## Requisitos

- PHP >= 8.1
- Composer
- MySQL ou PostgreSQL
- Node.js e npm (opcional, para assets)

## Instalação

1. Clone o repositório:
   ```bash
   git clone <url-do-repositorio>
   cd test-app-dash
   ```

2. Instale as dependências PHP:
   ```bash
   composer install
   ```

3. Copie o arquivo `.env.example` para `.env` e configure o banco de dados.

4. Gere a chave da aplicação:
   ```bash
   php artisan key:generate
   ```

5. Execute as migrations:
   ```bash
   php artisan migrate
   ```

6. (Opcional) Instale dependências front-end:
   ```bash
   npm install && npm run dev
   ```

## Uso

- Inicie o servidor:
  ```bash
  php artisan serve
  ```
- Acesse: [http://localhost:8000/admin](http://localhost:8000/admin)

## Autenticação

- Cadastro e login disponíveis em `/register` e `/login`.

---
