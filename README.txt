SOBA MUSIK — VERSÃO PROFISSIONAL PHP + MYSQL

REQUISITOS
- PHP 8.1+
- MySQL/MariaDB
- Apache com mod_rewrite opcional
- Permissão de escrita na pasta uploads/

INSTALAÇÃO
1. Envie toda a pasta para o seu servidor.
2. Crie um banco de dados MySQL ou deixe o install.php criar o banco, se o utilizador tiver essa permissão.
3. Edite config.php com DB_HOST, DB_NAME, DB_USER e DB_PASS.
4. Abra /install.php uma única vez.
5. O utilizador inicial é Soba12 e a senha é Olivia15.
6. APAGUE install.php depois da instalação.
7. Entre em /admin/login.php.

RECURSOS
- Página pública preta e branca.
- Upload real de MP3.
- Player HTML5.
- Download com contador.
- Notícias.
- Painel administrativo protegido por sessão.
- Senha armazenada com password_hash().
- Consultas PDO preparadas.
- Token CSRF nos formulários administrativos.
- Validação MIME e limite de upload.
- Proteção básica da pasta uploads.

IMPORTANTE
A senha inicial foi solicitada pelo proprietário do projeto. Altere-a depois do primeiro acesso, idealmente adicionando uma página de alteração de senha.
Para produção, configure HTTPS, backups, limites do servidor e permissões adequadas.
