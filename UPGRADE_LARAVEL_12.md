# Laravel 12 Upgrade Notes

This repository has been prepared for Laravel 12 at the manifest/code level.

## What Changed

- `composer.json` upgraded to `laravel/framework:^12.0` and modern package ranges.
- CORS middleware migrated away from direct `fruitcake/laravel-cors` usage.
- `modules/commandor/composer.json` compatibility range expanded to include Laravel 12.
- `package.json` moved Inertia/Vue integration to `@inertiajs/vue3` and updated `ziggy-js`.

## Required Next Commands

Run these in an environment with internet access:

```bash
composer update
npm install
```

## Verification

After dependency refresh:

```bash
php artisan test
php artisan route:list
php artisan config:clear
```

## Important Compatibility Areas

- Voyager (`tcg/voyager`) is pinned to `dev-master` for Laravel 12 compatibility attempts.
- Betterde logger (`betterde/logger`) is pinned to `dev-master` for compatibility attempts.
- Validate admin panel/auth/permissions flows immediately after composer update.
