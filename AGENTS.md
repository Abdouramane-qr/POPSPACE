# Repository Guidelines

## Project Structure & Module Organization
- `app/` holds domain logic (Actions, Http controllers, Jobs, Models, Services, Filament admin).
- `routes/web.php`, `routes/api.php`, `routes/settings.php`, `routes/console.php` define entry points.
- `resources/js` (Inertia React pages/layouts), `resources/js-spa` (SPA assets), `resources/css`, `resources/views` (Blade/email templates).
- `database/migrations`, `database/seeders`, `database/factories` manage schema and fixtures; `storage/` stores logs/uploads.
- `tests/Feature` for integration flows and `tests/Unit` for isolated logic.

## Build, Test, and Development Commands
- `composer setup` — install PHP deps, copy `.env` if missing, generate key, run migrations, install Node deps, build assets.
- `composer dev` — start PHP server, queue worker, Laravel Pail logs, and Vite dev server together.
- `composer dev:ssr` — run the same stack plus Inertia SSR (`php artisan inertia:start-ssr`).
- Frontend: `npm run dev` (Vite), `npm run build` (prod bundle), `npm run build:ssr` (client + SSR).
- QA: `npm run lint`, `npm run format` / `npm run format:check`, `npm run types`.
- Tests: `composer test` or `php artisan test`; filter with `php artisan test --filter ProfileTest`.

## Coding Style & Naming Conventions
- PHP: follow Laravel/Pint defaults (`./vendor/bin/pint`), PSR-4 namespaces under `App\\`; suffix controllers with `Controller`, jobs with `Job`, actions with `Action`.
- JS/TS: Prettier + ESLint enforced; prefer TypeScript typings; components in PascalCase files, hooks/utilities in camelCase.
- Config lives in `config/*.php`; secrets stay in `.env` (never commit). Use Tailwind utility classes for styling.

## Testing Guidelines
- Pest is configured via `tests/Pest.php`; write new tests in Pest style unless extending legacy PHPUnit cases.
- Place HTTP/domain flows in `tests/Feature`, pure functions/services in `tests/Unit`; name files `SomethingTest.php`.
- Rely on factories and database transactions; stub external calls where possible; add regression tests for every bug fix.

## Commit & Pull Request Guidelines
- Write imperative, concise commit subjects (`Add OTP enrollment flow`), ~72 chars; include scope prefixes (`feat`, `fix`, `chore`) if useful.
- PRs should explain intent, list migrations/env changes, and mention impacts on queues or schedulers; attach screenshots/GIFs for UI changes.
- Link relevant issues/tickets and ensure tests and lint checks pass before requesting review.

## Security & Configuration Tips
- Do not commit `.env` or `storage/` artifacts; rotate app keys with `php artisan key:generate` when needed.
- After config changes, run `php artisan config:clear` (and `cache:clear` if cache keys move); restart queue workers after job or listener changes.
