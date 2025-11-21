# PopSpace Backend - Complete Architecture Summary

## Project Overview
PopSpace is a Laravel-based influencer marketing platform connecting brands with influencers for collaboration opportunities. The platform includes user management, invitation codes, opportunity posting, applications, collaborations, payments, and admin functions.

---

## 1. DATABASE STRUCTURE (PostgreSQL)

### Core Tables

#### Users Table
- **id** (UUID, Primary Key)
- **email** (unique) - User email address
- **pseudonyme** (unique) - Username/handle
- **password** (hashed)
- **status** (enum: pending, active, suspended, rejected)
- **email_verified** (boolean)
- **profile_completed** (boolean)
- **invitation_code** (string) - Code used for registration
- **last_login_at** (timestamp)
- **timestamps**

#### User Profiles Table
- **id** (UUID, Primary Key)
- **user_id** (UUID, FK -> users, unique, cascade delete)
- **nom** - Last name
- **prenoms** - First names
- **annee_naissance** - Birth year
- **pays** (default: BF) - Country (BF, CI, ML, SN, NE, TG, BJ)
- **ville** - City
- **quartier** - Neighborhood
- **adresse_complete** - Full address
- **profession** (enum: eleve, entrepreneur, fonctionnaire)
- **domaine_specifique** - Specific field/domain
- **numero_paiement_mobile** - Mobile money number
- **newsletter_consent** (boolean)
- **total_followers** (integer, default: 0)
- **engagement_score** (decimal 5,2, default: 0)
- **influence_verified** (boolean)
- **avatar_url** (nullable)
- **timestamps**

#### User Roles Table
- **id** (UUID, Primary Key)
- **user_id** (UUID, FK -> users, cascade delete)
- **role** (string) - admin, user, moderator, etc.
- **timestamps**
- **Constraint**: unique(user_id, role)

#### Invitation Codes Table
- **id** (UUID, Primary Key)
- **code** (string, unique) - The actual invitation code
- **status** (enum: unused, used, expired, revoked)
- **generated_by** (UUID, nullable)
- **used_by** (UUID, FK -> users, set null on delete)
- **expires_at** (timestamp)
- **max_uses** (integer, default: 1)
- **current_uses** (integer, default: 0)
- **timestamps**

#### Social Accounts Table
- **id** (UUID, Primary Key)
- **user_id** (UUID, FK -> users, cascade delete)
- **platform** (string) - snapchat, whatsapp, instagram, facebook
- **platform_username** - Username on platform
- **screenshot_url** (nullable) - Proof of account ownership
- **followers_count** (integer, default: 0)
- **story_views_count** (integer, default: 0)
- **is_verified** (boolean)
- **verified_at** (timestamp, nullable)
- **is_active** (boolean, default: true)
- **timestamps**
- **Constraints**: unique(user_id, platform)

#### Opportunities Table
- **id** (UUID, Primary Key)
- **brand_id** (UUID, FK -> users, cascade delete)
- **title** (string)
- **description** (text)
- **campaign_type** (enum: story, post, video, event)
- **sector** (string) - tech, mode, beaute, food, sport, education
- **budget_min** (integer, FCFA)
- **budget_max** (integer, FCFA)
- **currency** (default: FCFA)
- **deadline** (timestamp)
- **spots_total** (integer, default: 1)
- **spots_filled** (integer, default: 0)
- **requirements** (JSONB) - min_followers, platforms[], engagement_min
- **deliverables** (JSONB) - [{type, description, deadline}]
- **target_audience** (JSONB) - {age, gender, location, interests}
- **status** (enum: draft, active, paused, completed, cancelled)
- **is_featured** (boolean)
- **published_at** (timestamp, nullable)
- **expires_at** (timestamp, nullable)
- **timestamps**

#### Applications Table
- **id** (UUID, Primary Key)
- **opportunity_id** (UUID, FK -> opportunities, cascade delete)
- **user_id** (UUID, FK -> users, cascade delete)
- **status** (enum: pending, accepted, rejected, withdrawn)
- **pitch** (text, nullable) - Influencer's motivation message
- **proposed_budget** (integer, nullable, FCFA)
- **proposal_details** (JSONB, nullable)
- **admin_notes** (text, nullable)
- **reviewed_by** (UUID, FK -> users, set null on delete)
- **reviewed_at** (timestamp, nullable)
- **timestamps**
- **Constraint**: unique(opportunity_id, user_id)

#### Collaborations Table
- **id** (UUID, Primary Key)
- **application_id** (UUID, FK -> applications, cascade delete, unique)
- **opportunity_id** (UUID, FK -> opportunities, cascade delete)
- **user_id** (UUID, FK -> users, cascade delete) - Influencer
- **brand_id** (UUID, FK -> users, cascade delete) - Brand
- **status** (enum: in_progress, completed, cancelled)
- **agreed_budget** (integer, FCFA)
- **deliverables_status** (JSONB) - [{id, type, description, status, submitted_at, proof_url, notes}]
- **payment_status** (enum: pending, processing, paid)
- **payment_date** (timestamp, nullable)
- **contract_signed_at** (timestamp, nullable)
- **started_at** (timestamp, current by default)
- **completed_at** (timestamp, nullable)
- **rating_by_brand** (integer 1-5, nullable)
- **rating_by_influencer** (integer 1-5, nullable)
- **review_by_brand** (text, nullable)
- **review_by_influencer** (text, nullable)
- **timestamps**

#### User Balances Table
- **id** (UUID, Primary Key)
- **user_id** (UUID, unique, FK -> users, cascade delete)
- **available_balance** (integer, FCFA, default: 0)
- **pending_balance** (integer, FCFA, default: 0) - Awaiting admin validation
- **total_earned** (integer, FCFA, default: 0) - Historical total
- **total_withdrawn** (integer, FCFA, default: 0) - Historical total
- **last_transaction_at** (timestamp, nullable)
- **timestamps**

#### Payments Table
- **id** (UUID, Primary Key)
- **collaboration_id** (UUID, nullable, FK -> collaborations, set null on delete)
- **user_id** (UUID, FK -> users, cascade delete)
- **type** (enum: earning, withdrawal)
- **amount** (integer, FCFA)
- **currency** (default: FCFA)
- **method** (enum: orange_money, moov_money, coris_money, wave, nullable)
- **recipient_phone** (string, nullable) - For withdrawals
- **status** (enum: pending, processing, completed, failed, cancelled)
- **transaction_id** (string, nullable) - External payment provider ID
- **failure_reason** (text, nullable)
- **processed_by** (UUID, FK -> users, set null on delete) - Admin who processed
- **processed_at** (timestamp, nullable)
- **completed_at** (timestamp, nullable)
- **timestamps**

#### Payment Requests Table
- **id** (UUID, Primary Key)
- **user_id** (UUID, FK -> users, cascade delete)
- **status** (enum: pending, approved, rejected, paid)
- **amount_requested** (integer, FCFA)
- **amount_available** (integer, FCFA) - Snapshot at request time
- **recipient_phone** (string) - Mobile money number
- **rejection_reason** (text, nullable)
- **reviewed_by** (UUID, FK -> users, set null on delete) - Admin reviewer
- **reviewed_at** (timestamp, nullable)
- **payment_id** (UUID, FK -> payments, set null on delete)
- **timestamps**

#### Notifications Table
- **id** (UUID, Primary Key)
- **user_id** (UUID, FK -> users, cascade delete)
- **type** (string) - earning_pending, earning_approved, withdrawal_completed, withdrawal_rejected, etc.
- **title** (string)
- **message** (text)
- **link** (string, nullable)
- **is_read** (boolean)
- **metadata** (JSONB, nullable)
- **timestamps**

---

## 2. ELOQUENT MODELS

### User Model
**File**: `/app/Models/User.php`

**Key Relationships**:
- `hasOne(UserProfile)` - profile()
- `hasMany(SocialAccount)` - socialAccounts()
- `hasOne(InvitationCode)` - usedInvitation()
- `hasMany(UserRole)` - roles()
- `hasMany(Opportunity)` - opportunities() [as brand_id]
- `hasMany(Application)` - applications()
- `hasMany(Collaboration)` - collaborationsAsInfluencer() [as user_id]
- `hasMany(Collaboration)` - collaborationsAsBrand() [as brand_id]
- `hasOne(UserBalance)` - balance()
- `hasMany(Payment)` - payments()
- `hasMany(PaymentRequest)` - paymentRequests()

**Key Methods**:
- `hasRole(role: string): bool` - Check if user has specific role
- `isAdmin(): bool` - Check if user is admin

**Authentication**: Uses Laravel Sanctum for API tokens

---

### UserProfile Model
**File**: `/app/Models/UserProfile.php`

Stores additional profile information for users.

**Relationships**:
- `belongsTo(User)` - user()

---

### UserRole Model
**File**: `/app/Models/UserRole.php`

Simple role assignment model linking users to roles.

**Relationships**:
- `belongsTo(User)` - user()

---

### InvitationCode Model
**File**: `/app/Models/InvitationCode.php`

Manages invitation codes for user registration.

**Key Methods**:
- `isValid(): bool` - Checks if code is valid based on status, expiration, and usage limits

**Relationships**:
- `belongsTo(User)` - usedByUser() [as used_by]

---

### SocialAccount Model
**File**: `/app/Models/SocialAccount.php`

Stores social media account information for influencers.

**Relationships**:
- `belongsTo(User)` - user()

---

### Opportunity Model
**File**: `/app/Models/Opportunity.php`

Campaign opportunities created by brands.

**Key Methods**:
- `isEligible(user: User): bool` - Check if user meets requirements
- `hasAvailableSpots(): bool`
- `incrementSpotsFilled(): void`
- `isFull(): bool`
- `getBudgetRangeAttribute(): string`
- `getSpotsRemainingAttribute(): int`
- `getIsExpiredAttribute(): bool`

**Scopes**:
- `active()` - Status active, not expired, has spots
- `featured()` - Where is_featured = true
- `bySector(sector: string)`
- `byType(type: string)`

**Relationships**:
- `belongsTo(User)` - brand() [as brand_id]
- `hasMany(Application)` - applications()
- `hasMany(Collaboration)` - collaborations()

---

### Application Model
**File**: `/app/Models/Application.php`

Influencer applications to opportunities.

**Key Methods**:
- `accept(reviewerId: string, notes?: string): bool`
- `reject(reviewerId: string, reason: string): bool`
- `withdraw(): bool`
- `isPending(): bool`
- `isAccepted(): bool`
- `isRejected(): bool`

**Scopes**:
- `pending()`
- `accepted()`
- `rejected()`
- `byUser(userId: string)`

**Relationships**:
- `belongsTo(Opportunity)` - opportunity()
- `belongsTo(User)` - user() [applicant]
- `belongsTo(User)` - reviewer() [reviewed_by]
- `hasOne(Collaboration)` - collaboration()

---

### Collaboration Model
**File**: `/app/Models/Collaboration.php`

Active collaborations between brands and influencers.

**Key Methods**:
- `submitDeliverable(deliverableId: string, proofUrl: string, notes?: string): bool`
- `allDeliverablesSubmitted(): bool`
- `complete(): bool` - Mark as completed if all deliverables submitted
- `cancel(reason: string): bool`
- `rateByBrand(rating: int, review?: string): bool`
- `rateByInfluencer(rating: int, review?: string): bool`
- `getProgressPercentageAttribute(): float`
- `getPendingDeliverablesAttribute(): array`
- `isInProgress(): bool`
- `isCompleted(): bool`
- `isCancelled(): bool`

**Scopes**:
- `inProgress()`
- `completed()`
- `byInfluencer(userId: string)`
- `byBrand(brandId: string)`

**Relationships**:
- `belongsTo(Application)` - application()
- `belongsTo(Opportunity)` - opportunity()
- `belongsTo(User)` - influencer() [as user_id]
- `belongsTo(User)` - brand() [as brand_id]

---

### Payment Model
**File**: `/app/Models/Payment.php`

Tracks all financial transactions (earnings and withdrawals).

**Key Methods**:
- `markAsProcessing(adminId: string): bool`
- `markAsCompleted(transactionId?: string): bool`
- `markAsFailed(reason: string): bool`
- `isPending(): bool`
- `isCompleted(): bool`
- `isEarning(): bool`
- `isWithdrawal(): bool`

**Scopes**:
- `earnings()` - Where type = 'earning'
- `withdrawals()` - Where type = 'withdrawal'
- `pending()` - Where status = 'pending'
- `completed()` - Where status = 'completed'

**Relationships**:
- `belongsTo(User)` - user()
- `belongsTo(Collaboration)` - collaboration()
- `belongsTo(User)` - processor() [processed_by]

---

### UserBalance Model
**File**: `/app/Models/UserBalance.php`

Tracks user's financial balance.

**Key Methods**:
- `getTotalBalanceAttribute(): int` - available + pending
- `getCanWithdrawAttribute(): bool` - available_balance >= 5000 FCFA
- `addPendingEarnings(amount: int): bool`
- `movePendingToAvailable(amount: int): bool`
- `deductForWithdrawal(amount: int): bool`
- `refundRejectedWithdrawal(amount: int): bool`

**Relationships**:
- `belongsTo(User)` - user()

---

### PaymentRequest Model
**File**: `/app/Models/PaymentRequest.php`

User withdrawal requests processed by admins.

**Scopes**:
- `pending()`
- `approved()`
- `rejected()`

**Methods**:
- `isPending(): bool`
- `isApproved(): bool`
- `isRejected(): bool`
- `isPaid(): bool`

**Relationships**:
- `belongsTo(User)` - user()
- `belongsTo(User)` - reviewer() [reviewed_by]
- `belongsTo(Payment)` - payment()

---

### Notification Model
**File**: `/app/Models/Notification.php`

System notifications to users.

**Scopes**:
- `unread()` - Where is_read = false
- `forUser(userId: string)`

**Methods**:
- `markAsRead(): void`

**Relationships**:
- `belongsTo(User)` - user()

---

## 3. SERVICES

### PaymentService
**File**: `/app/Services/PaymentService.php`

Centralized payment and financial management logic.

**Constants**:
- `MIN_WITHDRAWAL_AMOUNT = 5000` FCFA

**Key Methods**:

1. **getUserBalance(userId: string): UserBalance**
   - Gets or creates user balance

2. **addEarnings(userId: string, amount: int, collaborationId: string): Payment**
   - Creates pending payment from collaboration
   - Updates user's pending_balance
   - Creates notification
   - Uses transaction

3. **approveEarnings(paymentId: string, adminId: string): UserBalance**
   - Moves amount from pending to available balance
   - Marks payment as completed
   - Creates notification
   - Admin function

4. **requestWithdrawal(userId: string, amount: int, phone: string): PaymentRequest**
   - Validates minimum amount (5000 FCFA)
   - Checks available balance
   - Creates payment request
   - Reserves amount (deducts from available)
   - Uses transaction

5. **processWithdrawal(requestId: string, adminId: string, approved: bool, reason?: string): PaymentRequest**
   - Validates request isn't already processed
   - If approved: creates Payment, calls Mobile Money API, handles response
   - If rejected: refunds amount, creates notification
   - Admin function
   - Uses transaction

6. **detectPaymentMethod(phone: string): string**
   - Detects Mobile Money provider from phone number
   - Returns: orange_money, moov_money, coris_money, or default orange_money

7. **callMobileMoneyAPI(payment: Payment): array**
   - Currently mocked (95% success rate)
   - Returns: ['success' => bool, 'transaction_id' => string, 'error' => string]
   - TODO: Implement real Mobile Money API integrations

8. **handleMobileMoneyCallback(data: array): void**
   - Webhook handler for payment status updates
   - TODO: Implement webhook handling

---

### OpportunityEligibilityService
**File**: `/app/Services/OpportunityEligibilityService.php`

Checks if influencers meet opportunity requirements.

**Key Methods**:

1. **checkEligibility(opportunity: Opportunity, user: User): array**
   - Returns: ['eligible' => bool, 'reasons' => array]
   - Checks:
     - User has profile
     - Minimum followers requirement
     - Engagement score requirement
     - Required platforms
     - Available spots
     - Opportunity not expired
     - Opportunity is active
     - User hasn't already applied

2. **getEligibilityDetails(opportunity: Opportunity, user: User): array**
   - Extended eligibility information with requirements and user stats

---

## 4. CONTROLLERS

### API Controllers

#### AuthController
**File**: `/app/Http/Controllers/Api/AuthController.php`

**Public Routes**:
- `POST /auth/register` - User registration with invitation code
- `POST /auth/login` - User login
- `POST /auth/reset-password` - Password reset request
- `POST /auth/verify-invitation-code` - Verify invitation code validity

**Protected Routes** (requires auth:sanctum):
- `POST /auth/logout` - User logout
- `GET /auth/me` - Get current user
- `GET /auth/check-admin` - Check if user is admin
- `POST /auth/update-password` - Update user password

**Registration Process**:
1. Validates invitation code
2. Creates user with status 'pending'
3. Creates user profile with personal data
4. Updates invitation code status to 'used'
5. Returns Sanctum token

---

#### ProfileController
**File**: `/app/Http/Controllers/Api/ProfileController.php`

User profile management.

**Routes**:
- `GET /profile` - Show user profile
- `PUT /profile` - Update profile
- `POST /profile/avatar` - Upload avatar
- `GET /profile/stats` - Get profile statistics

---

#### SocialAccountController
**File**: `/app/Http/Controllers/Api/SocialAccountController.php`

Social media account management.

**Routes**:
- `GET /social-accounts` - List accounts
- `POST /social-accounts` - Add account
- `PUT /social-accounts/{id}` - Update account
- `DELETE /social-accounts/{id}` - Remove account
- `POST /social-accounts/upload-proof` - Upload verification proof

---

#### OpportunityController
**File**: `/app/Http/Controllers/Api/OpportunityController.php`

User-facing opportunity browsing and application.

**Routes**:
- `GET /opportunities` - List opportunities
- `GET /opportunities/{id}` - View opportunity
- `POST /opportunities/{id}/apply` - Apply to opportunity
- `GET /my-applications` - View own applications

---

#### CollaborationController
**File**: `/app/Http/Controllers/Api/CollaborationController.php`

Collaboration management for influencers.

**Routes**:
- `GET /collaborations` - List collaborations
- `GET /collaborations/{id}` - View collaboration
- `POST /collaborations/{id}/submit-deliverable` - Submit deliverable
- `PUT /collaborations/{id}/complete` - Mark as complete
- `POST /collaborations/{id}/rate` - Rate collaboration

---

#### PaymentController
**File**: `/app/Http/Controllers/Api/PaymentController.php`

User payment and balance management.

**Routes**:
- `GET /balance` - Get user balance
- `GET /earnings` - Earnings history
- `POST /withdrawal-requests` - Request withdrawal
- `GET /withdrawal-requests` - View withdrawal requests
- `DELETE /withdrawal-requests/{id}` - Cancel withdrawal request

---

#### NotificationController
**File**: `/app/Http/Controllers/Api/NotificationController.php`

Notification management.

**Routes**:
- `GET /notifications` - List notifications
- `GET /notifications/unread-count` - Get unread count
- `PUT /notifications/{id}/read` - Mark as read
- `PUT /notifications/read-all` - Mark all as read
- `DELETE /notifications/{id}` - Delete notification
- `POST /notifications` - Create notification (testing)

---

#### InvitationController
**File**: `/app/Http/Controllers/Api/InvitationController.php`

Basic invitation endpoints.

**Routes**:
- `GET /invitations` - List invitations
- `POST /invitations` - Create invitation

---

#### AdminController
**File**: `/app/Http/Controllers/Api/AdminController.php`

Admin dashboard and user management (protected by IsAdmin middleware).

**Routes**:
- `GET /admin/users/pending` - Get pending users
- `PUT /admin/users/{id}/validate` - Approve user
- `PUT /admin/users/{id}/reject` - Reject user
- `GET /admin/invitations` - List invitations
- `POST /admin/invitations` - Generate invitation code
- `DELETE /admin/invitations/{id}` - Revoke invitation
- `GET /admin/stats` - Dashboard statistics

**Statistics Include**:
- User counts (total, active, pending, rejected, suspended)
- Invitation stats (total, active, used, expired, revoked)
- Recent activity (new users today/week/month)
- Social account stats

---

### Admin Controllers

#### Admin/OpportunityController
**File**: `/app/Http/Controllers/Api/Admin/OpportunityController.php`

Admin opportunity management.

**Routes**:
- `GET /admin/opportunities` - List all opportunities
- `POST /admin/opportunities` - Create opportunity
- `GET /admin/opportunities/{id}` - View opportunity
- `PUT /admin/opportunities/{id}` - Update opportunity
- `DELETE /admin/opportunities/{id}` - Delete opportunity
- `GET /admin/opportunities/{opportunityId}/applications` - List applications
- `PUT /admin/applications/{applicationId}/review` - Review application

---

#### Admin/CollaborationController
**File**: `/app/Http/Controllers/Api/Admin/CollaborationController.php`

Admin collaboration management.

**Routes**:
- `GET /admin/collaborations` - List collaborations
- `GET /admin/collaborations/{id}` - View collaboration
- `PUT /admin/collaborations/{id}/validate-deliverable` - Validate deliverable

---

#### Admin/PaymentController
**File**: `/app/Http/Controllers/Api/Admin/PaymentController.php`

Admin payment management.

**Routes**:
- `GET /admin/payments/pending-earnings` - Pending earnings
- `PUT /admin/payments/{id}/approve-earnings` - Approve earnings
- `GET /admin/payments/pending-withdrawals` - Pending withdrawals
- `PUT /admin/payments/withdrawal-requests/{id}/process` - Process withdrawal
- `GET /admin/payments` - All payments
- `GET /admin/payments/stats` - Payment statistics

---

## 5. MIDDLEWARE

### IsAdmin Middleware
**File**: `/app/Http/Middleware/IsAdmin.php`

Protects admin routes by checking user's admin role.

**Checks**:
1. User is authenticated
2. User has 'admin' role via `$user->isAdmin()`

**Responses**:
- 401 if not authenticated
- 403 if not admin
- Otherwise passes to next handler

---

## 6. ROUTING

### Public API Routes
```
POST   /api/auth/register
POST   /api/auth/login
POST   /api/auth/reset-password
POST   /api/auth/verify-invitation-code
```

### Protected Routes (auth:sanctum)
```
POST   /api/auth/logout
GET    /api/auth/me
GET    /api/auth/check-admin
POST   /api/auth/update-password

GET    /api/profile
PUT    /api/profile
POST   /api/profile/avatar
GET    /api/profile/stats

GET    /api/social-accounts
POST   /api/social-accounts
PUT    /api/social-accounts/{id}
DELETE /api/social-accounts/{id}
POST   /api/social-accounts/upload-proof

GET    /api/notifications
GET    /api/notifications/unread-count
PUT    /api/notifications/{id}/read
PUT    /api/notifications/read-all
DELETE /api/notifications/{id}
POST   /api/notifications (testing)

GET    /api/invitations
POST   /api/invitations

GET    /api/opportunities
GET    /api/opportunities/{id}
POST   /api/opportunities/{id}/apply
GET    /api/my-applications

GET    /api/collaborations
GET    /api/collaborations/{id}
POST   /api/collaborations/{id}/submit-deliverable
PUT    /api/collaborations/{id}/complete
POST   /api/collaborations/{id}/rate

GET    /api/balance
GET    /api/earnings
POST   /api/withdrawal-requests
GET    /api/withdrawal-requests
DELETE /api/withdrawal-requests/{id}
```

### Admin Routes (auth:sanctum + is.admin middleware)
```
GET    /api/admin/users/pending
PUT    /api/admin/users/{id}/validate
PUT    /api/admin/users/{id}/reject

GET    /api/admin/invitations
POST   /api/admin/invitations
DELETE /api/admin/invitations/{id}

GET    /api/admin/stats

GET    /api/admin/opportunities
POST   /api/admin/opportunities
GET    /api/admin/opportunities/{id}
PUT    /api/admin/opportunities/{id}
DELETE /api/admin/opportunities/{id}
GET    /api/admin/opportunities/{opportunityId}/applications
PUT    /api/admin/applications/{applicationId}/review

GET    /api/admin/collaborations
GET    /api/admin/collaborations/{id}
PUT    /api/admin/collaborations/{id}/validate-deliverable

GET    /api/admin/payments/pending-earnings
PUT    /api/admin/payments/{id}/approve-earnings
GET    /api/admin/payments/pending-withdrawals
PUT    /api/admin/payments/withdrawal-requests/{id}/process
GET    /api/admin/payments
GET    /api/admin/payments/stats
```

---

## 7. AUTHENTICATION SYSTEM

### Method: Laravel Sanctum
- Token-based API authentication
- Tokens created on login: `$user->createToken('auth-token')->plainTextToken`
- Protected routes use `auth:sanctum` middleware
- Token stored in user's `personal_access_tokens` table

### User Status Flow
1. **Pending**: Initial state after registration
2. **Active**: Approved by admin
3. **Suspended**: Temporarily disabled
4. **Rejected**: Registration rejected by admin

### Role System
- Simple role-based approach using `user_roles` table
- Each user can have multiple roles
- Current roles: admin, user, moderator
- Admin users bypass many restrictions and can access admin routes
- Method: `$user->hasRole('admin')` or `$user->isAdmin()`

---

## 8. ROLE/PERMISSION SYSTEM

### Current Implementation

**Simple Role-Based System**:
- No separate permissions table
- Roles assigned via `user_roles` table
- Each user has a user_id + role pair
- Roles: admin, user, moderator

**Middleware Protection**:
- `IsAdmin` middleware checks for 'admin' role
- Protects all `/admin/*` routes

**Key Methods**:
- `User::hasRole(role: string): bool`
- `User::isAdmin(): bool`

### Role Responsibilities

#### Admin Role
- Validate/reject pending users
- Generate and revoke invitation codes
- Create/edit/delete opportunities
- Review applications and create collaborations
- Validate deliverables
- Approve earnings from collaborations
- Process withdrawal requests
- View system statistics

#### User Role
- Browse opportunities
- Apply to opportunities
- Submit applications
- Submit deliverables on collaborations
- Rate collaborations
- Request withdrawals
- Manage own profile and social accounts

#### Moderator Role
- (Currently not actively used)

---

## 9. KEY BUSINESS FLOWS

### 1. User Registration Flow
```
1. Receive invitation code
2. Validate code (via verifyInvitationCode endpoint)
3. Register with email, password, pseudonyme, profile data
4. Validate invitation code again
5. Create User (status: pending)
6. Create UserProfile
7. Update InvitationCode (status: used)
8. Return auth token
9. Admin validates user (status: pending -> active)
```

### 2. Invitation Code Flow
```
1. Admin generates code: max_uses, expires_at
2. System creates InvitationCode with status: unused
3. User verifies code before registration
4. After registration, code status: used
5. Code can expire, be revoked, or reach max_uses
```

### 3. Opportunity & Application Flow
```
1. Brand creates Opportunity (status: draft)
2. Brand publishes Opportunity (status: active)
3. Influencer checks eligibility via OpportunityEligibilityService
4. Influencer applies (creates Application, status: pending)
5. Admin reviews Application
6. Admin accepts (status: accepted) -> creates Collaboration (status: in_progress)
7. Admin rejects (status: rejected)
8. Influencer submits deliverables via Collaboration
9. When all deliverables submitted, Collaboration can be marked complete
10. Both parties rate collaboration
```

### 4. Payment & Earnings Flow
```
1. Collaboration completed
2. Earnings added to user via PaymentService::addEarnings()
   - Creates Payment (type: earning, status: pending)
   - Adds to UserBalance.pending_balance
   - Creates notification
3. Admin reviews and approves
4. PaymentService::approveEarnings()
   - Moves from pending_balance to available_balance
   - Marks Payment as completed (status: completed)
   - Creates notification
```

### 5. Withdrawal Flow
```
1. User requests withdrawal via PaymentService::requestWithdrawal()
   - Validates minimum amount (5000 FCFA)
   - Creates PaymentRequest (status: pending)
   - Reserves amount (deducts from available_balance)
2. Admin reviews and processes via PaymentService::processWithdrawal()
3. If approved:
   - Creates Payment (type: withdrawal, status: processing)
   - Calls Mobile Money API (currently mocked)
   - If success: status: completed, transaction_id set
   - If fail: refunds amount to user
4. If rejected:
   - PaymentRequest.status: rejected
   - Amount refunded to available_balance
```

---

## 10. VALIDATION & ELIGIBILITY

### User Registration Validation
- Email: required, email format, unique
- Password: min 8 chars, mixed case, numbers
- Pseudonyme: 3-30 chars, alphanumeric + - _, unique
- Invitation code: required, valid, not expired, not at max uses
- Profile fields: required names, optional location/profession

### Opportunity Eligibility Requirements
- User must have completed profile
- Minimum followers (if specified in opportunity.requirements)
- Minimum engagement score (if specified)
- Must have required platforms (if specified)
- Opportunity must have available spots
- Opportunity must be active and not expired
- User cannot have already applied

### Withdrawal Validation
- Minimum amount: 5000 FCFA
- Available balance must be sufficient
- Valid mobile money number

---

## 11. DATABASE ENUMS (PostgreSQL)

```sql
user_status: 'pending', 'active', 'suspended', 'rejected'
pays_afrique: 'BF', 'CI', 'ML', 'SN', 'NE', 'TG', 'BJ'
profession_type: 'eleve', 'entrepreneur', 'fonctionnaire'
social_platform: 'snapchat', 'whatsapp', 'instagram', 'facebook'
invitation_status: 'unused', 'used', 'expired', 'revoked'
campaign_type: 'story', 'post', 'video', 'event'
opportunity_status: 'draft', 'active', 'paused', 'completed', 'cancelled'
application_status: 'pending', 'accepted', 'rejected', 'withdrawn'
collaboration_status: 'in_progress', 'completed', 'cancelled'
collaboration_payment_status: 'pending', 'processing', 'paid'
payment_type: 'earning', 'withdrawal'
payment_transaction_status: 'pending', 'processing', 'completed', 'failed', 'cancelled'
mobile_money_method: 'orange_money', 'moov_money', 'coris_money', 'wave'
payment_request_status: 'pending', 'approved', 'rejected', 'paid'
```

---

## 12. TECHNOLOGY STACK

- **Framework**: Laravel 11
- **Database**: PostgreSQL
- **Authentication**: Laravel Sanctum
- **ORM**: Eloquent
- **API**: RESTful JSON API
- **IDs**: UUID for all entities

---

## 13. NOTES & TODOs

### Implemented
- User registration with invitation codes
- Role-based access control (admin)
- Profile management
- Social account tracking
- Opportunity posting and browsing
- Application system with admin review
- Collaboration workflow with deliverables
- Payment and withdrawal system (earnings/withdrawals)
- Notification system
- Admin dashboard with statistics

### TODO/Future Enhancements
- Real Mobile Money API integrations (Orange, Moov, Coris, Wave)
- Email notifications
- Advanced permission system (beyond just admin role)
- Influencer analytics/stats calculation
- Search and filtering optimization
- Rate limiting
- API documentation (Swagger/OpenAPI)
- Unit and feature tests
- Webhook implementation for payment callbacks
- File upload storage (avatars, proofs)
- Influencer verification process

---

## 14. KEY FILE LOCATIONS

**Models**: `/app/Models/`
**Controllers**: `/app/Http/Controllers/Api/`
**Admin Controllers**: `/app/Http/Controllers/Api/Admin/`
**Services**: `/app/Services/`
**Middleware**: `/app/Http/Middleware/`
**Routes**: `/routes/api.php`
**Migrations**: `/database/migrations/`
**Seeders**: `/database/seeders/`

---

