# Library — Day 5

This Laravel MVC project lists books, groups them by category, and shows which books are borrowed. It uses Blade views and a MariaDB database.

## Local setup

1. Install PHP 8.3 or later and Composer. Enable PHP's `pdo_mysql` extension.
2. Start MariaDB. With XAMPP, use the **MySQL** button. Create an empty database named `laravel_day5`, for example through phpMyAdmin.
3. From the project folder, run the following in PowerShell.

   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

   On macOS or Linux, use `cp .env.example .env` for the copy step.

4. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` to match your local server. Run the migrations and seed the sample books.

   ```sh
   php artisan migrate --seed
   php artisan serve
   ```

5. Open [the library](http://127.0.0.1:8000/).

For Apache, serve the project's `public/` directory, enable URL rewriting and allow its `.htaccess` rules. Set `APP_URL` to the URL you use to access the app.

## Tests

Enable PHP's `pdo_sqlite` extension and run `php artisan test`. The tests use an in-memory SQLite database.
