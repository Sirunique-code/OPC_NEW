# OPC - Online Plagiarism Checker

A Laravel 12 web application for comparing two texts or documents (`.txt`, `.pdf`, `.docx`) to measure similarity and highlight word-level differences directly in the browser without storing user content.

## Features

- **Home (`/`)**: Overview of the plagiarism checker and target audiences.
- **About (`/about`)**: Project background and academic integrity mission.
- **Check Plagiarism (`/check-plagiarism`)**:
  - Paste two texts directly or upload `.txt`, `.pdf` (via PDF.js), or `.docx` (via Mammoth.js) files.
  - Computes normalized word similarity percentage and renders an XSS-safe word-level diff highlighting matches, content-1-only words, and content-2-only words.
- **Health Check (`/up`)**: Built-in Laravel health endpoint for load balancers and container orchestrators.

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12, Livewire 3.6
- **Frontend:** Bootstrap 5, Vite, Tailwind CSS 4, PDF.js, Mammoth.js
- **Database:** SQLite by default (MySQL / PostgreSQL supported via `.env`)

## Local Development

```bash
# 1. Install dependencies
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Create SQLite database (if using sqlite) and run migrations
touch database/database.sqlite
php artisan migrate

# 4. Build frontend assets (or run `composer dev` for hot reload)
npm run build

# 5. Start local server & run tests
php artisan serve
php artisan test
```

## Production Deployment

### Option 1: Docker (Render, Railway, Fly.io, Coolify, ECS, VPS)

A multi-stage `Dockerfile` and `docker/entrypoint.sh` are included:

```bash
docker build -t opc-app .
docker run -d -p 8080:80 \
  -e APP_ENV=production \
  -e APP_DEBUG=false \
  -e APP_KEY="base64:YOUR_GENERATED_APP_KEY" \
  -e APP_URL="https://your-domain.com" \
  opc-app
```

- Set `PORT` if your platform injects a custom listening port (handled automatically by `docker/entrypoint.sh`).
- Generate an `APP_KEY` locally with `php artisan key:generate --show`.
- Set `FORCE_HTTPS=true` (or use an `https://` `APP_URL`) when terminating TLS behind a reverse proxy.

### Option 2: Vercel (`vercel-php`)

A `vercel.json`, `api/index.php`, and `.vercelignore` are included for serverless deployment on Vercel:

1. Import the repository into Vercel (leave **Framework Preset** as `Other` / `null` — configured in `vercel.json`).
2. Add `APP_KEY` in **Project Settings → Environment Variables** (generate one locally with `php artisan key:generate --show`).
3. Deploy — `vercel.json` builds Vite assets (`npm run build`), serves `public/` static assets directly, routes PHP requests to `api/index.php` via `vercel-php`, and points caches/views/logs to `/tmp` and `stderr`.

### Option 3: Traditional Server (Nginx / Apache + PHP-FPM)

1. Point your web server's document root to the `public/` directory.
2. Configure `.env` with `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain.com`, a generated `APP_KEY`, and your database credentials.
3. Run the production build and optimization commands:

```bash
composer install --no-dev --optimize-autoloader --no-interaction
npm ci && npm run build
php artisan migrate --force
php artisan optimize
```

4. Ensure `storage/` and `bootstrap/cache/` are writable by the web server user (`www-data`).

### Optional: Livewire Web Search Component

The `App\Livewire\Pages\PlagiarismChecker` component supports checking snippets via the Google Custom Search API if you configure `GOOGLE_API_KEY` and `GOOGLE_SEARCH_CX` in `.env`.
