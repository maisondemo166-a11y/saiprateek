# Sai Prateek Constructions website

Responsive PHP and Vite website for Sai Prateek Constructions.

## Local development

Requirements: PHP 8.0+, Node.js 20+, npm, and MySQL 8+.

1. Install frontend dependencies with `npm install`.
2. Import `config/schema.sql` into MySQL.
3. Set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` if they differ from the local defaults.
4. Start Vite with `npm run dev`.
5. In another terminal, start PHP with `php -S localhost:8000 router.php`.
6. Open `http://localhost:8000`.

## Production build

Run `npm run build`. The packaging script creates a deployable PHP application in `dist/`. Configure the same database environment variables on the server, point the web root at `dist/`, and ensure Apache rewrite rules are enabled (or route clean URLs to `index.php` in the equivalent server configuration).

Main routes: `/home`, `/about`, `/services`, `/projects`, `/property`, `/gallery`, `/blogs`, `/career`, and `/contact`.
