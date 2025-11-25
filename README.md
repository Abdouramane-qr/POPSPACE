# POPSPACE Backend (Laravel + Inertia React)

Plateforme POPSPACE pour influenceurs et parrains. Backend Laravel (Sanctum, Inertia React) avec dashboards rôle-based, parrainage et gestion de campagnes.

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
- Influenceur : création et suivi de campagnes via `/dashboard` (tableau des campagnes + détails/édition brouillon).
- Parrain : dashboard `/parrain/dashboard` (commissions, code POPP master, derniers filleuls avec filtre actif/en attente, lien “Voir tout” vers `/parrain/filleuls`).

## Sécurité & bonnes pratiques
- Ne pas committer les fichiers `.env*` ou secrets ; utiliser des variables d’environnement.
- Sanctum stateful activé (`statefulApi`) pour les appels SPA.
- Throttle appliqué sur les routes publiques d’auth (register/login/reset/verify-invitation).
- Middleware `SecurityHeaders` ajoute X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy (HSTS en prod).

## Tests
```bash
php artisan test
```
Tous les tests actuels passent (61 tests au dernier run).

## Ressources
- Branding UI : `BRANDING.md`
- Architecture : `ARCHITECTURE_POPSPACE.md`, `ARCHITECTURE_SUMMARY.md`
- Historique des incidents : `ISSUES_LOG.md`
