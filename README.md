# Store (Laravel)

Simple online store built with Laravel.

## Features
- Admin dashboard (Bootstrap 5.2): categories and products (create, list, edit, delete)
- Eloquent relationship: a Category has many Products, a Product belongs to a Category
- Pagination in the admin products list
- Public storefront: carousel, product cards, product details page, and search
- Authentication with `laravel/ui` (login and register); the `/admin` area requires login

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan db:seed --class=StoreSeeder
php artisan serve
```

- Storefront: http://127.0.0.1:8000
- Admin area: http://127.0.0.1:8000/admin

Demo admin account: `admin@example.com` / `admin123`
