# Proffbd — Professional Directory

A full-stack professional directory and résumé builder built with **CodeIgniter 4.7.6** on **PHP 8.2+**. Visitors can browse and search public profiles; registered professionals manage a structured CV through a protected dashboard and export it as a PDF.

## Highlights

- Public home page with the latest profiles, category browsing and paginated search by city/category
- Rich public profiles: summary, experience, education, certifications, skills, portfolio, languages, memberships, honors/awards, hobbies and references
- Registration with email PIN verification
- Login with email, username or mobile; forgot-password flow with temporary passwords
- Protected dashboard with per-section create/edit/delete
- Profile completion tracking and activity/meta records
- Profile photo upload with automatic thumbnail generation
- Downloadable CV as a PDF via TCPDF
- CSRF protection on all POST requests and an auth filter guarding the dashboard
- Transparent upgrade of existing plain-text passwords to `password_hash()` on successful login

## Tech stack

| Layer | Choice |
| ----- | ------ |
| Framework | CodeIgniter 4.7.6 |
| Language | PHP 8.2+ |
| Database | SQLite (default) or MySQL |
| PDF | `tecnickcom/tcpdf` |
| Tests | PHPUnit 10.5 |
| Frontend | Server-rendered views + theme assets (CSS/JS/images/fonts) |

## Requirements

- PHP 8.2+ with `intl`, `mbstring`, `pdo_sqlite` (or `pdo_mysql`), `gd` and `zip`
- Composer
- A writable `writable/` directory

## Quick start

```bash
# 1. Install dependencies
composer install

# 2. Create your environment file
cp env .env

# 3. Create the SQLite database and run migrations
touch writable/database.sqlite
php spark migrate

# 4. Seed demo data
php spark db:seed DirectorySeeder

# 5. Serve the app
php spark serve --host 0.0.0.0 --port 8080
```

Then open <http://localhost:8080/>.

### Using MySQL instead of SQLite

The shipped `.env` defaults to SQLite at `writable/database.sqlite`. To use MySQL, edit `.env`:

```ini
database.default.hostname = localhost
database.default.database = professional_directory
database.default.username = root
database.default.password = secret
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Then run `php spark migrate` and `php spark db:seed DirectorySeeder` as usual.

## Configuration

Key `.env` values:

| Key | Purpose |
| --- | ------- |
| `CI_ENVIRONMENT` | `development` locally, `production` when deployed |
| `app.baseURL` | Public base URL of the app |
| `app.forceGlobalSecureRequests` | Force HTTPS in production |
| `database.default.*` | Database connection |
| `email.fromEmail`, `email.fromName` | Sender identity |
| `email.protocol`, `email.SMTP*` | SMTP settings for real delivery |
| `recaptcha.siteKey`, `recaptcha.secretKey`, `recaptcha.enabled` | Google reCAPTCHA |

> Never commit your real `.env`. It is already ignored by Git.

## Demo accounts

Seeded by `DirectorySeeder`:

| Email | Password |
| ----- | -------- |
| `sajib@gmail.com` | `password` |
| `admin@me.com` | `password` |
| `ayesha@example.com` | `password` |

## Routes

### Public

| Method | Path | Description |
| ------ | ---- | ----------- |
| GET | `/` | Home and latest profiles |
| GET | `/search` | Search by city and category |
| GET | `/profile/{id-or-username}` | Public profile (numeric id or username) |
| GET | `/{username}` | Vanity profile URL (catch-all, lowest priority) |

### Authentication

| Method | Path | Description |
| ------ | ---- | ----------- |
| GET/POST | `/register` | Create account |
| GET/POST | `/verify` | Email PIN verification |
| GET/POST | `/login` | Sign in |
| GET | `/logout` | Sign out |
| GET/POST | `/forgot-password` | Request a temporary password |
| GET/POST | `/change-password` | Set a new password |

### Dashboard (auth required)

| Path | Description |
| ---- | ----------- |
| `/dashboard` | Overview and profile completion |
| `/dashboard/account` | Account details and photo upload |
| `/dashboard/basic-info` | Personal/basic information |
| `/dashboard/summary` | Professional summary |
| `/dashboard/portfolio` | Portfolio items |
| `/dashboard/education` | Education history |
| `/dashboard/employment` | Employment history |
| `/dashboard/certification` | Certifications |
| `/dashboard/skills` | Professional skills |
| `/dashboard/languages` | Languages |
| `/dashboard/membership` | Memberships |
| `/dashboard/honors` | Honors and awards |
| `/dashboard/hobbies` | Hobbies and interests |
| `/dashboard/references` | References |
| `/dashboard/cv` | Download CV as PDF |

Each section supports create/update and a `POST .../delete/{id}` endpoint where applicable.

## Database

A single migration creates the directory schema:

| Table | Purpose |
| ----- | ------- |
| `tbl_resumes` | Resume/profile root |
| `tbl_users` | Accounts and credentials |
| `tbl_educations` | Education entries |
| `tbl_employments` | Employment entries |
| `tbl_certifications` | Certifications |
| `tbl_professional_skills` | Skills |
| `tbl_portfolios` | Portfolio items |
| `tbl_languages` | Languages |
| `tbl_memberships` | Memberships |
| `tbl_honors_and_awards` | Honors and awards |
| `tbl_hobbies_and_interests` | Hobbies and interests |
| `tbl_references` | References |
| `tbl_verifications` | Email PIN verification |
| `tbl_password_change_requests` | Temporary-password requests |
| `tbl_user_progresses` | Profile completion tracking |
| `tbl_user_activities` | Activity records |
| `tbl_user_meta` | Additional user metadata |

Models mirror the tables under `app/Models/`.

## Email and verification

By default the `mail` protocol is used. If delivery fails, the message is written to `writable/logs/` and the verification PIN or temporary password is also shown on screen in development. Configure SMTP in `.env` for production delivery.

## reCAPTCHA

reCAPTCHA is disabled by default in the shipped `.env` so registration works locally without Google keys. To enable it:

```ini
recaptcha.enabled = true
recaptcha.siteKey = your-site-key
recaptcha.secretKey = your-secret-key
```

When enabled without a secret key, the service allows local/demo submissions; with a secret key it verifies against Google's API.

## CV generation

CV PDFs are produced by `app/Services/CvService.php` using `tecnickcom/tcpdf` and the `dashboard/cv_pdf` view. The download is available at `/dashboard/cv`.

## Uploads

Profile photos are stored under `public/media_library/user_images/`, with generated thumbnails using the same base name plus `_thumb`.

## Project structure

```text
app/
  Config/            Routes, filters, database, email, reCAPTCHA
  Controllers/       Home, Auth, Dashboard
  Database/          Migration and seeder
  Filters/           AuthFilter
  Models/            One model per directory table
  Services/          EmailService, RecaptchaService, CvService
  Views/             layouts, partials, home, auth, dashboard
public/
  assets/design/     Theme CSS/JS/images/fonts
  media_library/     Uploaded profile images and thumbnails
  index.php          Front controller
writable/            Logs, cache, sessions, SQLite database
tests/               PHPUnit tests
```

## Security notes

- All POST forms include `csrf_field()`; the CSRF filter is enabled globally.
- The `auth` filter alias protects every `/dashboard` route.
- Passwords are hashed with `password_hash()`; existing plain-text values are upgraded on login.
- Keep `.env`, the SQLite database and uploaded user data out of version control.

## Testing

```bash
composer test
# or
vendor/bin/phpunit
```

## License

Released under the MIT License. See `LICENSE`.
