# Productor

Productor is a Laravel-based B2B product integration platform for ingesting, normalizing, and distributing product catalog data between companies and partners.

> Upgrade status: dependency constraints are prepared for Laravel 12. Run Composer/NPM install steps to refresh lock files and vendor packages.

## Highlights

- Admin operations panel under `/proudmin` (Voyager + custom controllers)
- API surface under `/api/v1` for company and partner workflows
- Queue-first processing pipeline for heavy product operations
- Optional Elasticsearch indexing and RabbitMQ distribution
- Health endpoint at `/healthz` for uptime checks and monitoring

## Tech Stack

- PHP 8.2+
- Laravel 12
- MySQL (recommended primary database)
- Redis (queues/cache/session)
- Laravel Horizon + scheduler for background orchestration
- Optional integrations: AWS S3, Elasticsearch, RabbitMQ

## Quick Start

1. Install dependencies:

```bash
composer install
npm install
```

If you are upgrading an existing checkout, refresh dependencies:

```bash
composer update
npm install
```

2. Configure environment:

```bash
cp .env.example .env
php artisan key:generate
```

3. Prepare services and database, then run migrations:

```bash
php artisan migrate
php artisan passport:install
php artisan storage:link
```

4. Build assets and run the app:

```bash
npm run dev
php artisan serve
```

5. Start async workers (recommended for local parity):

```bash
php artisan queue:work
php artisan schedule:work
```

## Environment Configuration

Use [`.env.example`](.env.example) as the baseline. Key variables:

- `APP_URL`, `APP_ENV`, `APP_DEBUG`, `APP_FORCE_HTTPS`
- `DB_*` and `REDIS_*`
- `QUEUE_CONNECTION`, `FILESYSTEM_DRIVER`
- `ELASTIC_*` and `ELASTICSEARCH_*` (if search/indexing is enabled)
- `RABBITMQ_*` (if product messaging is enabled)
- `AWS_*` + `UPLOAD_TO_AWS` (if cloud file storage is enabled)

## Operational Commands

- `php artisan horizon` for queue monitoring
- `php artisan schedule:work` for cron-like command execution
- `php artisan route:list` to inspect all current routes

## API Overview

Base prefix: `/api/v1`

- `POST /companies/login`
- `POST /partners/login`
- Authenticated company product endpoints under `/companies/products`
- Authenticated partner search/get endpoints under `/partners/*`

See [routes/api.php](routes/api.php) for the source of truth.

## Testing

Run tracked stable tests:

```bash
php artisan test
```

Note: `tests/Feature/Api` is excluded from the default suite in [`phpunit.xml`](phpunit.xml) because those tests depend on external service contracts and dedicated test data.

## Deployment Checklist

1. Set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_FORCE_HTTPS=true`.
2. Run `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
3. Ensure queue workers and scheduler are managed by your process manager (Supervisor/systemd).
4. Validate storage and queue backends before cutover.
5. Expose `/healthz` to your monitoring system.

## Project Structure

```text
app/                 Core domain logic, jobs, controllers, traits
config/              Framework and integration configuration
database/migrations  Schema history
modules/commandor    Local package for command orchestration
resources/           Blade views, JS, CSS/SASS assets
routes/              Web, admin, API, and console routes
tests/               Unit and feature tests
```

## Contributing, Security, and License

- Contributing guide: [CONTRIBUTING.md](CONTRIBUTING.md)
- Security policy: [SECURITY.md](SECURITY.md)
- Publishing checklist: [PUBLISHING.md](PUBLISHING.md)
- License: [MIT](LICENSE)
