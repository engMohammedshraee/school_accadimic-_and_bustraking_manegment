# Masar

Masar is a school management application built on Laravel 12 with Inertia, Vue 3, Jetstream, and TailwindCSS. It is designed to manage students, teachers, parents, buses, fees, attendance, library records, and school administration workflows.

## Key Features

- Manage schools, stages, grades, sections, students, teachers, and parents
- Student promotion, graduation, and grade-level workflows
- Fee invoices, receipts, processing fees, and expense management
- Attendance tracking and attendance reporting
- Library resource management with downloadable attachments
- Bus management with map integration for bus locations
- School settings management and configuration interfaces
- Multilingual capabilities and localized UI support
- Notifications via Vonage / Pusher for real-time events

## Architecture

- Laravel 12 backend
- Inertia + Vue 3 frontend
- Laravel Jetstream authentication and session handling
- Repository pattern used in `app/Repositories/`
- DTOs in `app/DTOs/` for structured data handling
- Events and listeners under `app/Events/` and `app/Listeners/`
- Custom file handling trait in `app/Traits/FilesTrait.php`

## Notable Packages

- `inertiajs/inertia-laravel`
- `laravel/jetstream`
- `laravel/sanctum`
- `spatie/laravel-translatable`
- `tightenco/ziggy`
- `laravel-vite-plugin`
- `element-plus`, `flowbite`, `leaflet`, `pusher-js`
- `@inertiajs/vue3`, `vue` and `vite`

## Installation

1. Copy the environment file:

   ```bash
   cp .env.example .env
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Generate application key:

   ```bash
   php artisan key:generate
   ```

4. Create and configure the database.

5. Run migrations:

   ```bash
   php artisan migrate
   ```

6. Install frontend dependencies:

   ```bash
   npm install
   ```

7. Build assets:

   ```bash
   npm run build
   ```

## Development

- Start the development server:

  ```bash
  npm run dev
  ```

- Alternatively, use the project script from `package.json`:

  ```bash
  npm run dev
  ```

## Testing

Run PHPUnit tests:

```bash
php artisan test
```

## Useful Composer Scripts

- `composer setup` — install dependencies, copy `.env`, generate key, migrate, install npm packages, and build assets
- `composer test` — run the application test suite

## Project Structure

- `app/` - core application logic
- `database/` - migrations, seeders, and factories
- `resources/js/` - frontend Vue components and Inertia pages
- `resources/css/` - Tailwind and project styles
- `routes/` - route definitions for web, API, and module-specific routes

## Routes Overview

The app includes resource routes for:

- `schools`
- `dashboard/students`
- `dashboard/promotions`
- `graduated`
- `fees`
- `Fees_Invoices`
- `receipt_fees`
- `processing_fees`
- `expenses`
- `attendance`
- `library`
- `buses`
- `teachers`
- `grades`
- `sections`
- `subjects`
- `monthlymarks`
- `stages`

Additional flows include student grade lookups, attendance reporting, library downloads, bus mapping, and admin group actions.

## Notes

- This project is built for a Windows/XAMPP environment but should work on any compatible PHP 8.2+ stack.
- Ensure `storage/` and `bootstrap/cache/` are writable by the webserver.
- Update `.env` with database credentials and third-party API keys before running.

## License

This repository is licensed under MIT.
