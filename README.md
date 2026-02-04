<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Simple setup

Copy project
```git clone https://github.com/Stegur/simple-to-do-api```

Install dependencies
```composer install```

Copy .env
```cp .env.example .env```

Generate the key
```php artisan key:generate```

Run migrations and seeders
```php artisan migrate:fresh --seed```

Run project
```composer run dev```


## Routes
Base route - `localhost:8000`
```
GET /api/tasks - Get all tasks
POST /api/tasks - Create a new task
GET /api/tasks/{id} - Get the task
PUT /api/tasks/{id} - Update the task
DELETE /api/tasks/{id} - Delete the task
```

POST/PUT body example
```JS
{
    "title":"First task",
    "description": "Task description",
    "status": "Backlog"
}
```

## Available statuses
```
new
backlog
pending
in_progress
completed
cancelled
```
