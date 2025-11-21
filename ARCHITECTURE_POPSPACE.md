# Architecture PopSpace - Trois Niveaux

## 🏗️ Structure Complète

### 1. **ADMIN** (Laravel Filament)
- **Accès**: `/admin`
- **Technologie**: Laravel Filament (déjà installé)
- **Rôle**: Super administrateur
- **Fonctionnalités**:
  - ✅ Créer des comptes POP PARRAIN
  - ✅ Valider les inscriptions d'influenceurs
  - ✅ Gérer les opportunités
  - ✅ Approuver les paiements
  - ✅ Valider les commissions
  - ✅ Voir les statistiques globales

### 2. **POP PARRAIN** (Interface Inertia/React)
- **Accès**: `/parrain/dashboard`
- **Inscription**: Créé par l'admin via Filament
- **Rôle**: Gestionnaire de réseau d'influenceurs
- **Fonctionnalités**:
  - ✅ Générer des codes POPP pour recruter
  - ✅ Voir ses filleuls (influenceurs recrutés)
  - ✅ Suivre ses commissions (10%)
  - ✅ Dashboard de statistiques
  - ✅ Liste de ses codes d'invitation

### 3. **INFLUENCEUR** (Interface Inertia/React + Laravel Breeze)
- **Accès**: `/dashboard`
- **Inscription**: Via formulaire Breeze avec code POPP obligatoire
- **Rôle**: Utilisateur standard
- **Fonctionnalités**:
  - ✅ S'inscrire avec code POPP (parrain obligatoire)
  - ✅ Voir les opportunités
  - ✅ Postuler aux campagnes
  - ✅ Gérer ses collaborations
  - ✅ Voir son solde et demander des retraits

## 🔐 Flow d'Authentification

```
┌─────────────────────────────────────────────────────────────┐
│                    POINTS D'ENTRÉE                          │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  /admin/login          → Admin (Filament)                  │
│  /login                → Influenceur/Parrain (Breeze)      │
│  /register             → Influenceur (avec code POPP)      │
│                                                             │
└─────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│                  APRÈS CONNEXION                            │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Admin        → Redirigé vers /admin                       │
│  POP PARRAIN  → Redirigé vers /parrain/dashboard           │
│  Influenceur  → Redirigé vers /dashboard                   │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

## 📊 Base de Données - Rôles

```sql
-- Table: user_roles
-- Valeurs possibles du champ 'role':
- 'admin'      → Super administrateur
- 'parrain'    → POP PARRAIN
- 'user'       → Influenceur (défaut)
```

### Règles Métier

1. **Un utilisateur = UN seul rôle principal**
2. **Admin créé manuellement** (déjà fait: admin@popspace.com)
3. **POP PARRAIN créé par admin** via Filament
4. **Influenceur s'inscrit** via Breeze avec code POPP

## 🚀 Implémentation

### Étape 1: Filament Admin Panel
- [x] Filament déjà installé
- [ ] Créer FilamentUserResource pour gérer users
- [ ] Créer CreateParrainAction dans Filament
- [ ] Créer OpportunityResource
- [ ] Créer CommissionResource

### Étape 2: Laravel Breeze pour Influenceurs
- [x] Breeze installé
- [ ] Publier vues Breeze (React/Inertia)
- [ ] Personnaliser formulaire inscription avec:
  - Champ `invitation_code` (POPP code)
  - Champs profil (nom, prénoms, pays, etc.)
  - Validation du code POPP
- [ ] Créer RegisterController personnalisé

### Étape 3: Interface POP PARRAIN
- [ ] Créer ParrainDashboard (Inertia page)
- [ ] Créer composants React:
  - GenerateCodeButton
  - FilleulsList
  - CommissionsTable
  - StatsCards

### Étape 4: Middleware de Redirection
- [ ] Créer RedirectIfAuthenticated personnalisé
- [ ] Rediriger selon rôle après login:
  ```php
  if ($user->isAdmin()) return redirect('/admin');
  if ($user->isParrain()) return redirect('/parrain/dashboard');
  return redirect('/dashboard');
  ```

## 📁 Structure des Fichiers

```
app/
├── Filament/
│   ├── Resources/
│   │   ├── UserResource.php (Admin géré ici)
│   │   ├── ParrainResource.php (Gestion POP PARRAIN)
│   │   ├── OpportunityResource.php
│   │   └── CommissionResource.php
│   └── Pages/
│       └── Dashboard.php (Stats admin)
│
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   └── RegisteredUserController.php (Breeze personnalisé)
│   │   └── Parrain/
│   │       ├── DashboardController.php
│   │       └── CodeController.php
│   └── Middleware/
│       ├── IsAdmin.php ✅ (déjà créé)
│       ├── IsParrain.php ✅ (déjà créé)
│       └── RedirectIfAuthenticated.php (à personnaliser)
│
└── Models/
    ├── User.php ✅
    ├── Parrainage.php ✅
    └── Commission.php ✅

resources/
├── js/
│   ├── Pages/
│   │   ├── Auth/
│   │   │   ├── Login.tsx (Breeze)
│   │   │   └── Register.tsx (Personnalisé pour influenceurs)
│   │   ├── Dashboard.tsx (Influenceur)
│   │   └── Parrain/
│   │       ├── Dashboard.tsx
│   │       ├── Filleuls.tsx
│   │       └── Codes.tsx
│   └── Components/
│       ├── Parrain/
│       │   ├── CodeGenerator.tsx
│       │   └── CommissionCard.tsx
│       └── Influencer/
│           └── OpportunityCard.tsx

routes/
├── web.php (Routes Inertia: login, register, dashboards)
├── api.php ✅ (API pour mobile)
└── filament.php (Routes admin - auto-généré)
```

## 🎯 Prochaines Actions

1. **Installer les vues Breeze** sans écraser l'existant
2. **Créer Filament Resources** pour admin
3. **Personnaliser formulaire d'inscription** avec code POPP
4. **Créer dashboard POP PARRAIN**
5. **Tester le flow complet**

## ⚠️ Points Importants

- **Ne PAS écraser** les fichiers Inertia existants
- **Garder l'API** (`routes/api.php`) pour mobile
- **Un admin minimum** dans la DB ✅ (admin@popspace.com)
- **Codes POPP** doivent avoir `parrain_id` non null
- **Commission 10%** automatique sur earnings influenceur
