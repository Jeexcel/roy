# Phase 1 – Upgrade Existing Application to Laravel 13

Read .github/copilot-instructions.md and all PROJECT_REDESIGN documentation.

The user has explicitly approved:
- PHP 8.5.
- Laravel 13.
- Full public website redesign.
- Complete admin dashboard redesign.

## Objective

Upgrade the existing Laravel 12.8.1 application to Laravel 13 while preserving all existing functionality.

This is an existing production-style application, not a new Laravel installation.

## Step 1 – Dependency audit

Inspect composer.json and composer.lock.

Check compatibility of every installed dependency with:
- PHP 8.5.
- Laravel 13.
- Symfony dependencies used by Laravel 13.

Pay particular attention to:
- Laravel Cashier.
- Laravel Socialite.
- Laravel Telescope.
- Laravel Tinker.
- Spatie Media Library.
- Spatie Permission.
- Maatwebsite Excel.
- Google API packages.
- Laravel Visitors.

Inspect package-specific upgrade documentation where necessary.

Do not remove a package simply because it causes an upgrade conflict. Investigate alternatives and document the consequences first.

## Step 2 – Framework upgrade

Follow the official Laravel 13 upgrade guide:

https://laravel.com/docs/13.x/upgrade

Update framework and compatible dependencies.

Review:
- CSRF/request forgery protection.
- Middleware behavior.
- Authentication.
- Sessions.
- Cache configuration.
- Database query behavior.
- Pagination.
- Queue behavior.
- Package service providers.
- Custom helpers.

Do not blindly overwrite existing application configuration with fresh Laravel defaults.

## Step 3 – Frontend dependency audit

Inspect package.json and existing Vite configuration.

Resolve the current Tailwind CSS 3 and @tailwindcss/vite 4 version mismatch.

Choose a consistent frontend stack and verify compatibility.

Preserve Alpine.js functionality and existing frontend behavior.

Do not introduce React or Vue.

## Step 4 – Regression protection

Before modifying code, document existing application behavior.

Test:
- Homepage.
- About and Services pages.
- Authentication.
- Admin dashboard.
- Site settings.
- Team management.
- Gallery management.
- Article management.
- Contact form.
- File uploads.
- User permissions.

Create or improve automated tests where necessary.

Do not run destructive migrations.

Do not run migrations against the user's existing database without explicit approval.

## Step 5 – Verification

Verify:
- composer validate
- composer install
- composer check-platform-reqs
- php artisan about
- php artisan route:list
- php artisan test
- npm install
- npm run build

Resolve critical failures before proceeding.

## Step 6 – Documentation

Update:
- PROJECT_REDESIGN/AUDIT.md
- PROJECT_REDESIGN/IMPLEMENTATION_PLAN.md
- PROJECT_REDESIGN/PROGRESS.md
- PROJECT_REDESIGN/DECISIONS.md
- PROJECT_REDESIGN/TESTING.md

Document every changed dependency and any required manual intervention.

Stop when the application runs successfully under Laravel 13 and PHP 8.5.

Do not start the frontend redesign in this phase.