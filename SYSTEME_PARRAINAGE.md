# 🎯 SYSTÈME DE PARRAINAGE POPSPACE

## Architecture Trois-Tiers

```
┌─────────────────────────────────────────────┐
│           ADMIN (Super Admin)               │
│  - Crée les POP PARRAINS                    │
│  - Valide les utilisateurs                  │
│  - Gère les paiements                       │
└─────────────────────────────────────────────┘
                    │
                    │ crée parrain
                    ▼
┌─────────────────────────────────────────────┐
│        POP PARRAIN (Code: POPP2025-ABC123)  │
│  - Reçoit 1 CODE UNIQUE à sa création       │
│  - Partage ce code à ses filleuls           │
│  - Code réutilisable INFINIMENT             │
│  - Reçoit 10% sur TOUS ses filleuls         │
└─────────────────────────────────────────────┘
                    │
                    │ partage son code unique
                    ▼
┌─────────────────────────────────────────────┐
│   INFLUENCEUR 1 (utilise POPP2025-ABC123)   │
│   INFLUENCEUR 2 (utilise POPP2025-ABC123)   │
│   INFLUENCEUR 3 (utilise POPP2025-ABC123)   │
│   INFLUENCEUR 4 (utilise POPP2025-ABC123)   │
│                    ...                       │
│   Tous filleuls du MÊME PARRAIN             │
└─────────────────────────────────────────────┘
```

## 📊 Comptes de Test Disponibles

### 1. ADMIN
| Email | Password | Dashboard |
|-------|----------|-----------|
| admin@popspace.bf | password123 | `/admin` |

### 2. POP PARRAINS

#### Ibrahim Parrain (Nouveau - Test Complet)
- **Email**: ibrahim.parrain@popspace.bf
- **Password**: `Temp21950!`
- **Code POPP**: `POPP2025-2SHXRS`
- **Utilisations**: 0/∞ (INFINI)
- **Expiration**: JAMAIS
- **Dashboard**: `/parrain/dashboard`

#### Amadou Parrain
- **Email**: parrain1@popspace.bf
- **Password**: password123
- **Codes POPP**:
  - `POPP051F9DF9` (1/5) - Utilisé par Aïcha_Style
  - `POPPF0EED3C8` (0/5)
  - `POPPBAAC5122` (0/5)
- **Filleuls**: 1 (Aïcha_Style)

#### Fatou Parrain
- **Email**: parrain2@popspace.bf
- **Password**: password123
- **Codes POPP**: 3 codes (0 filleuls)

### 3. INFLUENCEURS
- **Total**: 9 influenceurs
- **Avec parrain**: 1 (Aïcha_Style)
- **Sans parrain**: 8 (disponibles pour tests)

## 🔄 Workflow de Création d'un POP PARRAIN

### 1. L'Admin Crée le Parrain

```php
// Dans Filament ou via API
$parrain = User::create([
    'email' => 'nouveau.parrain@example.com',
    'pseudonyme' => 'Nouveau_Parrain',
    'password' => Hash::make($tempPassword),
    'status' => 'active',
    // ...
]);

// Assigner le rôle
UserRole::create([
    'user_id' => $parrain->id,
    'role' => 'parrain',
]);

// Déclencher l'event
event(new ParrainCreated($parrain, $tempPassword));
```

### 2. Event ParrainCreated Déclenché

L'event contient :
- `$parrain` - Le user parrain
- `$temporaryPassword` - Mot de passe temporaire (optionnel)

### 3. Listener GenerateMasterCodeForParrain

**Actions automatiques :**

1. ✅ Génère un code unique `POPP{ANNÉE}-{6_CARACTÈRES}`
2. ✅ Crée l'InvitationCode avec :
   - `is_master_code = true`
   - `max_uses = NULL` (infini)
   - `expires_at = NULL` (jamais)
   - `parrain_id = $parrain->id`
3. ✅ Envoie l'email de bienvenue

### 4. Email de Bienvenue Envoyé

**Template** : `resources/views/emails/parrain/welcome.blade.php`

**Contenu** :
- 🎉 Message de bienvenue
- 📦 Code POPP dans un encadré stylisé
- 🔑 Identifiants de connexion (si password temporaire)
- 📊 Lien vers le dashboard parrain
- ℹ️ Instructions d'utilisation

**Exemple d'email** :

```
Objet: 🎉 Bienvenue chez POPSPACE - Votre code parrain

Bonjour Ibrahim_Parrain,

Vous êtes maintenant POP PARRAIN sur POPSPACE !

┌─────────────────────────┐
│   POPP2025-2SHXRS       │
└─────────────────────────┘

Partagez ce code à vos futurs filleuls !
Chaque influenceur qui s'inscrit avec votre code
devient votre filleul et vous rapporte 10% de commission.

✨ Votre code est réutilisable à l'infini.

[Accéder à mon dashboard parrain]

Vos identifiants:
- Email: ibrahim.parrain@popspace.bf
- Mot de passe temporaire: Temp21950!

L'équipe POPSPACE 🚀
```

## 💰 Système de Commissions

### Flux de Commission

```
INFLUENCEUR reçoit 1000 FCFA (collaboration)
          ↓
     [Event: PaymentCompleted déclenché]
          ↓
     [Listener: CreateCommissionForParrain]
          ↓
   Commission créée: 100 FCFA (10%)
          ↓
     [Admin approuve la commission]
          ↓
   PARRAIN reçoit 100 FCFA dans son balance
```

### Taux de Commission
- **Défaut** : 10% de tous les gains du filleul
- **Configurable** : Modifiable par commission dans `parrainages.commission_rate`

## 🗄️ Structure de la Base de Données

### Table `invitation_codes`

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | UUID | Primary key |
| `code` | string | Code POPP (ex: POPP2025-ABC123) |
| `parrain_id` | UUID | POP PARRAIN propriétaire |
| `is_master_code` | boolean | **true** = Code unique du parrain (1 seul) |
| `max_uses` | int/NULL | **NULL** = infini, sinon nombre max |
| `current_uses` | int | Nombre d'utilisations actuelles |
| `expires_at` | datetime/NULL | **NULL** = jamais, sinon date expiration |
| `status` | string | unused, used, revoked, expired |

**Index unique** : Un seul code master par parrain (PostgreSQL partial unique index)

```sql
CREATE UNIQUE INDEX invitation_codes_parrain_master_unique
ON invitation_codes(parrain_id)
WHERE is_master_code = true AND parrain_id IS NOT NULL;
```

### Table `parrainages`

| Colonne | Type | Description |
|---------|------|-------------|
| `id` | UUID | Primary key |
| `parrain_id` | UUID | POP PARRAIN |
| `filleul_id` | UUID | Influenceur parrainé (unique) |
| `invitation_code_id` | UUID | Code POPP utilisé |
| `commission_rate` | decimal(5,2) | Taux % (défaut 10.00) |
| `status` | enum | active, inactive, suspended |
| `parrainee_at` | datetime | Date du parrainage |

**Contrainte** : 1 filleul = 1 seul parrain (unique sur `filleul_id`)

## 🔧 Fichiers Modifiés

### Migrations
- `2025_11_20_193959_update_invitation_codes_for_master_code_system.php`

### Events
- `app/Events/ParrainCreated.php`

### Listeners
- `app/Listeners/GenerateMasterCodeForParrain.php`

### Mails
- `app/Mail/ParrainWelcomeMail.php`
- `resources/views/emails/parrain/welcome.blade.php`

### Models
- `app/Models/InvitationCode.php` - Ajout `is_master_code` dans fillable

### Providers
- `app/Providers/AppServiceProvider.php` - Enregistrement de l'event

## 📝 Tests du Système

### Test 1 : Création d'un Parrain

```bash
php artisan tinker
```

```php
use App\Models\User;
use App\Models\UserRole;
use App\Events\ParrainCreated;
use Illuminate\Support\Facades\Hash;

$tempPassword = 'Test12345!';

$parrain = User::create([
    'email' => 'test@example.com',
    'telephone' => '+22670123456',
    'pseudonyme' => 'Test_Parrain',
    'password' => Hash::make($tempPassword),
    'status' => 'active',
    'email_verified' => true,
    'profile_completed' => true,
]);

UserRole::create(['user_id' => $parrain->id, 'role' => 'parrain']);

event(new ParrainCreated($parrain, $tempPassword));

// Vérifier le code
$code = \App\Models\InvitationCode::where('parrain_id', $parrain->id)
    ->where('is_master_code', true)
    ->first();

echo "Code créé: " . $code->code;
```

### Test 2 : Utilisation du Code par un Influenceur

```php
$code = 'POPP2025-2SHXRS'; // Code d'Ibrahim

// Dans le formulaire d'inscription
$invitationCode = \App\Models\InvitationCode::where('code', $code)->first();

if ($invitationCode && $invitationCode->isValid()) {
    // Créer l'utilisateur
    $influencer = User::create([...]);

    // Créer la relation de parrainage
    \App\Models\Parrainage::create([
        'parrain_id' => $invitationCode->parrain_id,
        'filleul_id' => $influencer->id,
        'invitation_code_id' => $invitationCode->id,
        'commission_rate' => 10.00,
        'status' => 'active',
    ]);

    // Incrémenter les utilisations
    $invitationCode->increment('current_uses');
}
```

## ✅ Vérifications Système

### Codes Actifs

```bash
php artisan tinker --execute="
\$codes = App\Models\InvitationCode::where('is_master_code', true)->get();
foreach(\$codes as \$code) {
    echo \$code->code . ' - ' . \$code->parrain->pseudonyme . ' (' . \$code->current_uses . '/' . (\$code->max_uses ?? '∞') . ')' . PHP_EOL;
}
"
```

### Parrainages Actifs

```bash
php artisan tinker --execute="
\$parrainages = App\Models\Parrainage::with(['parrain', 'filleul'])->get();
foreach(\$parrainages as \$p) {
    echo \$p->parrain->pseudonyme . ' → ' . \$p->filleul->pseudonyme . ' (' . \$p->commission_rate . '%)' . PHP_EOL;
}
"
```

## 🎯 Prochaines Étapes

1. ✅ Système de codes POPP unique fonctionnel
2. ✅ Auto-génération à la création parrain
3. ✅ Email de bienvenue automatique
4. ⏳ Interface admin Filament pour créer des parrains
5. ⏳ Dashboard parrain avec design pattern
6. ⏳ Statistiques et rapports pour parrains

---

**Documentation générée le** : 2025-11-20
**Version** : 1.0
**Auteur** : POPSPACE Team
