# Laravel Filament Blog Admin

A learning project exploring Laravel 12 and Filament 4 for content-management administration. It includes Filament resources and database models for posts, categories, comments, and users.

## Stack

PHP · Laravel 12 · Filament 4 · Eloquent · Pest

## Local setup

Use PHP and Composer versions compatible with the locked dependencies, Node.js/npm and a local database.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure your local database in `.env`, then run:

```bash
php artisan migrate
npm install
npm run build
php artisan make:filament-user
php artisan serve
```

Open the local server's `/admin` route and sign in with the account you created.

## Code tour

- `app/Filament/Resources/`: administrative resources.
- `app/Models/`: content and user relationships.
- `database/migrations/`: database schema.
- `app/Providers/Filament/AdminPanelProvider.php`: panel configuration.

Check the existing test suite with `php artisan test`.

This repository demonstrates practice with Filament administration rather than a live public blogging service. For production-oriented architecture, see [my training-platform case study](https://github.com/Adel-Shurrab/prcs-training-system-case-study).
