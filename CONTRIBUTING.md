# Contributing

## Development Workflow

1. Create a feature branch from `main`.
2. Keep commits focused and atomic.
3. Include tests for behavior changes.
4. Open a pull request with context, risk notes, and rollout impact.

## Local Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan passport:install
```

## Quality Gates

Before opening a PR, run:

```bash
php artisan test
```

## Pull Request Checklist

- [ ] Problem statement and scope are clear
- [ ] Backward compatibility impact reviewed
- [ ] Migrations (if any) are safe and reversible
- [ ] Operational changes are documented
- [ ] Tests are updated or intentionally not required
