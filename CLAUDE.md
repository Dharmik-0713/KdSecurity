# CLAUDE.md

## Project Commands

### Build/Setup
- `cd website && composer install` — install PHP dependencies
- `cp .env.example .env && php artisan key:generate` — setup environment
- Configure `.env`: DB connection (MySQL, database `kdsecurity`), mail settings
- `php artisan migrate:fresh --seed` — reset database + seed default data

### Test
- `php artisan serve` — start dev server (http://127.0.0.1:8000)
- `php artisan test` — run PHPUnit tests

### Lint/Format
- `vendor/bin/pint` — Laravel Pint (code formatting)

## Technical Stack
- Platform: Windows
- Shell: PowerShell
- Backend: Laravel 13.43.0, PHP 8.5.12
- Database: MySQL (name: kdsecurity, host: 127.0.0.1:3306, user: root)
- Frontend: Tailwind CSS via CDN (no Node.js/npm), Blade templating
- Auth: Session-based (Session::put/forget), CSRF protection (@csrf, X-CSRF-TOKEN header)
- Mail: SMTP via .env (Mail::raw)
- Admin credentials (seeded): founder@kdsecurity.com / password

## Key Features
- Contact form with phone field + admin email notification
- AJAX contact-request status updates (pending/reviewed/scheduled)
- Client visibility sync: reviewed → show on client page; pending/scheduled → hide
- scheduled_date cleared when status is not "scheduled"
- Admin dashboard with client management, contact requests, audit tracking

## Database
- `users` — admin accounts
- `clients` — client profiles (name, domain, status, package, progress, contract value)
- `audit_targets` — per-client audit targets
- `contact_requests` — inbound audit inquiries (full_name, email, phone, website_url, message, status, scheduled_date)
- `audit_reports` — security audit reports
- `password_reset_tokens`, `sessions`, `jobs`, `cache` — standard Laravel tables
