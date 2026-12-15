# example-app

A Laravel 12 learning project. PHP 8.2+, SQLite, Pest, Vite.

## First-time setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite     # only if the file doesn't exist
php artisan migrate
npm install
```

`composer run setup` does the same steps in one command.

## Run the project

### With Herd (recommended)

Herd already serves the app at http://example-app.test, with no command needed. Only Vite must be running for CSS/JS:

```bash
npm run dev
```

### Without Herd

```bash
composer run dev
```

Starts the web server (http://localhost:8000), queue worker, log viewer (Pail) and Vite together.

To run only the web server:

```bash
php artisan serve
npm run dev          # in a second terminal, for CSS/JS
```

Use either Herd or `artisan serve`, not both. Vite (http://localhost:5173) is not a page to open: Laravel loads assets from it.

## Database

```bash
php artisan migrate                 # apply pending migrations
php artisan migrate:status          # see which migrations have run
php artisan migrate:rollback        # undo the last batch
php artisan migrate:fresh           # drop all tables and re-run migrations (deletes data)
php artisan migrate:fresh --seed    # same, then run seeders
php artisan db:seed                 # run seeders only
```

## Generate code

```bash
php artisan make:model Task -mfc    # model + migration + factory + controller
php artisan make:migration add_due_date_to_tasks_table
php artisan make:controller TaskController --resource
php artisan make:request StoreTaskRequest
php artisan make:test TaskTest --pest
```

## Useful commands

```bash
php artisan route:list              # all routes
php artisan tinker                  # interactive shell
php artisan optimize:clear          # clear config, route, view and cache
php artisan about                   # environment overview
```

## Tests and code style

```bash
php artisan test                    # run all tests
php artisan test --filter=TaskTest  # run matching tests
vendor/bin/pint                     # fix code style
vendor/bin/pint --test              # check style without changing files
```

## Frontend build

```bash
npm run dev                         # Vite dev server with hot reload
npm run build                       # production assets
```
