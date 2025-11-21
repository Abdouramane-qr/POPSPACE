# POPSPACE Laravel Migration Guide

This document details the migration from **Vite + React + Supabase** to **Laravel + PostgreSQL + React**.

## Architecture Overview

**Old Stack:**
- Frontend: React + Vite (standalone)
- Backend: Supabase (PostgreSQL + Auth + Storage)
- Deployment: Separate frontend/backend

**New Stack:**
- Frontend: React + Vite (served by Laravel)
- Backend: Laravel 12 + PostgreSQL
- Auth: Laravel Sanctum (session-based SPA authentication)
- Deployment: Monolithic (Laravel serves React SPA)

---

## ✅ COMPLETED TASKS

### 1. Laravel Backend Setup ✅
- Created fresh Laravel 12 project at `/home/suprox/Projet/Laravel/popspace-backend`
- Installed Laravel Sanctum for SPA authentication
- Configured PostgreSQL database connection
- Set up CORS and Sanctum stateful domains

**Configuration Files:**
- `.env` - Database and Sanctum config
- `bootstrap/app.php` - API routes and Sanctum middleware
- `config/sanctum.php` - Sanctum stateful domains

### 2. Database Migrations ✅
Created 4 main migrations with PostgreSQL enum types:

**Enums Created:**
- `user_status`: pending, active, suspended, rejected
- `pays_afrique`: BF, CI, ML, SN, NE, TG, BJ
- `profession_type`: eleve, entrepreneur, fonctionnaire
- `social_platform`: snapchat, whatsapp, instagram, facebook
- `invitation_status`: unused, used, expired, revoked

**Tables Created:**
1. **users** - Core user authentication
   - UUID primary key
   - email, pseudonyme (unique)
   - status, email_verified, profile_completed
   - invitation_code, last_login_at

2. **user_profiles** - Extended user information
   - nom, prenoms, annee_naissance
   - pays, ville, quartier, adresse_complete
   - profession, domaine_specifique
   - numero_paiement_mobile
   - total_followers, engagement_score, influence_verified
   - avatar_url, newsletter_consent

3. **invitation_codes** - Invitation system
   - code (unique), status
   - generated_by, used_by
   - expires_at, max_uses, current_uses

4. **social_accounts** - Social media accounts
   - platform, platform_username
   - followers_count, story_views_count
   - screenshot_url
   - is_verified, verified_at, is_active
   - Unique constraint on (user_id, platform)

**Additional Tables:**
- `personal_access_tokens` (Sanctum)
- `password_reset_tokens`
- `sessions`
- `cache`, `jobs` (Laravel framework)

### 3. Eloquent Models ✅
Created 4 models with UUID support and relationships:

- **User** (`app/Models/User.php`)
  - Relationships: profile(), socialAccounts(), usedInvitation()
  - Uses: HasUuids, HasApiTokens, Notifiable

- **UserProfile** (`app/Models/UserProfile.php`)
  - Relationship: user()
  - Casts: annee_naissance, newsletter_consent, total_followers, etc.

- **SocialAccount** (`app/Models/SocialAccount.php`)
  - Relationship: user()
  - Unique constraint per user+platform

- **InvitationCode** (`app/Models/InvitationCode.php`)
  - Relationship: usedByUser()
  - Method: isValid() - checks status, expiration, usage limit

### 4. API Controllers ✅
Created 3 main controllers in `app/Http/Controllers/Api/`:

**AuthController:**
- `POST /api/auth/register` - User registration with invitation validation
- `POST /api/auth/login` - Login with Sanctum token
- `POST /api/auth/logout` - Logout (delete current token)
- `GET /api/auth/me` - Get current user with profile & social accounts
- `POST /api/auth/verify-invitation-code` - Validate invitation code
- `POST /api/auth/reset-password` - Request password reset
- `POST /api/auth/update-password` - Update user password

**ProfileController:**
- `GET /api/profile` - Get user profile
- `PUT /api/profile` - Update user profile
- `POST /api/profile/avatar` - Upload avatar (to be implemented)

**SocialAccountController:**
- `GET /api/social-accounts` - List user's social accounts
- `POST /api/social-accounts` - Add new social account
- `PUT /api/social-accounts/{id}` - Update social account
- `DELETE /api/social-accounts/{id}` - Delete social account

### 5. API Routes ✅
Configured in `routes/api.php`:

**Public Routes:**
- Registration, Login, Password Reset, Invitation Verification

**Protected Routes (auth:sanctum middleware):**
- Profile management
- Social account CRUD
- User management

---

## ⏳ REMAINING TASKS

### 6. Run Database Migrations
```bash
cd /home/suprox/Projet/Laravel/popspace-backend

# Make sure PostgreSQL is running and database 'popspace' exists
createdb popspace  # if not exists

# Run migrations
php artisan migrate
```

**Note:** You may need to update `.env` with your PostgreSQL password if required.

### 7. Move React Code into Laravel

**Option A: Keep React separate, configure CORS**
- Keep React app in current location
- Update API base URL to `http://localhost:8000/api`
- Run Laravel: `php artisan serve`
- Run React: `npm run dev` (in popspace directory)

**Option B: Integrate React into Laravel (Recommended)**
```bash
# 1. Copy React source into Laravel
cp -r /home/suprox/Projet/Laravel/popspace/src /home/suprox/Projet/Laravel/popspace-backend/resources/react

# 2. Copy configuration files
cp /home/suprox/Projet/Laravel/popspace/vite.config.ts /home/suprox/Projet/Laravel/popspace-backend/
cp /home/suprox/Projet/Laravel/popspace/package.json /home/suprox/Projet/Laravel/popspace-backend/
cp /home/suprox/Projet/Laravel/popspace/tailwind.config.ts /home/suprox/Projet/Laravel/popspace-backend/
cp /home/suprox/Projet/Laravel/popspace/tsconfig.json /home/suprox/Projet/Laravel/popspace-backend/
cp /home/suprox/Projet/Laravel/popspace/components.json /home/suprox/Projet/Laravel/popspace-backend/

# 3. Update vite.config.ts to work with Laravel
# Change input to point to resources/react/main.tsx
# Configure build output to public/build

# 4. Create Laravel view to serve React
# resources/views/app.blade.php
```

### 8. Update React Services to Use Laravel API

Update these files in `src/services/`:

**auth.service.ts:**
```typescript
// Replace all supabase calls with axios/fetch to Laravel API
// Example:
const API_BASE = 'http://localhost:8000/api';

export class AuthService {
  static async signUp(data: RegistrationData) {
    const response = await fetch(`${API_BASE}/auth/register`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data),
      credentials: 'include', // Important for Sanctum cookies
    });
    return response.json();
  }

  static async signIn(email: string, password: string) {
    // First, get CSRF cookie
    await fetch('http://localhost:8000/sanctum/csrf-cookie', {
      credentials: 'include'
    });

    const response = await fetch(`${API_BASE}/auth/login`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password }),
      credentials: 'include',
    });
    return response.json();
  }

  // ... update other methods similarly
}
```

**profile.service.ts:**
```typescript
static async getProfile() {
  const response = await fetch(`${API_BASE}/profile`, {
    credentials: 'include',
  });
  return response.json();
}

static async updateProfile(data: ProfileData) {
  const response = await fetch(`${API_BASE}/profile`, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data),
    credentials: 'include',
  });
  return response.json();
}
```

**social-account.service.ts:**
```typescript
static async getSocialAccounts() {
  const response = await fetch(`${API_BASE}/social-accounts`, {
    credentials: 'include',
  });
  return response.json();
}

static async addSocialAccount(data: SocialAccountData) {
  const response = await fetch(`${API_BASE}/social-accounts`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data),
    credentials: 'include',
  });
  return response.json();
}
```

### 9. Remove Supabase Dependencies

```bash
cd /home/suprox/Projet/Laravel/popspace-backend

# Remove Supabase packages
npm uninstall @supabase/supabase-js

# Remove Supabase integration files
rm -rf resources/react/integrations/supabase
```

### 10. Configure Vite for Laravel

Update `vite.config.ts`:
```typescript
import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react-swc';
import path from 'path';

export default defineConfig({
  plugins: [react()],
  resolve: {
    alias: {
      '@': path.resolve(__dirname, './resources/react'),
    },
  },
  build: {
    manifest: true,
    outDir: 'public/build',
    rollupOptions: {
      input: 'resources/react/main.tsx',
    },
  },
  server: {
    host: '0.0.0.0',
    port: 5173,
    hmr: {
      host: 'localhost',
    },
  },
});
```

### 11. Create Laravel Blade View

Create `resources/views/app.blade.php`:
```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POPSPACE</title>
    @vite(['resources/react/main.tsx'])
</head>
<body>
    <div id="root"></div>
</body>
</html>
```

Update `routes/web.php`:
```php
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
```

### 12. Install Laravel Vite Plugin

```bash
npm install --save-dev laravel-vite-plugin
```

### 13. Test the Application

```bash
# Terminal 1: Run Laravel backend
php artisan serve

# Terminal 2: Run Vite dev server (if in development)
npm run dev

# Or build for production
npm run build
```

### 14. Create Sample Invitation Codes

```bash
php artisan tinker
```

Then in tinker:
```php
use App\Models\InvitationCode;
use Illuminate\Support\Str;

InvitationCode::create([
    'id' => Str::uuid(),
    'code' => 'WELCOME2024',
    'status' => 'unused',
    'expires_at' => now()->addMonths(6),
    'max_uses' => 100,
    'current_uses' => 0,
]);
```

---

## API Endpoint Reference

### Public Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/auth/register` | Register new user |
| POST | `/api/auth/login` | Login user |
| POST | `/api/auth/reset-password` | Request password reset |
| POST | `/api/auth/verify-invitation-code` | Verify invitation code |

### Protected Endpoints (Require Authentication)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/auth/me` | Get current user |
| POST | `/api/auth/logout` | Logout user |
| POST | `/api/auth/update-password` | Update password |
| GET | `/api/profile` | Get user profile |
| PUT | `/api/profile` | Update user profile |
| POST | `/api/profile/avatar` | Upload avatar |
| GET | `/api/social-accounts` | List social accounts |
| POST | `/api/social-accounts` | Add social account |
| PUT | `/api/social-accounts/{id}` | Update social account |
| DELETE | `/api/social-accounts/{id}` | Delete social account |

---

## Environment Variables

Update `.env` in Laravel backend:

```env
APP_NAME=POPSPACE
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=popspace
DB_USERNAME=postgres
DB_PASSWORD=your_password_here

SANCTUM_STATEFUL_DOMAINS=localhost:8000,127.0.0.1:8000
SESSION_DOMAIN=localhost
FRONTEND_URL=http://localhost:8000
```

---

## Key Differences from Supabase

| Feature | Supabase | Laravel |
|---------|----------|---------|
| **Auth** | Built-in auth.users | Laravel User model |
| **API Calls** | `supabase.from('table')` | `fetch('/api/endpoint')` |
| **Auth Token** | JWT in localStorage | Sanctum cookie + CSRF |
| **RLS Policies** | Database-level | Laravel middleware/policies |
| **Storage** | Supabase Storage buckets | Laravel filesystem |
| **Real-time** | Supabase Realtime | Laravel Broadcasting (optional) |

---

## Troubleshooting

### CORS Issues
If you get CORS errors:
1. Ensure Sanctum middleware is configured in `bootstrap/app.php`
2. Check `SANCTUM_STATEFUL_DOMAINS` in `.env`
3. Make sure requests include `credentials: 'include'`

### 419 CSRF Token Mismatch
1. Call `/sanctum/csrf-cookie` before first POST request
2. Ensure cookies are being sent with requests
3. Check `SESSION_DOMAIN` matches your domain

### Database Connection Error
1. Verify PostgreSQL is running: `pg_isready`
2. Check database exists: `psql -l`
3. Verify credentials in `.env`

### Migration Errors
1. Drop all tables: `php artisan migrate:fresh`
2. Check enum types exist: Run user migration first
3. Verify foreign key constraints

---

## Next Steps After Migration

1. **Implement File Upload** for avatars and social proof screenshots
2. **Add Admin Middleware** for invitation code management
3. **Email Verification** - Set up mail driver
4. **Password Reset** - Implement email sending
5. **Campaign System** - Add campaigns and participations tables
6. **Earnings System** - Track influencer revenue
7. **Admin Dashboard** - User validation, analytics

---

## Files Modified/Created

### New Laravel Files:
- `database/migrations/*.php` (4 main migrations)
- `app/Models/User.php`
- `app/Models/UserProfile.php`
- `app/Models/SocialAccount.php`
- `app/Models/InvitationCode.php`
- `app/Http/Controllers/Api/AuthController.php`
- `app/Http/Controllers/Api/ProfileController.php`
- `app/Http/Controllers/Api/SocialAccountController.php`
- `routes/api.php`
- `.env`
- `bootstrap/app.php`

### Files to Update in React:
- `src/services/auth.service.ts`
- `src/services/profile.service.ts`
- `src/services/social-account.service.ts`
- `src/services/invitation.service.ts`
- `src/integrations/supabase/client.ts` (remove)
- `src/hooks/useAuth.ts`

---

## Success Criteria

Migration is complete when:
- ✅ Laravel API endpoints respond correctly
- ✅ React app can register new users
- ✅ React app can login/logout
- ✅ User profiles can be viewed and updated
- ✅ Social accounts can be managed
- ✅ Invitation codes work properly
- ✅ No Supabase dependencies remain
- ✅ All pages render without errors

---

## Support

For issues during migration:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Check browser console for React errors
3. Verify API responses in Network tab
4. Test API endpoints with Postman/Insomnia
