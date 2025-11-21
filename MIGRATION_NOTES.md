# PopSpace Backend Migration to POPSPACE

## Migration Completed ✅

All backend and frontend files have been successfully migrated from `popspace-backend` to the `POPSPACE` Laravel starter kit.

## What Was Migrated

### Backend (PHP/Laravel)
- ✅ **Models** (15 files): User, Parrainage, Commission, Opportunity, Application, Collaboration, Payment, etc.
- ✅ **Controllers** (16 files): API controllers + Admin controllers
- ✅ **Services** (3 files): PaymentService, ParrainageService, OpportunityEligibilityService
- ✅ **Events** (4 files): FilleulRegistered, PaymentCompleted, CommissionCreated, CommissionPaid
- ✅ **Listeners** (4 files): Event handlers for parrainage system
- ✅ **Jobs** (1 file): ProcessCommissionJob
- ✅ **Middleware** (2 files): IsAdmin, IsParrain
- ✅ **Migrations** (15 files): All database migrations
- ✅ **Seeders** (8 files): Test data seeders
- ✅ **Routes**: API routes with Sanctum authentication
- ✅ **Config files**: Database, auth, sanctum, etc.

### Frontend
- ✅ **React SPA** copied to `resources/js-spa/`
  - Complete standalone React app with React Router
  - shadcn/ui components
  - TanStack Query for API data fetching
  - Configuration files: `vite.config.spa.ts`, `tailwind.config.spa.ts`

### Documentation
- ✅ All markdown documentation files
- ✅ Updated CLAUDE.md with dual architecture info

## Merged Dependencies

### composer.json
Added to existing POPSPACE dependencies:
```json
"laravel/sanctum": "^4.2"
```

The `composer.json` now includes both:
- **Inertia.js** + **Filament** (from POPSPACE starter kit)
- **Sanctum** (from popspace-backend for API auth)

### package.json
Kept POPSPACE's package.json with Inertia.js and React 19.
The SPA frontend has its own configuration files for independent development.

## Dual Frontend Architecture

This setup now supports **two approaches**:

### 1. Inertia.js (Primary Web Interface)
- Location: `resources/js/`
- Server-driven React with Laravel
- Uses Fortify for authentication
- Routes in `routes/web.php` and `routes/settings.php`

### 2. React SPA (API-based)
- Location: `resources/js-spa/`
- Standalone React app
- Uses Sanctum API authentication
- For mobile apps or separate deployments
- Entry point: `resources/js-spa/index.html`

## Next Steps

### 1. Install Dependencies
```bash
cd POPSPACE
composer install
npm install
```

### 2. Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
- Set PostgreSQL credentials
- Configure mail settings
- Set queue connection

### 3. Run Migrations
```bash
php artisan migrate
php artisan db:seed  # Optional: seed test data
```

### 4. Register Event Listeners
Ensure events are registered in `app/Providers/AppServiceProvider.php`:
```php
Event::listen(FilleulRegistered::class, [NotifyParrainNewFilleul::class, 'handle']);
Event::listen(PaymentCompleted::class, [CreateCommissionForParrain::class, 'handle']);
Event::listen(CommissionCreated::class, [NotifyParrainCommissionEarned::class, 'handle']);
Event::listen(CommissionPaid::class, [UpdateParrainBalance::class, 'handle']);
```

### 5. Register Middleware
Add to `bootstrap/app.php` middleware aliases:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'is.admin' => \App\Http\Middleware\IsAdmin::class,
        'parrain' => \App\Http\Middleware\IsParrain::class,
    ]);
})
```

### 6. Start Development

**Option A: Inertia.js (Default)**
```bash
composer dev
# Runs: server + queue worker + logs + Vite (Inertia)
```

**Option B: React SPA (API mode)**
```bash
# Terminal 1: Backend
php artisan serve
php artisan queue:work

# Terminal 2: SPA Frontend
# Update vite.config.spa.ts root to 'resources/js-spa'
# Then run: vite --config vite.config.spa.ts
```

### 7. Create Admin User
```bash
php artisan tinker
```
```php
$user = User::create([
    'email' => 'admin@popspace.com',
    'pseudonyme' => 'admin',
    'password' => bcrypt('password'),
    'status' => 'active',
    'email_verified' => true
]);

UserRole::create([
    'user_id' => $user->id,
    'role' => 'admin'
]);
```

## API Endpoints

All API routes are in `routes/api.php`:
- **Public**: `/api/auth/register`, `/api/auth/login`
- **User**: `/api/profile`, `/api/opportunities`, `/api/collaborations`, `/api/balance`
- **Parrain**: `/api/parrain/*` (requires `parrain` middleware)
- **Admin**: `/api/admin/*` (requires `is.admin` middleware)

## Testing

```bash
composer test          # Run PHPUnit tests
php artisan tinker     # Test services interactively
```

## Important Notes

1. **PostgreSQL Required**: This project uses PostgreSQL-specific features (enums, JSONB)
2. **Queue Worker**: Must be running for commission processing
3. **Event Listeners**: Critical for parrainage commission system
4. **Invitation Codes**: Registration requires valid invitation code with `parrain_id`
5. **Mobile Money API**: Currently mocked, needs real integration

## Architecture Highlights

- **Three-tier users**: Admin → POP PARRAIN → Influenceur
- **Commission system**: 10% automatic commission on filleul earnings
- **Event-driven**: Commissions auto-created via event listeners
- **JSONB fields**: Flexible requirements/deliverables storage
- **UUIDs**: All primary keys use UUIDs

## Documentation

- **CLAUDE.md**: Comprehensive guide for AI assistants
- **ARCHITECTURE_SUMMARY.md**: Full system architecture
- **QUICK_REFERENCE.md**: Quick lookup guide
- **GUIDE_DEMARRAGE.md**: French getting started guide

## Filament Admin Panel

The POPSPACE starter kit includes Filament. You can access it at:
```
/admin
```

Create Filament admin:
```bash
php artisan make:filament-user
```

## Support Files Location

Original directory structure preserved in:
- Backend code: Migrated to `app/`, `database/`, `routes/`
- SPA frontend: `resources/js-spa/`
- Documentation: Root directory

You can safely work from the `POPSPACE` directory going forward.
