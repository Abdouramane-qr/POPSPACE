# 🚀 GUIDE DE DÉMARRAGE RAPIDE - POPSPACE UNIFIÉ

**Date:** 07 Novembre 2025
**Version:** 1.0.0 - Projet Unifié

---

## ✅ PROJET UNIFIÉ AVEC SUCCÈS

Le projet POPSPACE est maintenant **100% unifié** en un seul répertoire Laravel suivant les conventions Laravel starter kit.

**Localisation:** `/home/suprox/Projet/Laravel/popspace-backend/`

---

## 📋 ARCHITECTURE

```
popspace-backend/               # Projet principal UNIFIÉ
├── app/                        # Backend Laravel
│   ├── Http/Controllers/       # API Controllers
│   ├── Models/                 # Eloquent Models
│   └── Services/              # Business Logic
├── resources/
│   ├── js/src/                # Frontend React (NOUVEAU)
│   │   ├── components/
│   │   ├── pages/
│   │   ├── services/
│   │   └── main.tsx
│   └── views/
│       └── app.blade.php      # Entry point SPA
├── vite.config.ts             # Configuration Vite + Laravel
├── package.json               # Dépendances frontend
└── composer.json              # Dépendances backend
```

---

## 🎯 DÉMARRAGE EN 2 ÉTAPES

### 1️⃣ Terminal 1 - Backend Laravel

```bash
cd /home/suprox/Projet/Laravel/popspace-backend
php artisan serve --port=8001
```

✅ Backend API accessible sur **http://localhost:8001/api**

### 2️⃣ Terminal 2 - Frontend Vite

```bash
cd /home/suprox/Projet/Laravel/popspace-backend
npm run dev
```

✅ Frontend accessible sur **http://localhost:8001** (servi par Laravel)
✅ Vite HMR sur **http://localhost:5173**

---

## 🌐 URLS D'ACCÈS

### En Développement

| Service | URL | Description |
|---------|-----|-------------|
| **Application complète** | http://localhost:8001 | Laravel serve la SPA React |
| **API Backend** | http://localhost:8001/api | Endpoints API REST |
| **Vite Dev Server** | http://localhost:5173 | Hot Module Replacement (HMR) |

### Points d'entrée Frontend

- **Landing:** http://localhost:8001/
- **Login:** http://localhost:8001/auth
- **Signup:** http://localhost:8001/signup
- **Dashboard:** http://localhost:8001/dashboard
- **Admin:** http://localhost:8001/admin

---

## 🔧 CONFIGURATION

### API Client

Le fichier `resources/js/src/lib/api-client.ts` utilise maintenant une **URL relative** :

```typescript
const API_BASE_URL = '/api';  // ✅ Fonctionne en dev et prod
```

Fini les URLs absolues ! L'API est accessible via le même domaine que le frontend.

### Vite + Laravel

Le fichier `vite.config.ts` est configuré avec :

```typescript
plugins: [
  laravel({
    input: ['resources/js/src/main.tsx'],
    refresh: true,
  }),
  react(),
]
```

### Routes Laravel

Le fichier `routes/web.php` contient un **catch-all** pour React Router :

```php
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
```

Toutes les routes frontend sont gérées par React Router côté client.

---

## 📦 COMMANDES UTILES

### Développement

```bash
# Démarrer backend
php artisan serve --port=8001

# Démarrer frontend (hot reload)
npm run dev

# Linter frontend
npm run lint
```

### Production

```bash
# Build des assets React
npm run build

# Les fichiers compilés seront dans public/build/
# Servir avec Laravel directement
php artisan serve
```

### Base de données

```bash
# Migrations
php artisan migrate

# Seeders
php artisan db:seed

# Reset + seed
php artisan migrate:fresh --seed
```

### Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

---

## ✨ AVANTAGES DE L'UNIFICATION

### ✅ Structure Unifiée
- Un seul répertoire de projet
- Pas de synchronisation entre 2 repos
- Configuration centralisée

### ✅ Déploiement Simplifié
- Un seul build (`npm run build`)
- Assets servis par Laravel
- Pas de configuration CORS complexe

### ✅ URLs Relatives
- API accessible via `/api`
- Fonctionne en dev et prod
- Pas de hardcoded URLs

### ✅ Hot Module Replacement
- Vite HMR fonctionnel
- Rechargement instantané
- Meilleure expérience développeur

---

## 🔍 VÉRIFICATION RAPIDE

### Tester que tout fonctionne :

1. **Backend opérationnel ?**
   ```bash
   curl http://localhost:8001/api/auth/login
   # Doit retourner une erreur JSON (normal, pas de credentials)
   ```

2. **Frontend opérationnel ?**
   - Ouvrir http://localhost:8001/
   - Doit afficher la landing page POPSPACE

3. **Vite HMR fonctionne ?**
   - Modifier un fichier dans `resources/js/src/`
   - Le navigateur doit se rafraîchir automatiquement

4. **API client fonctionne ?**
   - Se connecter via http://localhost:8001/auth
   - Email: `influencer1@example.bf`
   - Password: `password`
   - Doit rediriger vers le dashboard

---

## 🐛 TROUBLESHOOTING

### Erreur "Cannot find module"
```bash
cd /home/suprox/Projet/Laravel/popspace-backend
npm install --legacy-peer-deps
```

### Vite ne démarre pas
```bash
# Supprimer le cache Vite
rm -rf node_modules/.vite

# Relancer
npm run dev
```

### Erreur 404 sur routes React
Le catch-all Laravel doit être le **dernier** dans `routes/web.php`.

### Assets 404 après build
```bash
php artisan config:clear
npm run build
```

---

## 📚 DOCUMENTATION COMPLÈTE

- **README_UNIFICATION.md** - Documentation complète de l'unification
- **CLAUDE.md** - Instructions pour développement avec Claude
- **SESSION_A_FINALER.md** - Plan d'implémentation complet

---

## 🎉 PROCHAINES ÉTAPES

Le projet est maintenant **production-ready** pour :

- ✅ Développement avec HMR
- ✅ Build pour production
- ✅ Déploiement sur serveur
- ✅ Tests complets

**Bon développement ! 🚀**

---

**Auteur:** Claude Code
**Contact:** Support via issues GitHub
