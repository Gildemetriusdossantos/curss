# Plataforma de Cursos Online — Projeto (PHP + Bootstrap)

Conteúdo:
- PHP procedural com PDO (MySQL)
- PagBank (skeleton) para ambiente sandbox (preencher chaves em config)
- Bootstrap 5 via CDN para front-end
- SQL de migração em migrations/001_create_tables.sql

Instalação rápida:
1. Coloque `public/` como document root do seu servidor web (ex: Apache, Nginx).
2. Configure `config/config.php` com credenciais do banco, PagBank e SMTP.
3. Execute o SQL em `migrations/001_create_tables.sql`.
4. Teste registro e login: `public/register.php`, `public/login.php`.

Obs: Este é um projeto gerado automaticamente — revise e endureça para produção (HTTPS, validações, CSRF, etc.).
