# DevTrack — Personal Developer Task & Internship Management System

A localhost-only, offline-capable PHP 8.1+ / MariaDB application built to the supplied SRS v1.1.

## Requirements
- PHP 8.1+ with PDO MySQL, mbstring and standard extensions
- MariaDB 10.4+ or MySQL 8.0+
- Apache (XAMPP) or PHP local server

## XAMPP installation
1. Copy the `devtrack` folder into `C:\xampp\htdocs\devtrack`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and import `database/database.sql`.
4. Copy `config/config.example.php` to `config/config.php` and set local database credentials. For a default XAMPP install, `root` with an empty password may be used locally; for least privilege, run `database/create_user.sql` after replacing its password and use that account.
5. Visit `http://localhost/devtrack/` and create the single intern account.
6. Sign in. The first setup seeds the General project.

## PHP local server
From the project directory run `php -S 127.0.0.1:8085 router.php`, then visit `http://127.0.0.1:8085/`.

## Security notes
- The app intentionally rejects non-loopback requests.
- Never commit `config/config.php`, database dumps, logs or credentials.
- Configure Apache `AllowOverride All` so `.htaccess` protections apply.
- Use a dedicated local DB user; do not expose the app to the public internet.

## Main modules
Dashboard, Tasks, Kanban Board, Projects, Reports/CSV, printable report, Profile/Settings, one-time setup and authentication.

## Backups
`mysqldump -u devtrack_user -p --single-transaction devtrack > devtrack-backup.sql`
`mysql -u devtrack_user -p devtrack < devtrack-backup.sql`

## Scope
Time Logs, Daily Work Logs, multi-user collaboration, external APIs, cloud sync and notification integrations are intentionally excluded as specified by the SRS.
