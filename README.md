# LinkForge

LinkForge is a Laravel URL shortener with custom aliases, QR downloads, link expiration, click analytics, user accounts, and an administrator dashboard.

## Requirements

- PHP 8.3+
- Composer
- Node.js and npm
- MySQL 8+

## Local setup

1. Create a MySQL database named `url_shortner`.
2. Copy `.env.example` to `.env` and set the MySQL username and password.
3. Install dependencies and generate the application key:

   ```sh
   composer install
   npm install
   php artisan key:generate
   ```

4. Run migrations and start the app:

   ```sh
   php artisan migrate
   npm run dev
   php artisan serve
   ```

5. Open the local URL printed by `php artisan serve`, register an account, and create a short link.

Set `APP_URL` to the public base URL before generating production links. Build frontend assets with `npm run build`.

## Administrator access

Register the account that should administer LinkForge, then promote it from the project root:

```sh
php artisan app:make-admin admin@example.com
```

The administrator dashboard is available at `/admin/dashboard`. Administrator status is not settable through account registration.

## Click analytics

Each redirect increments a link's total and records its timestamp plus the referrer host when available. Visitor IP addresses and full user-agent strings are not stored. Expired links respond with HTTP `410 Gone` and do not record clicks.

## Tests

```sh
php artisan test
```
