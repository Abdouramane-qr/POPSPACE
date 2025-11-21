# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**PopSpace** is a Laravel 12 + React influencer marketing platform connecting brands with West African influencers. The platform features a three-tier user system (Admin, POP PARRAIN, User), opportunity management, collaboration workflows, and a commission-based referral system.

## Dual Frontend Architecture

This project supports **two frontend approaches**:

1. **Inertia.js (Default)** - Located in `resources/js/`
   - Server-driven React components with Laravel backend
   - Uses `@inertiajs/react` for seamless integration
   - Primary approach for web interface
   - Routes defined in `routes/web.php` and `routes/settings.php`

2. **React SPA (API-based)** - Located in `resources/js-spa/`
   - Standalone React app using REST API
   - Sanctum authentication for API access
   - Used for mobile apps or separate frontend deployments
   - Configuration in `vite.config.spa.ts` and `tailwind.config.spa.ts`

The backend API routes (`routes/api.php`) serve both mobile apps and the SPA frontend.

## Development Commands

### Setup & Installation
```bash
composer setup              # Full setup: install deps, env, key, migrate, build
composer install            # Install PHP dependencies
npm install                 # Install Node dependencies
php artisan migrate         # Run database migrations
php artisan migrate:fresh   # Fresh migration (drops all tables)
```

### Development
```bash
composer dev                # Concurrent: Laravel server + queue worker + Pail logs + Vite dev
php artisan serve           # Start Laravel dev server (port 8000)
npm run dev                 # Start Vite dev server for React
php artisan queue:work      # Start queue worker (for jobs)
php artisan pail            # View logs in real-time
```

### Testing
```bash
composer test               # Run PHPUnit tests
php artisan test            # Alternative test command
php artisan test --filter TestName  # Run specific test
```

### Code Quality
```bash
./vendor/bin/pint           # Laravel Pint code formatter
npm run lint                # ESLint for JavaScript/React
```

### Database
```bash
php artisan db:seed         # Run seeders
php artisan tinker          # Interactive PHP shell with models
```

## Architecture Overview

### Three-Tier User System

```
ADMIN (Super Admin)
  ├─ Validates pending users
  ├─ Manages opportunities
  ├─ Processes payments/withdrawals
  └─ Approves POP PARRAINS
      │
      ├─ POP PARRAIN (Referrer/Manager)
      │   ├─ Generates POPP invitation codes
      │   ├─ Recruits influencers (filleuls)
      │   ├─ Earns 10% commission on filleul earnings
      │   └─ Manages referral network
      │       │
      │       └─ INFLUENCEUR (Standard User)
      │           ├─ Registers with POPP code (mandatory)
      │           ├─ Has exactly ONE parrain
      │           ├─ Applies to campaigns
      │           └─ Submits deliverables
```

### Core Business Flows

#### 1. Registration with Parrainage
```
User receives POPP code → Verifies code (has parrain_id) → Registers
→ Creates User + UserProfile → Parrainage relation created
→ Notification sent to parrain
```

#### 2. Opportunity → Collaboration → Commission
```
Brand posts Opportunity → Influencer applies (eligibility check)
→ Admin accepts → Collaboration created → Influencer submits deliverables
→ Admin validates → Payment (earning) created for influencer
→ EVENT: PaymentCompleted fires → Commission auto-created (10% to parrain)
→ Admin pays commission → Parrain balance updated
```

#### 3. Withdrawal Flow
```
User requests withdrawal (≥5000 FCFA) → PaymentRequest created
→ Amount reserved from available_balance → Admin reviews
→ Approved: Mobile Money API called → Success: completed | Fail: refunded
→ Rejected: Amount refunded to available_balance
```

### Event-Driven Architecture

The parrainage system uses Laravel events/listeners:

- **FilleulRegistered** → NotifyParrainNewFilleul (creates notification)
- **PaymentCompleted** → CreateCommissionForParrain (auto-creates 10% commission)
- **CommissionCreated** → NotifyParrainCommissionEarned (notification)
- **CommissionPaid** → UpdateParrainBalance (adds to available_balance)

Events registered in `app/Providers/AppServiceProvider.php`

### Key Services

#### PaymentService (`app/Services/PaymentService.php`)
Central financial management:
- `addEarnings()` - Creates pending payment from collaboration
- `approveEarnings()` - Moves pending → available balance
- `requestWithdrawal()` - Creates PaymentRequest, reserves amount
- `processWithdrawal()` - Admin approval, calls Mobile Money API (currently mocked)
- `detectPaymentMethod()` - Auto-detects provider from phone (Orange/Moov/Coris/Wave)

#### ParrainageService (`app/Services/ParrainageService.php`)
Referral system management:
- `createParrainage()` - Links filleul to parrain on registration
- `createCommission()` - Creates commission record from payment
- `payCommissions()` - Batch pay commissions (admin action)
- `generateCodeForParrain()` - Creates POPP codes for parrains
- `getParrainDashboard()` - Stats: filleuls, commissions, earnings

#### OpportunityEligibilityService (`app/Services/OpportunityEligibilityService.php`)
Validates if influencer meets opportunity requirements:
- Checks: profile completion, min followers, engagement score, required platforms, available spots

### Database Schema Notes

- **UUIDs**: All primary keys use UUIDs, not auto-increment integers
- **PostgreSQL Enums**: Extensive use of native PostgreSQL enums (user_status, payment_type, etc.)
- **JSONB Fields**: `requirements`, `deliverables`, `deliverables_status`, `metadata` stored as JSONB
- **Currency**: All amounts in FCFA (integer, not decimal)
- **Unique Constraints**:
  - `users.email` and `users.pseudonyme` must be unique
  - `parrainages.filleul_id` is unique (one filleul = one parrain only)
  - `applications` has composite unique (opportunity_id, user_id)

### Authentication & Authorization

- **Laravel Sanctum**: Token-based API auth
- **Middleware**:
  - `auth:sanctum` - Requires authentication
  - `is.admin` - Requires admin role (protects `/api/admin/*`)
  - `parrain` - Requires parrain role (protects `/api/parrain/*`)
- **Role Checking**: `$user->isAdmin()`, `$user->isParrain()`, `$user->hasRole('role')`

### Important Constants

```php
// PaymentService
MIN_WITHDRAWAL_AMOUNT = 5000 FCFA

// ParrainageService
DEFAULT_COMMISSION_RATE = 10.00 (10%)

// InvitationCode
CODE_PREFIX_PARRAIN = 'POPP' (POP Parrain codes)
DEFAULT_EXPIRY = 30 days
```

## File Structure Context

### Models (`app/Models/`)
- **User.php** - Central user model with parrain/filleul relations
- **Parrainage.php** - Parrain-filleul relationship, commission tracking
- **Commission.php** - Commission history (pending/paid/cancelled)
- **Opportunity.php** - Brand campaigns with eligibility requirements (JSONB)
- **Application.php** - Influencer applications to opportunities
- **Collaboration.php** - Active partnerships, deliverables tracking (JSONB)
- **Payment.php** - All transactions (earnings + withdrawals)
- **UserBalance.php** - Tracks available/pending/total balances

### Controllers (`app/Http/Controllers/Api/`)
- **AuthController** - Registration (with invitation code), login, logout
- **ParrainController** - Parrain dashboard, filleul management, code generation
- **PaymentController** - User balance, earnings, withdrawal requests
- **Admin/** - Admin-only controllers (opportunity CRUD, payment approval, commission management)

### Routes (`routes/api.php`)
Three route groups:
1. Public (no auth) - registration, login, code verification
2. Protected (`auth:sanctum`) - profile, opportunities, collaborations, payments
3. Admin (`auth:sanctum` + `is.admin`) - user validation, payments approval, stats

### Frontend

**Inertia.js Frontend** (`resources/js/`)
- React 19 + TypeScript
- Inertia.js for server-driven rendering
- TailwindCSS 4.0 + Radix UI components
- Fortify for authentication

**SPA Frontend** (`resources/js-spa/`)
- React 18 + TypeScript + Vite
- shadcn/ui component library
- TanStack Query for data fetching
- React Router for navigation
- Supabase client (optional)

## Common Development Patterns

### Creating Migrations
```php
// Always use UUIDs for primary keys
$table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));

// PostgreSQL enums (cannot be dropped in rollback)
DB::statement("CREATE TYPE enum_name AS ENUM ('value1', 'value2')");
DB::statement("ALTER TYPE enum_name ADD VALUE IF NOT EXISTS 'value3'");

// Foreign keys with cascade
$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
```

### Working with Events
1. Create event in `app/Events/`
2. Create listener in `app/Listeners/`
3. Register in `app/Providers/AppServiceProvider::boot()`
```php
Event::listen(PaymentCompleted::class, [CreateCommissionForParrain::class, 'handle']);
```

### Testing Single Features
```bash
# Test specific controller method
php artisan test --filter testMethodName

# Use Tinker to test services
php artisan tinker
>>> $service = app(ParrainageService::class);
>>> $service->getParrainDashboard('uuid-here');
```

## Important Notes

- **Mobile Money API**: Currently mocked with 95% success rate in `PaymentService::callMobileMoneyAPI()`. Real integration needed.
- **Invitation Codes**: Registration REQUIRES a valid, unused invitation code linked to a parrain
- **Commission Auto-Creation**: Happens automatically via event listener when Payment type='earning' is completed
- **One Parrain Rule**: A filleul can only have ONE parrain (enforced by unique constraint on `parrainages.filleul_id`)
- **Status Validation**: Users must be `status='active'` (not 'pending') to perform most actions
- **Balance Types**:
  - `pending_balance` - Awaiting admin approval
  - `available_balance` - Can be withdrawn
  - Withdrawals require ≥5000 FCFA

## Key Validation Rules

### User Registration
- Email: unique, valid format
- Password: min 8 chars, mixed case, numbers
- Pseudonyme: 3-30 chars, alphanumeric + `-_`, unique
- Invitation code: required, valid, not expired, has available uses

### Opportunity Eligibility
- User must have completed profile
- Must meet `requirements` in opportunity JSONB:
  - `min_followers` (if specified)
  - `engagement_min` (if specified)
  - `platforms[]` (if specified, must have ALL listed)
- Opportunity must be `status='active'`, not expired, have available spots
- User cannot have existing application

### Withdrawals
- Minimum: 5000 FCFA
- Must have sufficient `available_balance`
- Valid mobile money number (format validated)

## Troubleshooting

### Migrations failing
- Check PostgreSQL is running
- Verify `.env` has correct `DB_CONNECTION=pgsql`
- Run `php artisan migrate:fresh` to rebuild (DROPS ALL DATA)

### Queue not processing
- Start worker: `php artisan queue:work`
- Or use `composer dev` to run all services concurrently

### Events not firing
- Check registered in `AppServiceProvider::boot()`
- Verify event is dispatched: `event(new PaymentCompleted($payment));`

### Parrain commission not created
- Ensure Payment has `type='earning'` (not 'withdrawal')
- Check PaymentCompleted event is firing
- Verify CreateCommissionForParrain listener is registered
- Ensure filleul has active parrainage relationship
