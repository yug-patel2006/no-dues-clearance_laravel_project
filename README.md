# No-Dues Clearance Management System

A Laravel 10 + Blade CRUD project for managing student no-dues / clearance records. The interface is responsive and uses SQLite by default, so MySQL/XAMPP setup is not required.

## Features
- Dashboard cards for total, pending, cleared and outstanding amount.
- Create, view, edit and delete clearance records.
- Search by student name, enrollment number or department.
- Filter by Pending, Cleared or Rejected status.
- Server-side validation with field-level error messages.
- Pagination, confirmation before delete and sample seed data.
- SQLite database by default; can be switched to MySQL in `.env` if required.

## Requirements
- PHP 8.1 or newer (PHP 8.2/8.3 recommended)
- Composer 2
- PHP extensions: `openssl`, `pdo`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `sqlite3`, `pdo_sqlite`

## Windows quick start (XAMPP / PHP + Composer)
1. Extract this ZIP to a simple path, for example `C:\Projects\no-dues-clearance`.
2. Make sure PHP and Composer are installed and available in Command Prompt (`php -v`, `composer -V`). With XAMPP, add `C:\xampp\php` to the Windows PATH.
3. Double-click **install.bat**. It installs Composer packages, creates the app key, creates the SQLite database, runs migrations and inserts demo records. Internet is needed for the first Composer install.
4. Double-click **start.bat**.
5. Open **http://127.0.0.1:8000** in your browser.

## Manual setup (Windows / macOS / Linux)
Run these commands from the project folder:

```bash
cp .env.example .env
# Windows CMD alternative: copy .env.example .env
composer install
php artisan key:generate
php artisan optimize:clear
php artisan migrate:fresh --seed
php artisan serve
```

Then open http://127.0.0.1:8000.

## Database
SQLite is preconfigured. Database file: `database/database.sqlite`. To reset all data and reload sample records:

```bash
php artisan migrate:fresh --seed
```

To use MySQL instead, create a database named `no_dues_clearance`, then update `.env` with `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=no_dues_clearance`, `DB_USERNAME=root`, and your MySQL password. Run `php artisan migrate --seed`.

## Main fields
Student name, enrollment number, department, semester, email, dues type, amount, clearance status and remarks.

## Important
The ZIP contains the Laravel source and Composer lock file, but not the `vendor/` dependencies. Run `install.bat` once (or `composer install`) before starting the app. This is standard for Laravel source projects.
