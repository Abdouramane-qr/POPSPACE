# PopSpace Backend - Quick Reference Guide

## Core Entities & Relationships

```
┌─────────────────────────────────────────────────────────────────┐
│                          USERS ECOSYSTEM                          │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  User                    UserProfile              UserRole        │
│  ├─ id (UUID)           ├─ id (UUID)             ├─ id           │
│  ├─ email               ├─ nom, prenoms          ├─ user_id      │
│  ├─ password            ├─ pays, ville           ├─ role         │
│  ├─ status              ├─ followers, engagement │                │
│  ├─ invitation_code     └─ avatar_url            │  Roles:       │
│  └─ timestamps                                   │  - admin      │
│         │                                        │  - user       │
│         └─────────────────────────┬──────────────┤  - moderator  │
│                                   │              │                │
│                            UserBalance          └────────────────┘
│                            ├─ available_balance
│                            ├─ pending_balance
│                            ├─ total_earned
│                            └─ total_withdrawn
│
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│                     SOCIAL & OPPORTUNITIES                       │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  SocialAccount               Opportunity                          │
│  ├─ platform                 ├─ brand_id (FK User)               │
│  ├─ platform_username        ├─ title, description               │
│  ├─ followers_count          ├─ campaign_type (story/post/video) │
│  ├─ is_verified              ├─ budget_min/max (FCFA)           │
│  └─ (FK User)                ├─ spots_total, spots_filled       │
│                              ├─ requirements (JSONB)             │
│                              ├─ status (draft/active/paused)    │
│                              └─ deadline                         │
│                                     │                            │
│                              Application                         │
│                              ├─ user_id (influencer)            │
│                              ├─ status (pending/accepted/...)    │
│                              ├─ pitch, proposed_budget           │
│                              └─ reviewed_by (admin)              │
│                                     │                            │
│                              Collaboration                       │
│                              ├─ application_id (unique FK)      │
│                              ├─ influencer_id                   │
│                              ├─ brand_id                        │
│                              ├─ agreed_budget                   │
│                              ├─ deliverables_status (JSONB)     │
│                              ├─ status (in_progress/completed)  │
│                              ├─ rating_by_brand (1-5)           │
│                              └─ rating_by_influencer (1-5)      │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│                    PAYMENTS & TRANSACTIONS                        │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Payment                          PaymentRequest                  │
│  ├─ user_id                       ├─ user_id                     │
│  ├─ type: earning/withdrawal      ├─ status (pending/paid/...)  │
│  ├─ amount (FCFA)                 ├─ amount_requested            │
│  ├─ method (orange/moov/coris)    ├─ recipient_phone            │
│  ├─ status (pending/processing)   ├─ reviewed_by (admin)         │
│  ├─ transaction_id                └─ payment_id (FK Payment)     │
│  ├─ processed_by (admin)                                         │
│  └─ collaboration_id (if earning)                               │
│                                                                   │
│  Flow: User requests → PaymentRequest (pending) → Admin processes │
│        → Payment created → Mobile Money API → Payment completed  │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│                   INVITATIONS & NOTIFICATIONS                    │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  InvitationCode                   Notification                   │
│  ├─ code (unique string)          ├─ user_id                    │
│  ├─ status (unused/used/expired)  ├─ type (earning_pending/...) │
│  ├─ generated_by (admin)          ├─ title, message             │
│  ├─ used_by (user)                ├─ is_read                    │
│  ├─ expires_at                    └─ metadata (JSONB)           │
│  ├─ max_uses, current_uses                                      │
│  └─ (Required for registration)                                 │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## User Flows

### 1. Registration Flow
```
Invitation Code
      ↓
Verify Code (public endpoint)
      ↓
Register (email, password, pseudonyme, profile data)
      ↓
Create User (status: pending)
Create UserProfile
Update InvitationCode (status: used)
      ↓
Return Auth Token
      ↓
[Admin Validation]
      ↓
User Status: pending → active
```

### 2. Opportunity → Collaboration → Payment Flow
```
Brand creates Opportunity
(campaign_type, budget, requirements, deliverables, spots)
      ↓
Influencer applies
(Application: pitch, proposed_budget, proof)
      ↓
[Admin Review]
      ↓
Accept → Creates Collaboration (status: in_progress)
      ↓
Influencer submits deliverables
(proof_url, status tracking via JSONB)
      ↓
All deliverables submitted?
      ↓ Yes
Complete Collaboration
      ↓
Both parties rate (1-5 stars)
      ↓
Earnings added to UserBalance.pending_balance
      ↓
[Admin Approves Earnings]
      ↓
Move to available_balance
Create Payment (type: earning, status: completed)
```

### 3. Withdrawal Flow
```
Influencer requests withdrawal
(amount >= 5000 FCFA, available balance check)
      ↓
Create PaymentRequest (status: pending)
Reserve amount (deduct from available_balance)
      ↓
[Admin Reviews]
      ↓
├─ Approved:
│  Create Payment (type: withdrawal, status: processing)
│  Call Mobile Money API (detect provider from phone)
│  ├─ Success → status: completed, transaction_id set
│  └─ Fail → status: failed, refund amount
│
└─ Rejected:
   PaymentRequest.status: rejected
   Refund amount to available_balance
```

---

## Key Services

### PaymentService
```php
// Financial transaction management
getUserBalance($userId)
addEarnings($userId, $amount, $collaborationId)
approveEarnings($paymentId, $adminId)
requestWithdrawal($userId, $amount, $phone)
processWithdrawal($requestId, $adminId, $approved)
detectPaymentMethod($phone) // orange_money, moov_money, etc.
callMobileMoneyAPI($payment) // Currently mocked, 95% success
```

### OpportunityEligibilityService
```php
// Check influencer qualification for opportunity
checkEligibility($opportunity, $user)
  ├─ Has profile?
  ├─ Min followers? (from requirements)
  ├─ Min engagement? (from requirements)
  ├─ Required platforms? (from requirements)
  ├─ Available spots?
  ├─ Not expired?
  ├─ Active status?
  └─ Not already applied?
getEligibilityDetails() // Extended info with stats
```

---

## Authentication & Authorization

### Authentication (Laravel Sanctum)
```
Login → Create Token → Bearer {token}
Protected Routes: middleware('auth:sanctum')
Logout → Delete Token
Check Role: $user->hasRole('admin') or $user->isAdmin()
```

### Admin Middleware
```php
// Routes protected by is.admin middleware
if (!$request->user()->isAdmin()) {
    return 403 Forbidden
}
// Protects all /api/admin/* routes
```

---

## Database Enums

### User Statuses
- pending (awaiting admin validation)
- active (approved)
- suspended (temporarily disabled)
- rejected (registration rejected)

### Financial Types
- payment_type: earning, withdrawal
- payment_transaction_status: pending, processing, completed, failed, cancelled
- mobile_money_method: orange_money, moov_money, coris_money, wave

### Opportunity Flow
- campaign_type: story, post, video, event
- opportunity_status: draft, active, paused, completed, cancelled

### Application Flow
- application_status: pending, accepted, rejected, withdrawn

### Collaboration States
- collaboration_status: in_progress, completed, cancelled
- collaboration_payment_status: pending, processing, paid

### Invitation Status
- invitation_status: unused, used, expired, revoked

### Countries (West Africa)
- BF (Burkina Faso), CI (Côte d'Ivoire), ML (Mali), SN (Senegal)
- NE (Niger), TG (Togo), BJ (Benin)

---

## API Endpoints Summary

### Public (No Auth Required)
- POST /auth/register (with invitation code)
- POST /auth/login
- POST /auth/reset-password
- POST /auth/verify-invitation-code

### User Routes (auth:sanctum)
- Auth: logout, me, check-admin, update-password
- Profile: show, update, upload-avatar, stats
- Social: list, create, update, delete, upload-proof
- Opportunities: list, show, apply, my-applications
- Collaborations: list, show, submit-deliverable, complete, rate
- Payments: balance, earnings, withdrawal-requests
- Notifications: list, unread-count, mark-read, delete

### Admin Routes (auth:sanctum + is.admin)
- Users: list pending, validate, reject
- Invitations: list, generate, revoke
- Stats: dashboard statistics
- Opportunities: CRUD, list applications, review applications
- Collaborations: list, show, validate-deliverable
- Payments: pending earnings, approve, pending withdrawals, process

---

## Validation Rules

### Registration
- Email: required, unique, email format
- Password: min 8, mixed case, numbers
- Pseudonyme: 3-30 chars, alphanumeric + - _, unique
- Invitation code: required, valid, not expired, not max uses
- Profile fields: names required, others optional

### Withdrawal
- Amount: >= 5000 FCFA (minimum)
- Balance: available_balance >= requested amount
- Phone: Valid mobile money number

### Opportunity Eligibility
- Profile: must exist and be complete
- Followers: >= min_followers (if required)
- Engagement: >= engagement_min% (if required)
- Platforms: must have all required platforms
- Spots: opportunity must have available spots
- Status: must be active and not expired
- Previous application: user cannot apply twice

---

## File Structure
```
app/
├── Models/
│   ├── User.php
│   ├── UserProfile.php
│   ├── UserRole.php
│   ├── InvitationCode.php
│   ├── SocialAccount.php
│   ├── Opportunity.php
│   ├── Application.php
│   ├── Collaboration.php
│   ├── Payment.php
│   ├── PaymentRequest.php
│   ├── UserBalance.php
│   └── Notification.php
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php
│   │   ├── ProfileController.php
│   │   ├── SocialAccountController.php
│   │   ├── OpportunityController.php
│   │   ├── CollaborationController.php
│   │   ├── PaymentController.php
│   │   ├── NotificationController.php
│   │   ├── InvitationController.php
│   │   └── AdminController.php
│   ├── Controllers/Api/Admin/
│   │   ├── OpportunityController.php
│   │   ├── CollaborationController.php
│   │   └── PaymentController.php
│   └── Middleware/
│       └── IsAdmin.php
├── Services/
│   ├── PaymentService.php
│   └── OpportunityEligibilityService.php
└── Providers/

database/
├── migrations/ (14 migrations)
├── seeders/
│   ├── UserSeeder.php
│   ├── OpportunitySeeder.php
│   ├── ApplicationSeeder.php
│   ├── CollaborationSeeder.php
│   ├── InvitationCodeSeeder.php
│   ├── PaymentSeeder.php
│   └── DatabaseSeeder.php
└── factories/

routes/
└── api.php (all API routes)
```

---

## Key Metrics & Limits

- Minimum withdrawal: 5000 FCFA
- User ID type: UUID (not auto-increment)
- Database: PostgreSQL with Enums
- Authentication: Sanctum tokens
- Pagination: Implicit (needs implementation in controllers)
- Rate limiting: Not implemented (TODO)

---

## Current TODOs

1. Real Mobile Money API Integration
   - Orange Money
   - Moov Money
   - Coris Money
   - Wave

2. Enhancement Opportunities
   - Email notifications
   - Advanced permissions system
   - Influencer verification process
   - File upload/storage service
   - Search and filtering optimization
   - Analytics calculations
   - Rate limiting
   - Webhook support

3. Testing
   - Unit tests
   - Feature tests
   - API tests

4. Documentation
   - Swagger/OpenAPI specification
   - Database schema diagram
   - API documentation

