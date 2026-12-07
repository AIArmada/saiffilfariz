# Saiffil Fariz

Personal website built with Laravel 13, Livewire 4 and AIArmada Commerce Signals.

## Requirements

- PHP 8.6
- PostgreSQL 19
- Composer 2 and Node 26

## Local setup

```bash
cp .env.example .env
# Create a PostgreSQL 19 database and configure its credentials in .env.
composer install
php artisan key:generate
php artisan migrate --seed
npm ci --ignore-scripts
npm run build
php artisan serve
```

For tests, create a separate `saiffilfariz_test` PostgreSQL database and configure credentials in the test environment. Run `composer test`. CI verifies the application and browser checks on PostgreSQL 19.
