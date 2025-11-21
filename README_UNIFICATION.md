# 🎯 POPSPACE - PROJET UNIFIÉ

**Date:** 07 Novembre 2025
**Structure:** Laravel + React SPA en un seul projet

---

## 📁 STRUCTURE DU PROJET

```
popspace-backend/ (Projet principal unifié)
├── app/                      # Code Laravel backend
│   ├── Http/Controllers/     # Controllers API
│   ├── Models/              # Eloquent Models
│   └── Services/            # Business Logic
├── database/                # Migrations & Seeders
├── resources/
│   ├── js/src/              # Code React Frontend
│   │   ├── components/      # Composants React
│   │   ├── pages/          # Pages React
│   │   ├── services/       # API Services
│   │   ├── hooks/          # Custom Hooks
│   │   ├── types/          # TypeScript Types
│   │   └── main.tsx        # Entry Point React
│   └── views/
│       └── app.blade.php    # Template Blade pour SPA
├── routes/
│   ├── api.php             # Routes API (Laravel Sanctum)
│   └── web.php             # Catch-all pour React Router
├── public/                  # Assets compilés (après build)
├── vite.config.ts          # Configuration Vite + Laravel
├── tailwind.config.ts      # Configuration Tailwind
├── tsconfig.json           # Configuration TypeScript
└── package.json            # Dépendances NPM

```

---

## 🚀 DÉMARRAGE DU PROJET

### 1. Prérequis

- PHP 8.2+
- Node.js 18+
- Composer
- PostgreSQL
- npm ou bun

### 2. Installation

```bash
# 1. Cloner le projet
cd /home/suprox/Projet/Laravel/popspace-backend

# 2. Installer dépendances PHP
composer install

# 3. Installer dépendances JavaScript
npm install --legacy-peer-deps

# 4. Configuration .env
cp .env.example .env
# Configurer DATABASE_URL, APP_KEY, etc.

# 5. Générer clé application
php artisan key:generate

# 6. Migrations
php artisan migrate --seed
```

### 3. Développement

**Démarrer backend ET frontend ensemble:**

```bash
# Terminal 1: Laravel backend (API)
php artisan serve

# Terminal 2: Vite dev server (HMR React)
npm run dev
```

Le projet sera accessible sur:
- **Frontend:** http://localhost:5173
- **Backend API:** http://localhost:8000/api

### 4. Production

```bash
# Build des assets React pour production
npm run build

# Les fichiers seront générés dans public/build/
# Servir avec Laravel directement
php artisan serve
```

---

## 🔧 CONFIGURATION

### Vite + Laravel

Le fichier `vite.config.ts` est configuré pour:
- ✅ Utiliser `laravel-vite-plugin` pour l'intégration
- ✅ React avec SWC pour compilation rapide
- ✅ Alias `@/` pointant vers `resources/js/src/`
- ✅ HMR (Hot Module Replacement) fonctionnel

### API Client

`resources/js/src/lib/api-client.ts` utilise:
- URL relative `/api` (fonctionne en dev et prod)
- Laravel Sanctum pour authentification
- Tokens stockés dans localStorage

### Routing

**Backend (Laravel):**
- `/api/*` → Routes API (authentification, données)
- `/` → Retourne `app.blade.php` (SPA React)

**Frontend (React):**
- React Router gère toute la navigation côté client
- Toutes les routes frontend sont catch par Laravel

---

## 📦 PACKAGES PRINCIPAUX

### Backend (PHP)
- Laravel 12
- Laravel Sanctum (Auth API)
- PostgreSQL

### Frontend (JavaScript)
- React 18
- TypeScript 5.8
- Vite 5.4
- Tailwind CSS 3.4
- shadcn/ui components
- TanStack Query (React Query)
- React Router 6
- React Hook Form + Zod

---

## 🗂️ MODULES IMPLÉMENTÉS

### ✅ Authentification
- Login / Register avec Sanctum
- Gestion tokens API
- Protection des routes

### ✅ Campagnes
- **Backend:** Opportunities, Applications, Collaborations
- **Frontend:** Liste campagnes, candidature, suivi collaborations
- **Admin:** CRUD campagnes, validation candidatures

### ✅ Paiements
- **Backend:** UserBalances, Payments, PaymentRequests
- **Frontend:** Solde, historique gains, demandes retrait
- **Admin:** Approbation gains/retraits, stats paiements

---

## 🛠️ COMMANDES UTILES

```bash
# Développement
npm run dev                 # Démarrer Vite dev server
php artisan serve          # Démarrer Laravel

# Build
npm run build              # Build production
npm run build:dev          # Build development

# Tests
npm run lint               # Linter TypeScript
php artisan test           # Tests PHP

# Database
php artisan migrate        # Migrations
php artisan db:seed        # Seeders
php artisan migrate:fresh --seed  # Reset + seed

# Cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

---

## 📝 COMPTES DE TEST

**Influenceur:**
- Email: `influencer1@example.bf`
- Password: `password`

**Admin:**
- Email: `admin@popspace.bf`
- Password: `password`

---

## 🔐 SÉCURITÉ

### CORS
Configuration dans `config/cors.php` :
```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_origins' => [env('FRONTEND_URL', 'http://localhost:5173')],
```

### Sanctum
Configuration dans `.env` :
```env
SANCTUM_STATEFUL_DOMAINS=localhost:5173,127.0.0.1:5173
SESSION_DOMAIN=localhost
```

---

## 🐛 TROUBLESHOOTING

### Erreur 404 sur les routes React
**Problème:** Rafraîchir une page React donne 404
**Solution:** Laravel catch toutes les routes dans `web.php`

### Erreur CORS
**Problème:** Requêtes API bloquées par CORS
**Solution:** Vérifier `SANCTUM_STATEFUL_DOMAINS` dans `.env`

### Assets non trouvés après build
**Problème:** CSS/JS 404 en production
**Solution:**
```bash
php artisan config:clear
npm run build
```

### HMR ne fonctionne pas
**Problème:** Changements React non reflétés
**Solution:**
```bash
# Redémarrer Vite
npm run dev
```

---

## 📊 ARCHITECTURE

### Frontend → Backend Communication

```
React Component
    ↓
Service (opportunity.service.ts)
    ↓
API Client (fetch + Bearer token)
    ↓
Laravel Route (/api/opportunities)
    ↓
Controller (OpportunityController)
    ↓
Model (Opportunity)
    ↓
PostgreSQL Database
```

### Authentification Flow

```
Login Form (React)
    ↓
authService.login()
    ↓
POST /api/auth/login
    ↓
AuthController@login
    ↓
Return Sanctum Token
    ↓
Token saved in localStorage
    ↓
Subsequent requests include Bearer token
```

---

## 🎯 PROCHAINES ÉTAPES

- [ ] Tests E2E (Playwright/Cypress)
- [ ] CI/CD Pipeline
- [ ] Déploiement production
- [ ] Documentation API (Swagger)
- [ ] Optimisations performance
- [ ] PWA Support

---

## 📞 SUPPORT

**Documentation:**
- Laravel: https://laravel.com/docs
- React: https://react.dev
- Vite: https://vitejs.dev
- TanStack Query: https://tanstack.com/query

**Fichiers importants:**
- `CLAUDE.md` - Instructions développeur
- `IMPLEMENTATION_FINALE.md` - Détails implémentation
- `TESTS_RAPPORT.md` - Guide de tests

---

**Version:** 1.0.0 - Projet Unifié
**Auteur:** Claude Code
**Date:** 07 Novembre 2025

🚀 **POPSPACE - Influencer Marketing Platform for Africa**
