# Laravel Task Manager

A clean, **fully runnable** CRUD task-management application built with **PHP, Laravel 12, MySQL, Blade, Bootstrap and jQuery** to demonstrate the skills I use as a Junior Laravel Developer.

[![Tests](https://github.com/aadhithan0520/laravel-task-manager/actions/workflows/tests.yml/badge.svg)](https://github.com/aadhithan0520/laravel-task-manager/actions/workflows/tests.yml)

![Laravel Task Manager screenshot](docs/screenshot.png)

## Features

- Create, read, update and delete tasks
- Task status tracking (Pending / In Progress / Completed)
- Priority levels (Low / Medium / High) with colour badges
- Search tasks by title
- Filter tasks by status
- Form validation with error messages
- Success flash messages after every action
- Pagination (Bootstrap styled)
- Sample data via seeder
- Responsive Bootstrap UI, jQuery delete confirmation

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2+, Laravel 12 (MVC) |
| Database | MySQL (or SQLite for zero-setup), Eloquent ORM, Migrations, Seeders |
| Frontend | Blade, HTML, CSS, Bootstrap 5, JavaScript, jQuery |

## Run it (SQLite — zero database setup)

Requirements: PHP 8.2+ and Composer.

```bash
git clone https://github.com/aadhithan0520/laravel-task-manager.git
cd laravel-task-manager
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Then open **http://localhost:8000** — it redirects to the task list with sample tasks.

> On Windows, replace `touch database/database.sqlite` with
> `type nul > database\database.sqlite`, and `cp` with `copy`.

## Run it with MySQL

1. Create the database:

```sql
CREATE DATABASE task_manager;
```

2. In `.env`, comment out `DB_CONNECTION=sqlite` and uncomment/set:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=your_password
```

3. Migrate, seed and serve:

```bash
php artisan migrate --seed
php artisan serve
```

Open **http://localhost:8000**.

## What This Project Shows

- Laravel routing with resource controllers
- Eloquent models, mass assignment, casts and query scopes
- Database migrations, seeders and factories
- Blade templating with a shared layout and form partial
- Request validation
- CRUD operations with MySQL / SQLite

## Key Files

- `app/Http/Controllers/TaskController.php` — CRUD + search/filter
- `app/Models/Task.php` — fillable fields, date cast, search/status scopes
- `database/migrations/2026_12_22_000001_create_tasks_table.php`
- `database/seeders/TaskSeeder.php` — sample tasks
- `resources/views/tasks/` — Blade views (index, create, edit, form partial)
- `routes/web.php` — root redirect + resource routes

## Author

**Aadhithan M** — PHP Laravel Web Developer, Coimbatore
Portfolio: https://aadhithan0520.github.io
LinkedIn: https://www.linkedin.com/in/aadhithan0520/
GitHub: https://github.com/aadhithan0520

## License

This project is open source and available under the [MIT License](LICENSE).
