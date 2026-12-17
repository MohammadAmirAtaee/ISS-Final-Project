# Orouj Real Estate Guide

A property information and management system for Orouj Real Estate. Built with Laravel and Livewire, it provides public property search and registration alongside an admin panel for managing properties, transactions, documents, and finances.

## Features

- Browse, search, and filter published properties by deal type, location, price, area, and features
- Submit a property listing request through the public site
- Manage properties, images, publication status, and view statistics
- Record and track sales, rentals, purchases, and mortgage transactions
- Manage legal documents, transaction participants, and identity document images
- Track income and expenses, configure website settings, and manage backups
- Sign in with Laravel Fortify and use interactive Livewire interfaces

## Technology

- PHP 8.3 or later and Laravel 13
- Livewire 4
- SQLite as the default database; other Laravel-supported databases can be configured through environment variables
- Node.js and npm for building frontend assets with Vite and Tailwind CSS

## Requirements

- PHP 8.3 or later with the extensions required by Laravel
- Composer
- Node.js and npm
- A database supported by Laravel

## Local Setup

```bash
composer run setup
```

This command installs PHP and JavaScript dependencies, creates `.env` from `.env.example` if needed, generates the application key, runs database migrations, and builds frontend assets.

Start the development server with:

```bash
composer run dev
```

The default local URL is usually `http://localhost:8000`. Configure the database, mail, storage, and application URL in your local `.env` file before use.

## Database and Sample Data

Run database migrations with:

```bash
php artisan migrate
```

The main seeder adds Afghanistan location data. In non-production environments, it also creates sample data. Do not use sample data in a production database.

## Tests and Code Checks

```bash
php artisan test
```

Composer scripts for code style and static analysis:

```bash
composer run lint:check
composer run types:check
```

## Security Notes

`Three OWASP Attack Categories.docx` contains a security assessment based on static code and configuration review; it is not a live penetration test. The report covers access control for the admin panel and identity documents, security configuration, and authentication. Review and address its findings before production use.

For deployment:

- Store real environment values, the application key, and database credentials only in the deployment environment; never commit them to Git.
- Set `APP_DEBUG=false` in production and point the web server document root to the `public/` directory.
- Review user roles and per-request data permissions, especially for identity images and admin features.
- Verify TLS, proxy settings, secure cookies, backups, and data retention policies on the production host.

## Sensitive Files and Git

The local `.env` file, dependency directories, temporary files, and frontend build output are excluded through `.gitignore`. Only `.env.example` with sample values should be kept in the repository. Before each commit, review `git status` and staged files. Never commit passwords, private keys, database files, backups, or real user data.

## Project Structure

- `app/Livewire/` — public and admin pages and interactive components
- `app/Models/` and `app/Services/` — models and application logic
- `routes/` — web and console routes
- `database/migrations/` and `database/seeders/` — database schema and seed data
- `resources/views/` and `resources/css/` — templates and styles
- `public/` — application entry point and public assets
- `tests/` — automated tests
