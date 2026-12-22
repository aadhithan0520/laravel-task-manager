# Laravel Task Manager

A clean CRUD task-management application built with **PHP, Laravel, MySQL, Blade, Bootstrap and jQuery**.

## Features

- Create, view, edit and delete tasks
- Search tasks by title or description
- Filter tasks by status (Pending / In Progress / Completed)
- Form validation with error messages and old input
- Pagination
- Delete confirmation with jQuery
- Responsive Bootstrap interface

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP, Laravel |
| Database | MySQL |
| Views | Blade |
| Frontend | HTML, CSS, Bootstrap, JavaScript, jQuery |

## What This Project Shows

- Laravel routing with resource controllers
- Eloquent models, mass assignment and query scopes
- Database migrations
- Blade templating with a shared layout
- Request validation
- CRUD operations with MySQL

## Project Structure

```text
laravel-task-manager/
├── app/
│   ├── Http/Controllers/
│   │   └── TaskController.php
│   └── Models/
│       └── Task.php
├── database/
│   └── migrations/
│       └── 2026_12_22_000001_create_tasks_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       └── tasks/
│           ├── _form.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── index.blade.php
├── routes/
│   └── web.php
└── README.md
```

## Getting Started

This repository contains the project files (controller, model, migration, Blade views and routes). To run it, copy these files into a fresh Laravel installation at the same paths, then:

```bash
# In your Laravel project, set your MySQL database details in .env
php artisan migrate
php artisan serve
```

Then open `http://localhost:8000/tasks`.

## Author

**Aadhithan M** — PHP Laravel Web Developer, Coimbatore

- Portfolio: https://aadhithan0520.github.io
- LinkedIn: https://www.linkedin.com/in/aadhithan0520/
- Email: aadhithan0520@gmail.com
