# Laravel Task Manager

A clean CRUD task-management application built with **PHP, Laravel, MySQL, Blade, Bootstrap and jQuery** to demonstrate the skills I use as a Junior Laravel Developer.

## Features

- Create, read, update and delete tasks
- Task status tracking (Pending / In Progress / Completed)
- Priority levels (Low / Medium / High) with colour badges
- Search tasks by title
- Filter tasks by status
- Form validation with error messages
- Success flash messages after every action
- Responsive Bootstrap UI

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP, Laravel (MVC) |
| Database | MySQL, Eloquent ORM, Migrations |
| Frontend | Blade, HTML, CSS, Bootstrap, JavaScript, jQuery |

## What This Project Shows

- Laravel routing with resource controllers
- Eloquent models, mass assignment and query scopes
- Database migrations
- Blade templating with a shared layout
- Request validation
- CRUD operations with MySQL

## Getting Started

```bash
git clone https://github.com/aadhithan0520/laravel-task-manager.git
cd laravel-task-manager
composer install
cp .env.example .env
php artisan key:generate
# Set your MySQL database details in .env
php artisan migrate
php artisan serve
```

Then open `http://localhost:8000/tasks`.

## Author

**Aadhithan M** — PHP Laravel Web Developer, Coimbatore
Portfolio: https://aadhithan0520.github.io
LinkedIn: https://www.linkedin.com/in/aadhithan0520/
