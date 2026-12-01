# IRDownload

IRDownload keeps its original Vue 3 + Vite frontend. The public website is built as static Vue assets; PHP is used only for the MySQL-backed management API, authentication, and installation.

## Local XAMPP setup

1. Download the **IRDownload-XAMPP** artifact from the GitHub Actions run on branch `fix/restore-vue-php-ajax-admin`.
2. Extract the ZIP contents into `C:\\xampp\\htdocs\\IRD\\`.
3. Start Apache and MySQL in XAMPP.
4. Open `http://localhost/IRD/install.php`.
5. Enter the MySQL connection settings. The installer creates the database tables and one initial administrator.
6. Open `http://localhost/IRD/` and use:
   - Username: `DeathAmir`
   - Password: `Ata1391f`

The initial database is empty: no demo games, pages, categories, announcements, or forum topics are inserted. Categories are created as games are added. The initial password is stored as a secure password hash; keep the installation private until the default credentials have been changed.

## Architecture

- `src/App.vue`, `src/style.css`, `src/logo.svg`, `public/logo.svg`, Tailwind, Lucide Vue icons, and the JavaScript obfuscation build step remain part of the frontend.
- `api.php` handles AJAX requests, session authentication, game/page/comment/announcement/forum persistence.
- `install.php` creates the MySQL schema and `config.local.php`.
- `config.local.php` is generated locally and must never be committed.
- The frontend uses relative asset paths so the site can run from `/IRD` or another subdirectory.

## Requirements

- PHP 8.1+
- MySQL 5.7+ or MariaDB 10.4+
- PHP extensions: `pdo_mysql`, `mbstring`
- Apache with `mod_rewrite` not required for the hash-based Vue routes.
