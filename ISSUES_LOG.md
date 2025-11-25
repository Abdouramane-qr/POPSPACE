# Issues Log

- **Date**: 2025-11-25  
  **Contexte**: Connexion web par téléphone pour `+22664970992`.  
  **Symptôme**: Message « Utilisez votre téléphone (ou email si vous êtes admin) » puis « Identifiants invalides ou type de connexion incorrect. ».  
  **Diagnostic**:
  - Backend recevait bien l’indicatif + numéro local (fallback ajouté pour reconstruire `telephone`).
  - Le mot de passe en base ne correspondait pas à celui fourni.  
  **Résolution**:
  - Remise à jour du mot de passe de l’utilisateur `+22664970992` en `gIQvivw5!52799` (hashé).
  - Login OK via front web après correction.

- **Date**: 2025-11-25  
  **Contexte**: Dashboard influenceur – création de campagne (/api/my-opportunities).  
  **Symptôme**: Message front « Erreur lors de la création. » après soumission du formulaire.  
  **Diagnostic**: Les appels `fetch` n’envoyaient pas les cookies de session → 401 `Unauthenticated` sur la route protégée `auth:sanctum`.  
  **Résolution**:
  - Ajout de `credentials: 'include'` aux fetch GET/POST `/api/my-opportunities` dans `resources/js/pages/dashboard-simple.tsx` pour transmettre la session.
  - Test API ajouté `tests/Feature/MyOpportunitiesCreationTest.php` (création via /api/my-opportunities) pour sécuriser le flux.

- **Date**: 2025-11-25  
  **Contexte**: Dashboard influenceur – 401 persistants sur `/api/my-opportunities` (HTML `<!DOCTYPE...`).  
  **Symptôme**: 401 Unauthorized malgré `credentials: 'include'` + header CSRF.  
  **Diagnostic**: Middleware Sanctum stateful non activé sur le groupe API → la session web n’était pas reconnue pour les routes `auth:sanctum`.  
  **Résolution**:
  - Activation de `statefulApi()` dans `bootstrap/app.php` pour inclure `EnsureFrontendRequestsAreStateful` sur les routes API et accepter l’auth cookie (SPA).

- **Date**: 2025-11-25  
  **Contexte**: Dashboard influenceur – édition/suppression de campagne (403) et visibilité des stats.  
  **Symptôme**: Message “Erreur lors de la mise à jour.” + 403 sur `/api/my-opportunities/{id}` quand le statut n’était plus brouillon ; absence de stats campagnes.  
  **Diagnostic**: L’API bloque logiquement l’édition/suppression hors brouillon ; le front n’affichait pas d’explication ni de stats campagne.  
  **Résolution**:
  - Front: boutons Modifier/Supprimer désactivés hors brouillon avec info-bulle et message explicite (“campagne envoyée/active… contactez un admin”) ; gestion dédiée des 403.  
  - Dashboard stats: ajout des compteurs campagnes (total, brouillons, en validation, actives, approuvées).  
  - Rappel règle: édition/suppression autorisées uniquement en statut `draft`; sinon passer par l’admin/support.

- **Date**: 2025-11-26  
  **Contexte**: Sécurité API/Auth & UX influenceur (branding).  
  **Symptômes**: Surface brute force non limitée sur les endpoints d’auth publiques ; modale campagne peu brandée.  
  **Diagnostic**: Routes register/login/reset/verify-invitation sans throttling ; headers de sécurité manquants ; UI modale non alignée branding.  
  **Résolution**:
  - Throttle API: `/auth/register` 5/min, `/auth/login` 10/min, `/auth/reset-password` 5/min, `/auth/verify-invitation-code` 20/min (routes/api.php).  
  - Middleware global `SecurityHeaders`: X-Frame-Options, X-Content-Type-Options, Referrer-Policy strict-origin-when-cross-origin, Permissions-Policy (camera/micro/geo off), HSTS en prod (bootstrap/app.php).  
  - Branding modale détails campagne : gradient POPSPACE, cartes bordées, boutons arrondis colorés, cohérence palette.
