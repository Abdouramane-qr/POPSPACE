# PopSpace Setup Guide

## ✅ Steps Already Completed

- [x] Dependencies installed (`composer update`)
- [x] Application key generated
- [x] Middleware registered (IsAdmin, IsParrain)
- [x] Events registered (Parrainage commission system)
- [x] API routes configured
- [x] Sanctum installed and configured

## 📋 Next Steps

### 1. Configure Database

Edit `.env` file and set PostgreSQL credentials:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=popspace
DB_USERNAME=your_postgres_user
DB_PASSWORD=your_postgres_password
```

### 2. Create Database

```bash
# Using PostgreSQL CLI
createdb popspace

# Or using psql
psql -U postgres
CREATE DATABASE popspace;
\q
```

### 3. Run Migrations

```bash
php artisan migrate
```

This will create all tables including:
- users, user_profiles, user_roles
- invitation_codes, parrainages, commissions
- opportunities, applications, collaborations
- payments, payment_requests, user_balances
- notifications

### 4. Seed Test Data (Optional)

```bash
php artisan db:seed
```

This will create:
- Admin user
- Test parrains
- Test influencers
- Sample opportunities
- Test collaborations and payments

### 5. Create Your Admin User

```bash
php artisan tinker
```

```php
use App\Models\User;
use App\Models\UserRole;
use App\Models\UserProfile;

$user = User::create([
    'email' => 'admin@popspace.com',
    'pseudonyme' => 'admin',
    'password' => bcrypt('password'),
    'status' => 'active',
    'email_verified' => true,
    'profile_completed' => true,
]);

UserProfile::create([
    'user_id' => $user->id,
    'nom' => 'Admin',
    'prenoms' => 'System',
    'pays' => 'BF',
]);

UserRole::create([
    'user_id' => $user->id,
    'role' => 'admin'
]);

echo "Admin created: admin@popspace.com / password\n";
```

### 6. Start Development

**Option A: Full Stack (Recommended)**
```bash
composer dev
```

This runs:
- Laravel server (http://localhost:8000)
- Queue worker (for jobs)
- Pail logs viewer
- Vite dev server (for Inertia.js)

**Option B: API Only (for mobile/SPA)**
```bash
# Terminal 1: Backend
php artisan serve

# Terminal 2: Queue Worker
php artisan queue:work

# Terminal 3: React SPA (optional)
# Configure vite.config.spa.ts first
npm run dev -- --config vite.config.spa.ts
```

### 7. Access Points

- **Web App (Inertia)**: http://localhost:8000
- **Filament Admin**: http://localhost:8000/admin
- **API Endpoints**: http://localhost:8000/api/*

### 8. Test API Endpoints

```bash
# Register user (requires invitation code)
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "Password123",
    "pseudonyme": "testuser",
    "invitation_code": "POPP2025-ABC123",
    "nom": "Doe",
    "prenoms": "John"
  }'

# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@popspace.com",
    "password": "password"
  }'
```

## 🔧 Configuration Tips

### Queue Configuration

For production, use Redis or database queue driver:

```env
QUEUE_CONNECTION=database
# or
QUEUE_CONNECTION=redis
```

### Mail Configuration

```env
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@popspace.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Session & Cache

```env
SESSION_DRIVER=database
CACHE_STORE=database
```

## 🎯 Frontend Options

### Inertia.js (Default)

Located in `resources/js/`

```bash
npm run dev        # Development
npm run build      # Production build
```

### React SPA (API-based)

Located in `resources/js-spa/`

1. Configure `vite.config.spa.ts`:
```ts
export default defineConfig({
  root: 'resources/js-spa',
  // ... other config
})
```

2. Run:
```bash
npm run dev -- --config vite.config.spa.ts
```

## 🚀 Filament Admin Panel

Create Filament admin user:

```bash
php artisan make:filament-user
```

Access at: http://localhost:8000/admin

## 📝 Important Notes

1. **PostgreSQL Required**: This project uses PostgreSQL-specific features (enums, JSONB)
2. **Queue Worker Must Run**: Required for commission processing
3. **Invitation Codes**: Users need valid invitation codes to register
4. **One Parrain Rule**: Each influencer can only have ONE parrain
5. **Mobile Money API**: Currently mocked, needs real integration

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter ParrainageTest

# With coverage
php artisan test --coverage
```

## 📚 API Documentation

All API endpoints are documented in:
- `ARCHITECTURE_SUMMARY.md` - Full architecture
- `QUICK_REFERENCE.md` - Quick lookup
- `CLAUDE.md` - Development guide

### Key Endpoints

**Public:**
- POST `/api/auth/register` - Register with invitation code
- POST `/api/auth/login` - Login

**User (auth:sanctum):**
- GET `/api/profile` - Get profile
- GET `/api/opportunities` - List opportunities
- POST `/api/opportunities/{id}/apply` - Apply to opportunity
- GET `/api/balance` - Get balance
- POST `/api/withdrawal-requests` - Request withdrawal

**Parrain (parrain middleware):**
- GET `/api/parrain/dashboard` - Dashboard stats
- GET `/api/parrain/filleuls` - List filleuls
- POST `/api/parrain/codes` - Generate invitation code
- GET `/api/parrain/commissions` - List commissions

**Admin (is.admin middleware):**
- GET `/api/admin/stats` - Global stats
- POST `/api/admin/opportunities` - Create opportunity
- PUT `/api/admin/payments/{id}/approve-earnings` - Approve payment
- POST `/api/admin/commissions/pay` - Pay commissions

## 🐛 Troubleshooting

### Migrations Fail

```bash
# Clear config cache
php artisan config:clear

# Check database connection
php artisan tinker
>>> DB::connection()->getPdo();

# Fresh migration (DROPS ALL DATA!)
php artisan migrate:fresh --seed
```

### Queue Not Processing

```bash
# Check queue configuration
php artisan queue:monitor

# Restart queue worker
php artisan queue:restart

# Process failed jobs
php artisan queue:retry all
```

### Events Not Firing

```bash
# Clear all caches
php artisan optimize:clear

# Check event registration
php artisan event:list
```

## 📞 Support

- Documentation: See .md files in root directory
- Issues: Create GitHub issue
- Questions: Check CLAUDE.md for AI-friendly docs
