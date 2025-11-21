# Plan d'Intégration Breeze + Configuration Finale

## ✅ Ressources Filament Créées

Les resources suivantes ont été générées automatiquement:
1. **UserResource** - Gestion des utilisateurs
2. **ParrainageResource** - Gestion des relations parrain-filleul
3. **CommissionResource** - Gestion des commissions
4. **OpportunityResource** - Gestion des opportunités
5. **PaymentRequestResource** - Gestion des demandes de retrait

Accès: http://172.18.103.236:8000/admin

## 🎨 Intégration Breeze

### Option 1: Installation Manuelle (Recommandée)

Au lieu d'installer Breeze qui pourrait écraser vos fichiers Inertia existants, créons les pages nécessaires manuellement:

#### Pages à Créer

**1. Login (`resources/js/Pages/Auth/Login.tsx`)**
- Formulaire email/password
- Lien "Mot de passe oublié"
- Lien vers inscription

**2. Register (`resources/js/Pages/Auth/Register.tsx`)**
- Email, Password, Pseudonyme
- **Code POPP (obligatoire)**
- Nom, Prénoms, Pays, Ville
- Validation côté client du code POPP

**3. Dashboard Influenceur (`resources/js/Pages/Dashboard.tsx`)**
- Mes opportunités
- Mes collaborations
- Mon solde
- Historique de paiements

**4. Dashboard POP PARRAIN (`resources/js/Pages/Parrain/Dashboard.tsx`)**
- Mes filleuls
- Mes commissions
- Générer code POPP
- Statistiques

### Option 2: Breeze Minimal (Si vous choisissez d'installer)

```bash
# NE PAS EXÉCUTER MAINTENANT - Juste pour référence
php artisan breeze:install react --pest
npm install
npm run build
```

Mais cela écrasera certains fichiers. Préférez l'option 1.

## 🔧 Configuration Routes

### Routes Web (à ajouter dans `routes/web.php`)

```php
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Parrain\DashboardController as ParrainDashboardController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route d'accueil
Route::get('/', function () {
    return Inertia::render('Welcome');
});

// Routes authentification (Breeze style)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

// Routes authentifiées
Route::middleware(['auth'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Influenceur (utilisateurs normaux)
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes POP PARRAIN
    Route::middleware(['parrain'])->prefix('parrain')->group(function () {
        Route::get('/dashboard', [ParrainDashboardController::class, 'index'])->name('parrain.dashboard');
        Route::get('/filleuls', [ParrainDashboardController::class, 'filleuls'])->name('parrain.filleuls');
        Route::get('/commissions', [ParrainDashboardController::class, 'commissions'])->name('parrain.commissions');
        Route::post('/codes/generate', [ParrainDashboardController::class, 'generateCode'])->name('parrain.codes.generate');
    });
});
```

## 📝 Controllers à Créer

### 1. AuthController pour Inertia

```bash
php artisan make:controller Auth/AuthController
```

Contenu: Gérer login/register avec Inertia

### 2. ParrainDashboardController

```bash
php artisan make:controller Parrain/DashboardController
```

Contenu: Dashboards et actions POP PARRAIN

### 3. ProfileController

```bash
php artisan make:controller ProfileController
```

Contenu: Gérer le profil utilisateur

## 🎯 Middleware de Redirection

Créer `app/Http/Middleware/RedirectBasedOnRole.php`:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectBasedOnRole
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()) {
            // Admin → Filament
            if ($request->user()->isAdmin()) {
                return redirect('/admin');
            }

            // POP PARRAIN → Dashboard Parrain
            if ($request->user()->isParrain()) {
                return redirect()->route('parrain.dashboard');
            }

            // Influenceur → Dashboard normal
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
```

Enregistrer dans `bootstrap/app.php`:
```php
$middleware->alias([
    'redirect.role' => \App\Http\Middleware\RedirectBasedOnRole::class,
]);
```

## 🗂️ Structure Frontend Finale

```
resources/js/
├── Pages/
│   ├── Auth/
│   │   ├── Login.tsx           # À créer
│   │   ├── Register.tsx        # À créer (avec code POPP)
│   │   └── ForgotPassword.tsx  # À créer
│   │
│   ├── Dashboard.tsx           # Dashboard Influenceur
│   │
│   ├── Parrain/
│   │   ├── Dashboard.tsx       # Dashboard POP PARRAIN
│   │   ├── Filleuls.tsx        # Liste filleuls
│   │   ├── Commissions.tsx     # Liste commissions
│   │   └── Codes.tsx           # Gestion codes POPP
│   │
│   ├── Opportunities/
│   │   ├── Index.tsx           # Liste opportunités
│   │   └── Show.tsx            # Détails opportunité
│   │
│   ├── Collaborations/
│   │   ├── Index.tsx           # Mes collaborations
│   │   └── Show.tsx            # Détails collaboration
│   │
│   └── Profile/
│       ├── Edit.tsx            # Éditer profil
│       └── Partials/
│           ├── UpdateProfileForm.tsx
│           └── UpdatePasswordForm.tsx
│
├── Components/
│   ├── Parrain/
│   │   ├── CodeGenerator.tsx   # Bouton générer code
│   │   ├── FilleulCard.tsx     # Card filleul
│   │   └── CommissionTable.tsx # Table commissions
│   │
│   ├── Influencer/
│   │   ├── OpportunityCard.tsx # Card opportunité
│   │   ├── BalanceCard.tsx     # Affichage solde
│   │   └── WithdrawalForm.tsx  # Formulaire retrait
│   │
│   └── Shared/
│       ├── Navbar.tsx          # Navigation
│       ├── Footer.tsx          # Pied de page
│       └── AuthLayout.tsx      # Layout auth
│
└── Layouts/
    ├── AppLayout.tsx           # Layout principal
    └── GuestLayout.tsx         # Layout invités
```

## 🚀 Commandes de Génération

```bash
# Controllers
php artisan make:controller Auth/AuthController
php artisan make:controller Parrain/DashboardController
php artisan make:controller ProfileController
php artisan make:controller OpportunityController
php artisan make:controller CollaborationController

# Middleware
php artisan make:middleware RedirectBasedOnRole

# Requests (validation)
php artisan make:request Auth/RegisterRequest
php artisan make:request Auth/LoginRequest
php artisan make:request Parrain/GenerateCodeRequest
```

## 📋 Checklist d'Implémentation

- [x] Filament Resources créées
- [x] User model compatible Filament
- [ ] Controllers Inertia créés
- [ ] Routes web configurées
- [ ] Middleware de redirection
- [ ] Pages Inertia Auth
- [ ] Dashboard Influenceur
- [ ] Dashboard POP PARRAIN
- [ ] Composants UI
- [ ] Layouts

## 🧪 Tests à Effectuer

### 1. Accès Admin Filament
```
URL: http://172.18.103.236:8000/admin
Login: admin@popspace.com / admin123
✅ Vérifier accès au panel
✅ Créer un POP PARRAIN
✅ Générer un code POPP
```

### 2. Inscription Influenceur
```
URL: http://172.18.103.236:8000/register
✅ Remplir formulaire avec code POPP
✅ Vérifier création user + parrainage
✅ Vérifier statut = pending
```

### 3. Validation Admin
```
✅ Admin valide l'influenceur
✅ Statut passe à active
```

### 4. Flow Complet
```
✅ Influenceur postule à opportunité
✅ Admin accepte
✅ Collaboration créée
✅ Influenceur soumet deliverables
✅ Admin valide
✅ Commission 10% auto-créée pour parrain
✅ Admin paie commission
✅ Balance parrain mise à jour
```

## 📌 Prochaine Étape

Voulez-vous que je:
1. Crée les controllers manquants ?
2. Crée les pages Inertia de base ?
3. Configure les routes web complètes ?
4. Tout en une fois ?

Dites-moi et je continue!
