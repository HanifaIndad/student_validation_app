# Project Guidelines

## Code Style
Follow the existing CodeIgniter 4 PHP style in `app/`. Keep controllers thin, prefer framework helpers and validation patterns already used in the codebase, and match the current namespace layout under `App\Controllers`, `App\Models`, `App\Filters`, and `Config\`.

## Architecture
This is a CodeIgniter 4 app with role-based areas split across `app/Controllers/Admin`, `app/Controllers/Cashier`, and `app/Controllers/Customer`. Route and filter behavior is defined in `app/Config/Routes.php`, and `public/` is the web root with the front controller in `public/index.php`.

## Build and Test
Install PHP dependencies with `composer install`. Run backend tests with `composer test` or `vendor\bin\phpunit` on Windows. If you need to regenerate Tailwind assets, use the Tailwind CLI from `package.json` and write the output to `public/css/output.css`; there is no dedicated npm build script in this repo.

## Conventions
Copy `env copy` to `.env` and configure environment-specific settings there. Keep auth and access control aligned with the existing role filters in `app/Config/Routes.php`. When adding new code, follow the existing file organization instead of introducing new top-level patterns. For broader framework notes, link to `README.md` and `tests/README.md` rather than duplicating them.
