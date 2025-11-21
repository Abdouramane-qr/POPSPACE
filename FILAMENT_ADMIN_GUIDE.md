# 📊 GUIDE ADMIN FILAMENT - POPSPACE

## Accès à l'interface admin

**URL**: http://0.0.0.0:8000/admin

**Compte admin par défaut**:
- Email: admin@popspace.bf
- Password: password123

---

## 🎯 Nouveau Système de Gestion des Parrainages

L'interface admin Filament dispose maintenant de **3 nouveaux modules** dans le groupe de navigation **"Parrainage"**:

### 1. POP PARRAINS

**Navigation**: `Parrainage > POP PARRAINS`

#### Fonctionnalités

##### Créer un nouveau POP PARRAIN

1. Cliquer sur **"Nouveau POP PARRAIN"**
2. Remplir le formulaire:
   - **Email**: Adresse email unique
   - **Téléphone**: Numéro de téléphone unique (+226 XX XX XX XX)
   - **Pseudonyme**: Identifiant unique (3-30 caractères)
   - **Mot de passe temporaire**: Généré automatiquement (modifiable)
   - **Statut**: Actif/Inactif/Suspendu
   - **Email vérifié**: Coché par défaut
   - **Profil complété**: Coché par défaut
   - *(Optionnel)* Prénom et Nom

3. Cliquer sur **"Créer"**

##### Ce qui se passe automatiquement:
- ✅ Le POP PARRAIN est créé dans la base
- ✅ Le rôle `parrain` est assigné
- ✅ Un **code POPP unique** est généré (format: `POPP2025-XXXXXX`)
- ✅ Le code est **réutilisable à l'infini** (max_uses = NULL)
- ✅ Le code **n'expire jamais** (expires_at = NULL)
- ✅ Un **email de bienvenue** est envoyé avec:
  - Le code POPP
  - Les identifiants de connexion
  - Le lien vers le dashboard parrain

##### Liste des POP PARRAINS

**Colonnes affichées**:
- **Pseudonyme**: Identifiant du parrain (cliquable, copie possible)
- **Email**: Adresse email (copie possible)
- **Téléphone**: Numéro de téléphone (copie possible)
- **Code POPP**: Code unique du parrain (badge bleu, copie possible)
- **Filleuls**: Nombre de filleuls (badge vert si > 0)
- **Utilisations**: Nombre d'utilisations du code (format: X/∞)
- **Statut**: Actif/Inactif/Suspendu (badge coloré)
- **Email vérifié**: Icône check/cross

**Filtres disponibles**:
- Statut du parrain

**Actions disponibles**:
- **Voir**: Affiche les détails
- **Modifier**: Éditer les informations
- **Supprimer**: (avec confirmation)

---

### 2. Codes POPP

**Navigation**: `Parrainage > Codes POPP`

#### Fonctionnalités

##### Vue d'ensemble des codes

**Colonnes affichées**:
- **Code POPP**: Le code d'invitation (icône ticket, copie possible)
- **Code Master**: Étoile jaune si c'est le code unique du parrain
- **Parrain**: Pseudonyme du parrain propriétaire (lien vers fiche parrain)
- **Utilisation**: Nombre d'utilisations (format: X/∞ ou X/Y)
- **Statut**: unused/used/revoked/expired (badge coloré)
- **Expiration**: Date d'expiration ou "Jamais"
- **Créé le**: Date de création

**Filtres disponibles**:
- **Type de code**: Code Master / Code Secondaire
- **Statut**: Non utilisé / Utilisé / Révoqué / Expiré
- **Parrain**: Filtrer par parrain spécifique

**Actions disponibles**:
- **Voir**: Affiche les détails du code

**Note importante**:
- ❌ Pas de bouton "Nouveau" - Les codes sont auto-générés
- ⚠️ Les codes master sont créés automatiquement lors de la création d'un parrain

---

### 3. Parrainages

**Navigation**: `Parrainage > Parrainages`

#### Fonctionnalités

##### Vue des relations Parrain → Filleul

**Colonnes affichées**:
- **Parrain**: Pseudonyme du parrain (icône groupe, lien vers fiche)
- **Filleul**: Pseudonyme et email du filleul (icône user)
- **Code utilisé**: Code POPP utilisé pour le parrainage (badge bleu, copie possible)
- **Taux de commission**: Pourcentage de commission (badge vert)
- **Statut**: active/inactive/suspended (badge coloré)
- **Parrainé le**: Date du parrainage
- **Commissions totales**: Montant total des commissions en FCFA

**Filtres disponibles**:
- **Statut**: Actif / Inactif / Suspendu
- **Parrain**: Filtrer par parrain spécifique

**Actions disponibles**:
- **Voir**: Affiche les détails du parrainage

**Note importante**:
- ❌ Pas de bouton "Nouveau" - Les parrainages sont créés automatiquement lors de l'inscription des influenceurs

---

## 🔄 Workflow Complet

### Étape 1: Admin crée un POP PARRAIN

```
Admin → Parrainage > POP PARRAINS → Nouveau
  ↓
Formulaire rempli
  ↓
Event ParrainCreated déclenché
  ↓
Listener GenerateMasterCodeForParrain:
  - Génère code POPP2025-XXXXXX
  - Code infini et permanent
  - Envoie email de bienvenue
```

### Étape 2: Parrain partage son code

```
Parrain reçoit email → Code: POPP2025-XXXXXX
  ↓
Partage ce code à ses futurs filleuls
```

### Étape 3: Influenceur s'inscrit avec le code

```
Influenceur → Formulaire d'inscription
  ↓
Entre le code POPP2025-XXXXXX
  ↓
Code validé (isValid() returns true)
  ↓
Parrainage créé automatiquement
  ↓
Visible dans: Parrainage > Parrainages
```

### Étape 4: Influenceur gagne de l'argent

```
Influenceur complète collaboration
  ↓
Admin valide paiement de 10,000 FCFA
  ↓
Event PaymentCompleted déclenché
  ↓
Commission créée: 1,000 FCFA (10%) pour le parrain
  ↓
Admin approuve commission
  ↓
Parrain reçoit 1,000 FCFA dans son balance
```

---

## 📊 Statistiques Actuelles

```bash
# Vérifier via Tinker
php artisan tinker --execute="
echo 'POP PARRAINS: ' . App\Models\User::whereHas('roles', fn(\$q) => \$q->where('role', 'parrain'))->count() . PHP_EOL;
echo 'Codes POPP: ' . App\Models\InvitationCode::count() . PHP_EOL;
echo 'Codes Master: ' . App\Models\InvitationCode::where('is_master_code', true)->count() . PHP_EOL;
echo 'Parrainages actifs: ' . App\Models\Parrainage::where('status', 'active')->count() . PHP_EOL;
"
```

**État actuel du système**:
- 4 POP PARRAINS
- 16 Codes POPP (dont 2 codes master)
- 1 Parrainage actif (Amadou_Parrain → Aïcha_Style)

---

## 🎨 Design & Branding

### Personnalisation POPSPACE

L'interface admin a été personnalisée avec:

**Couleurs**:
- Primaire: #217EFD (bleu POPSPACE)
- Dégradé: #217EFD → #1a66d9

**Éléments personnalisés**:
- Header avec dégradé POPSPACE
- Logo dans la sidebar (taille optimisée: 2.5rem)
- Boutons et liens avec couleur primaire
- Badges et statuts colorés

**Navigation groupée**:
- Groupe "Parrainage" avec 3 modules
- Icônes personnalisées pour chaque section
- Ordre d'affichage: Parrains (1) → Codes (2) → Parrainages (3)

---

## 🔧 Fichiers Techniques Créés

### Resources Filament

1. **ParrainResource** (`app/Filament/Resources/Parrains/`)
   - ParrainResource.php - Resource principal
   - ParrainForm.php - Formulaire de création/édition
   - ParrainsTable.php - Table de listing
   - CreateParrain.php - Page de création (avec event)
   - EditParrain.php - Page d'édition
   - ListParrains.php - Page de listing

2. **InvitationCodeResource** (`app/Filament/Resources/InvitationCodes/`)
   - InvitationCodeResource.php - Resource principal (view-only)
   - InvitationCodesTable.php - Table de listing
   - ListInvitationCodes.php - Page de listing

3. **ParrainageResource** (`app/Filament/Resources/Parrainages/`)
   - ParrainageResource.php - Resource principal (view-only)
   - ParrainagesTable.php - Table de listing
   - ListParrainages.php - Page de listing

### Personnalisation CSS

- `resources/css/filament/admin-theme.css` - Styles POPSPACE
- `app/Providers/Filament/AdminPanelProvider.php` - Injection CSS

---

## ✅ Tests Effectués

### Test 1: Création parrain via Tinker
```php
$parrain = User::create([...]);
UserRole::create(['user_id' => $parrain->id, 'role' => 'parrain']);
event(new ParrainCreated($parrain, $tempPassword));
```

**Résultat**: ✅ Code POPP2025-4SOE8C généré automatiquement

### Test 2: Vérification système
```bash
php artisan tinker --execute="..."
```

**Résultats**:
- ✅ 4 POP PARRAINS dans la base
- ✅ 2 codes master créés pour les nouveaux parrains
- ✅ Codes avec max_uses = NULL (infini)
- ✅ Codes avec expires_at = NULL (permanent)
- ✅ 1 parrainage existant visible

---

## 📝 Prochaines Étapes Recommandées

1. **Accéder à l'admin Filament**
   - Se connecter sur http://0.0.0.0:8000/admin
   - Vérifier l'affichage des 3 modules Parrainage
   - Tester la création d'un parrain via l'interface

2. **Générer codes master pour anciens parrains**
   ```php
   // Créer codes master pour Amadou et Fatou
   php artisan tinker
   $parrains = User::whereHas('roles', fn($q) => $q->where('role', 'parrain'))
       ->whereDoesntHave('codesParrain', fn($q) => $q->where('is_master_code', true))
       ->get();

   foreach($parrains as $p) {
       event(new ParrainCreated($p));
   }
   ```

3. **Dashboard Parrain Frontend**
   - Implémenter les vues React pour le dashboard parrain
   - Basé sur les patterns de POPSPACE/DASHBOARD.md
   - Afficher: filleuls, commissions, statistiques

4. **Notifications**
   - Email quand un nouveau filleul s'inscrit
   - Notification quand une commission est créée
   - Notification quand une commission est payée

---

**Documentation générée le**: 2025-11-20
**Version**: 1.0
**Auteur**: POPSPACE Team
**Serveur**: http://0.0.0.0:8000
**Admin Panel**: http://0.0.0.0:8000/admin
