# POPSPACE Backend (Laravel + Inertia React)

Plateforme POPSPACE pour posteurs et parrains. Backend Laravel (Sanctum, Inertia React) avec dashboards rôle-based, parrainage et gestion de campagnes.

## Prérequis
- PHP 8.2+, Composer
- Node 18+, npm
- PostgreSQL (par défaut), ou adapter `.env`

## Démarrage rapide
1) Copier le `.env` et ajuster base de données / URL :
   ```bash
   cp .env.example .env
   # éditer DB_*, APP_URL (ex: http://localhost:8000)
   ```
2) Installer et préparer l’app :
   ```bash
   composer setup
   # si besoin : php artisan migrate --seed
   ```
3) Lancer l’environnement dev complet (API + Vite) :
   ```bash
   composer dev
   # ou avec SSR : composer dev:ssr
   ```

## Scripts utiles
- Frontend : `npm run dev`, build prod `npm run build`, SSR `npm run build:ssr`
- QA : `npm run lint`, `npm run format:check`, `npm run types`
- Tests : `php artisan test` ou `composer test`

## Flux principaux
- Posteur : création et suivi de campagnes via `/dashboard` (tableau des campagnes + détails/édition brouillon).
- Parrain : dashboard `/parrain/dashboard` (commissions, code POPP master, derniers filleuls avec filtre actif/en attente, lien “Voir tout” vers `/parrain/filleuls`).
- PopStar : création via Filament, email de bienvenue avec contrat joint (PDF dans `resources/contracts/Contrat_PopStar.pdf`).

## Sécurité & bonnes pratiques
- Ne pas committer les fichiers `.env*` ou secrets ; utiliser des variables d’environnement.
- Sanctum stateful activé (`statefulApi`) pour les appels SPA.
- Throttle appliqué sur les routes publiques d’auth (register/login/reset/verify-invitation).
- Middleware `SecurityHeaders` ajoute X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy (HSTS en prod).

## Déploiement (checklist rapide)
1) Dépendances : `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build` (et `npm run build:ssr` si SSR).
2) Config : `.env` avec `APP_URL`, `APP_KEY`, `DB_*`, `MAIL_*`, `MAIL_LEADS_TO`, `SLACK_WEBHOOK_URL_LEADS` (optionnel), `MOCK_PAYOUT_*` si besoin. `php artisan key:generate` si clé absente.
3) Base : `php artisan migrate --force`; `php artisan storage:link`.
4) Cache/perf : `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
5) Workers : queue `php artisan queue:work --daemon` (ou supervisor), cron `* * * * * php artisan schedule:run` (inclut l’agrégation vues sociales), relancer horizon le cas échéant.
6) Fichiers : écrire `storage/` et `bootstrap/cache`; déployer `resources/contracts/Contrat_PopStar.pdf` pour l’email PopStar.

## Tests
```bash
php artisan test
```
Tous les tests actuels passent (61 tests au dernier run).

**Need the deployment checklist in English?**  
Here is a short version:
1) Deps: `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build` (and `npm run build:ssr` if SSR).
2) Env: `.env` with `APP_URL`, `APP_KEY`, `DB_*`, `MAIL_*`, `MAIL_LEADS_TO`, `SLACK_WEBHOOK_URL_LEADS` (optional), `MOCK_PAYOUT_*` if needed. Run `php artisan key:generate` if missing.
3) DB/Files: `php artisan migrate --force`; `php artisan storage:link`; ensure `storage/` + `bootstrap/cache` writable.
4) Cache: `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
5) Workers: `php artisan queue:work --daemon` (or supervisor), cron `* * * * * php artisan schedule:run` (includes social views aggregation).
6) Assets/Contracts: ship `resources/contracts/Contrat_PopStar.pdf` for PopStar welcome email attachment.

## Ressources
- Branding UI : `BRANDING.md`
- Architecture : `ARCHITECTURE_POPSPACE.md`, `ARCHITECTURE_SUMMARY.md`
- Historique des incidents : `ISSUES_LOG.md`
