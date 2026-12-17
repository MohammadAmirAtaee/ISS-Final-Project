# Urooj Real Estate Information System

A Laravel and Livewire web application for publishing and managing real estate listings and related business records. The public website supports property browsing and search, while the authenticated administration area provides workflows for properties, transactions, documents, finances, statistics, and site settings.

## Technology

- PHP 8.3+
- Laravel 13
- Livewire 4
- Vite and Tailwind CSS 4
- SQLite for local development or MySQL for deployment

## Main Features

- Public property listings, search, and property registration
- Administrative property and transaction management
- Document and participant records, including identity image handling
- Finance summaries, statistics, and site branding settings
- Laravel Fortify authentication with login throttling and optional passkeys
- Explicit administrator account flag protects administrative pages and Livewire actions
- Public property registration is rate-limited
- Security response headers and private storage for identity images

## Local Setup

1. Install PHP dependencies:

   ```bash
   composer install
   ```

2. Create the local environment file and application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Configure a local database in `.env`. SQLite is suitable for development; create the database file if needed.

4. Run migrations and install/build frontend assets:

   ```bash
   php artisan migrate
   npm install
   npm run build
   ```

5. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

Use `npm run dev` while developing frontend assets. Do not use sample seed data in production.

## Security Notes and General Risks

The application handles sensitive business information, including customer contact details, financial transactions, legal documents, and identity images. Review access to these records carefully and use synthetic data in development and demonstrations.

The source review identified authorization and configuration weaknesses. The code now enforces administrator access on administrative routes, Livewire components, and identity-image endpoints, and limits property-registration submissions. Authentication throttling and security headers remain useful defense-in-depth controls; configure production sessions, HTTPS, server policies, and secret management as described below. Environment files and deployment credentials must remain private; deployment examples contain placeholders only.

Administrative access requires a verified account with `is_admin=true`. Create or promote administrator accounts through a trusted, access-controlled operational process. Never enable administrator privileges through public registration or mass assignment.

These notes are a summary, not a complete security assessment. For the original assignment scope and detailed attack-path comparisons, severity ratings, implementation changes, test observations, limitations, and recommendations, consult **[Three OWASP Attack Categories.docx](Three%20OWASP%20Attack%20Categories.docx)** and the companion **[Security Remediation Report](Security_Remediation_Report.docx)**.

## Testing

Run the project test suite with:

```bash
php artisan test --compact
```

Use an isolated testing database. Never point test or destructive migration commands at production data.

## Deployment Checklist

- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Generate and securely inject a unique `APP_KEY` and environment-specific credentials.
- Serve the Laravel `public/` directory as the web root and disable directory listing.
- Require HTTPS and verify secure cookie and trusted proxy settings. Set `SESSION_SECURE_COOKIE=false` only for local HTTP development; the production example enables it.
- Restrict administrative access and protect identity images and records with server-side authorization.
- Keep dependencies and the server runtime patched; back up sensitive data securely.

