# Proffbd — Professional Directory

A professional directory built with **CodeIgniter 4.7.6** and the UI theme from
`docs/Design Files`. The original CodeIgniter 3 application is preserved under
`legacy/` for reference.

## Features

- Public home page, category browsing and paginated profile search
- Public professional profiles (experience, education, certifications, skills,
  portfolio, languages, memberships, awards, hobbies, references)
- Registration with email PIN verification
- Login/logout (email, username or mobile), forgot/change password
- Protected dashboard with per-section CRUD and profile completion tracking
- Profile photo upload with thumbnail generation
- Downloadable CV as a PDF (TCPDF)
- CSRF protection on all POST forms; dashboard guarded by an auth filter
- Transparent upgrade of legacy plain-text passwords to `password_hash()` on login

## Requirements

- PHP 8.2+ with `intl`, `mbstring`, `pdo_sqlite` (or `pdo_mysql`), `gd`, `zip`
- Composer
- A writable `writable/` directory

## Setup

```bash
# 1. Install dependencies
composer install

# 2. Create your environment file
cp env .env

# 3. Create the SQLite database file and run migrations
touch writable/database.sqlite
php spark migrate

# 4. Seed demo data
php spark db:seed DirectorySeeder

# 5. Serve the app
php spark serve --host 0.0.0.0 --port 8080
```

Then open <http://localhost:8080/>.

> The default `.env` uses SQLite at `writable/database.sqlite`.
> To use MySQL, set `database.default.DBDriver = MySQLi` and provide the
> hostname, database, username and password in `.env`.

## Demo accounts

| Email               | Password   |
| ------------------- | ---------- |
| `sajib@gmail.com`   | `password` |
| `admin@me.com`      | `password` |
| `ayesha@example.com`| `password` |

## Email / verification

By default the `mail` protocol is used and delivery failures fall back to
`writable/logs/`. In development the verification PIN and temporary password are
also shown on screen and written to the log. Configure SMTP in `.env` for real
email delivery.

## reCAPTCHA

reCAPTCHA is disabled by default so registration works locally without keys.
Set `recaptcha.enabled = true` and provide valid `siteKey`/`secretKey` in `.env`
before deploying publicly.

## Routes

| Method | Path | Description |
| ------ | ---- | ----------- |
| GET | `/` | Home / latest profiles |
| GET | `/search` | Search by city and category |
| GET | `/profile/{id-or-username}` | Public profile |
| GET/POST | `/register` | Create account |
| GET/POST | `/verify` | Email PIN verification |
| GET/POST | `/login` | Sign in |
| GET | `/logout` | Sign out |
| GET/POST | `/forgot-password` | Request temporary password |
| GET/POST | `/change-password` | Set a new password |
| GET | `/dashboard` | Dashboard (auth required) |
| GET/POST | `/dashboard/{section}` | Profile section management |
| GET | `/dashboard/cv` | Download CV PDF |

## Project structure

```
app/
  Config/            Routes, filters, database, reCAPTCHA
  Controllers/       Home, Auth, Dashboard
  Database/          Migrations and seeder
  Filters/           AuthFilter
  Models/            One model per directory table
  Services/          EmailService, RecaptchaService, CvService
  Views/             layouts, partials, home, auth, dashboard
public/
  assets/design/     Theme CSS/JS/images/fonts from docs/Design Files
  media_library/     Uploaded profile images
legacy/              Original CodeIgniter 3 application
docs/Design Files/   UI reference files
writable/            Logs, cache, sessions, SQLite database
```

## Development notes

- All POST forms include `csrf_field()`; the CSRF filter is enabled globally.
- The `auth` filter alias protects every `/dashboard` route.
- CV generation lives in `app/Services/CvService.php` and uses
  `tecnickcom/tcpdf` with the `dashboard/cv_pdf` view.
- The public profile route also accepts a numeric user id (`/profile/1`).
