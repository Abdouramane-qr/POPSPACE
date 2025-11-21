# 📊 DESIGN PATTERN - DASHBOARDS POPSPACE

## Vue d'Ensemble

Le système POPSPACE propose **3 dashboards différents** selon le type d'utilisateur :

1. **Admin Dashboard** → `/admin` (Filament)
2. **POP PARRAIN Dashboard** → `/parrain/dashboard`
3. **Influenceur Dashboard** → `/dashboard`

---

## 1️⃣ DASHBOARD ADMIN (Filament)

### Route
- **URL** : `/admin`
- **Auth** : Middleware `auth:sanctum` + `is.admin`
- **Panel** : Filament PHP

### Sections

#### Navigation Groups
```php
'Utilisateurs'  // Users, UserRoles, UserProfiles
'Contenu'       // Opportunities, Applications, Collaborations
'Paiements'     // Payments, PaymentRequests, Balances
'Parrainage'    // Parrainages, InvitationCodes, Commissions
```

#### Ressources Principales
- **Users** (UserResource)
- **Parrainages** (ParrainageResource)
- **Commissions** (CommissionResource)
- **Opportunities** (OpportunityResource)
- **Payment Requests** (PaymentRequestResource)

### Widgets Dashboard Admin

```php
// app/Filament/Widgets/AdminStatsWidget.php
class AdminStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Utilisateurs', User::count())
                ->icon('heroicon-o-users'),

            Stat::make('POP PARRAINS Actifs',
                UserRole::where('role', 'parrain')->count())
                ->icon('heroicon-o-star'),

            Stat::make('Influenceurs',
                User::whereDoesntHave('roles')->count())
                ->icon('heroicon-o-user-group'),

            Stat::make('Commissions en attente',
                Commission::where('status', 'pending')->sum('commission_amount') . ' FCFA')
                ->icon('heroicon-o-currency-dollar')
                ->color('warning'),

            Stat::make('Codes POPP Actifs',
                InvitationCode::where('is_master_code', true)->count())
                ->icon('heroicon-o-ticket'),

            Stat::make('Relations Parrainage',
                Parrainage::where('status', 'active')->count())
                ->icon('heroicon-o-link'),
        ];
    }
}
```

---

## 2️⃣ DASHBOARD POP PARRAIN

### Route
- **URL** : `/parrain/dashboard`
- **Auth** : Middleware `auth:sanctum` + `parrain`
- **Controller** : `App\Http\Controllers\Parrain\DashboardController`

### Layout

```
┌─────────────────────────────────────────────────────────────┐
│  👤 Ibrahim_Parrain                    [Code] [Paramètres]  │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  📊 VUE D'ENSEMBLE                                            │
│  ┌──────────────┬──────────────┬──────────────┬───────────┐  │
│  │ 🎯 Filleuls  │ 💰 Gains     │ ⏳ En attente│ ✅ Payés  │  │
│  │     12       │  125,000 FCFA│   25,000 FCFA│ 100K FCFA │  │
│  └──────────────┴──────────────┴──────────────┴───────────┘  │
│                                                               │
│  🎫 MON CODE UNIQUE                                           │
│  ┌─────────────────────────────────────────────────────────┐  │
│  │                                                           │  │
│  │        ╔═══════════════════════════════╗                │  │
│  │        ║     POPP2025-2SHXRS          ║                │  │
│  │        ╚═══════════════════════════════╝                │  │
│  │                                                           │  │
│  │  Utilisations: 12/∞  │  [Copier] [Partager]            │  │
│  └─────────────────────────────────────────────────────────┘  │
│                                                               │
│  👥 MES FILLEULS (12)                                         │
│  ┌─────────────────────────────────────────────────────────┐  │
│  │ Aïcha_Style        │ 45,000 FCFA  │ +4,500 FCFA    ✓   │  │
│  │ Karim_Tech         │ 32,000 FCFA  │ +3,200 FCFA    ✓   │  │
│  │ Fanta_Beauty       │ 28,000 FCFA  │ +2,800 FCFA    ⏳  │  │
│  │ ...                                                       │  │
│  │                                          [Voir tout →]   │  │
│  └─────────────────────────────────────────────────────────┘  │
│                                                               │
│  💸 DERNIÈRES COMMISSIONS                                     │
│  ┌─────────────────────────────────────────────────────────┐  │
│  │ 20/11/2025 │ Aïcha_Style  │ 1,200 FCFA │ Payé     ✓   │  │
│  │ 19/11/2025 │ Karim_Tech   │   800 FCFA │ En attente⏳ │  │
│  │ 18/11/2025 │ Fanta_Beauty │ 1,500 FCFA │ Payé     ✓   │  │
│  │                                          [Voir tout →]   │  │
│  └─────────────────────────────────────────────────────────┘  │
│                                                               │
│  📈 GRAPHIQUE DES REVENUS (30 derniers jours)                │
│  [Chart: Commissions par jour]                               │
│                                                               │
└─────────────────────────────────────────────────────────────┘
```

### Backend Structure

```php
// app/Http/Controllers/Parrain/DashboardController.php

public function index(Request $request)
{
    $user = $request->user();
    $stats = $this->parrainageService->getParrainDashboard($user->id);

    return Inertia::render('parrain/dashboard', [
        'stats' => $stats,
        'masterCode' => InvitationCode::where('parrain_id', $user->id)
            ->where('is_master_code', true)
            ->first(),
        'filleuls' => $user->filleuls()
            ->with(['filleul.profile'])
            ->latest()
            ->take(5)
            ->get(),
        'recentCommissions' => $user->commissionsRecues()
            ->with(['parrainage.filleul'])
            ->latest()
            ->take(5)
            ->get(),
    ]);
}
```

### Frontend Component

```tsx
// resources/js/pages/parrain/dashboard.tsx

export default function ParrainDashboard({
    stats,
    masterCode,
    filleuls,
    recentCommissions
}) {
    return (
        <AuthenticatedLayout>
            <Head title="Dashboard Parrain" />

            {/* Stats Cards */}
            <div className="grid grid-cols-4 gap-6 mb-8">
                <StatsCard
                    icon={Users}
                    title="Filleuls Actifs"
                    value={stats.total_filleuls}
                    color="blue"
                />
                <StatsCard
                    icon={DollarSign}
                    title="Gains Totaux"
                    value={formatMoney(stats.commissions.total)}
                    color="green"
                />
                <StatsCard
                    icon={Clock}
                    title="En Attente"
                    value={formatMoney(stats.commissions.pending)}
                    color="yellow"
                />
                <StatsCard
                    icon={CheckCircle}
                    title="Payés"
                    value={formatMoney(stats.commissions.paid)}
                    color="green"
                />
            </div>

            {/* Master Code Card */}
            <Card className="mb-8">
                <CardHeader>
                    <h2 className="text-xl font-bold">🎫 Mon Code Unique</h2>
                </CardHeader>
                <CardContent>
                    <div className="flex items-center justify-center py-8">
                        <div className="code-display">
                            {masterCode.code}
                        </div>
                    </div>
                    <div className="flex justify-between items-center mt-4">
                        <span className="text-sm text-gray-600">
                            Utilisations: {masterCode.current_uses}/∞
                        </span>
                        <div className="flex gap-2">
                            <Button onClick={copyCode}>
                                <Copy className="mr-2 h-4 w-4" />
                                Copier
                            </Button>
                            <Button variant="outline" onClick={shareCode}>
                                <Share2 className="mr-2 h-4 w-4" />
                                Partager
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>

            {/* Filleuls List */}
            <Card className="mb-8">
                <CardHeader>
                    <div className="flex justify-between">
                        <h2 className="text-xl font-bold">
                            👥 Mes Filleuls ({stats.total_filleuls})
                        </h2>
                        <Link href="/parrain/filleuls">
                            Voir tout →
                        </Link>
                    </div>
                </CardHeader>
                <CardContent>
                    <FilleulsList filleuls={filleuls} />
                </CardContent>
            </Card>

            {/* Recent Commissions */}
            <Card>
                <CardHeader>
                    <div className="flex justify-between">
                        <h2 className="text-xl font-bold">
                            💸 Dernières Commissions
                        </h2>
                        <Link href="/parrain/commissions">
                            Voir tout →
                        </Link>
                    </div>
                </CardHeader>
                <CardContent>
                    <CommissionsList commissions={recentCommissions} />
                </CardContent>
            </Card>
        </AuthenticatedLayout>
    );
}
```

---

## 3️⃣ DASHBOARD INFLUENCEUR

### Route
- **URL** : `/dashboard`
- **Auth** : Middleware `auth:sanctum`
- **Controller** : `App\Http\Controllers\DashboardController`

### Layout

```
┌─────────────────────────────────────────────────────────────┐
│  👤 Aïcha_Style                           [Profil] [Logout]  │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  💰 MON SOLDE                                                 │
│  ┌──────────────┬──────────────┬──────────────┬───────────┐  │
│  │ 💵 Disponible│ ⏳ En attente│ 📊 Total gagné│🎯Coll...  │  │
│  │  45,000 FCFA │  15,000 FCFA │  150,000 FCFA│     8     │  │
│  └──────────────┴──────────────┴──────────────┴───────────┘  │
│                                    [Retirer mes gains →]     │
│                                                               │
│  👨‍👦 MON PARRAIN                                              │
│  ┌─────────────────────────────────────────────────────────┐  │
│  │ Parrainé par: Amadou_Parrain                            │  │
│  │ Commission reversée: 10%                                 │  │
│  │ Total généré pour mon parrain: 15,000 FCFA              │  │
│  └─────────────────────────────────────────────────────────┘  │
│                                                               │
│  🎯 MES COLLABORATIONS ACTIVES (3)                            │
│  ┌─────────────────────────────────────────────────────────┐  │
│  │ TechStore BF     │ Post Instagram │ 25,000 FCFA  │ ⏳   │  │
│  │ NaturaBF         │ Story + Reel   │ 15,000 FCFA  │ 📝   │  │
│  │ Fashion Ouaga    │ Video YouTube  │ 35,000 FCFA  │ ✓    │  │
│  │                                          [Voir tout →]   │  │
│  └─────────────────────────────────────────────────────────┘  │
│                                                               │
│  🔥 NOUVELLES OPPORTUNITÉS (6)                                │
│  ┌─────────────────────────────────────────────────────────┐  │
│  │ [Post] TechStore - Promotion Smartphones                │  │
│  │ Budget: 20-30K FCFA │ Deadline: 25/11/2025              │  │
│  │ Min. 5K followers   │ [Postuler]                        │  │
│  ├─────────────────────────────────────────────────────────┤  │
│  │ [Story] BeautyShop - Produits Cosmétiques               │  │
│  │ Budget: 15-20K FCFA │ Deadline: 30/11/2025              │  │
│  │ Min. 3K followers   │ [Postuler]                        │  │
│  │                                          [Voir tout →]   │  │
│  └─────────────────────────────────────────────────────────┘  │
│                                                               │
└─────────────────────────────────────────────────────────────┘
```

### Backend Structure

```php
// app/Http/Controllers/DashboardController.php (DÉJÀ CORRIGÉ)

public function index(Request $request): Response
{
    $user = $request->user();

    // Get user balance
    $balance = $user->balance()->firstOrCreate([
        'user_id' => $user->id,
    ], [
        'available_balance' => 0,
        'pending_balance' => 0,
        'total_earned' => 0,
        'total_withdrawn' => 0,
    ]);

    // Get active collaborations
    $activeCollaborations = Collaboration::where('user_id', $user->id)
        ->where('status', 'in_progress')
        ->with(['opportunity', 'brand'])
        ->latest()
        ->take(5)
        ->get();

    // Get recent opportunities
    $opportunities = Opportunity::where('status', 'active')
        ->where('deadline', '>', now())
        ->whereDoesntHave('applications', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->with('brand')
        ->latest()
        ->take(6)
        ->get();

    // Get parrain info if user has one
    $parrainInfo = null;
    if ($user->hasParrain()) {
        $parrainage = $user->parrainage;
        $parrainInfo = [
            'parrain_pseudonyme' => $parrainage->parrain->pseudonyme,
            'commission_rate' => $parrainage->commission_rate,
            'total_commission_generated' => $parrainage->total_commission_earned,
        ];
    }

    // Stats
    $stats = [
        'total_collaborations' => Collaboration::where('user_id', $user->id)->count(),
        'active_collaborations' => Collaboration::where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->count(),
        'completed_collaborations' => Collaboration::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count(),
        'total_applications' => $user->applications()->count(),
    ];

    return Inertia::render('dashboard', [
        'user_status' => $user->status,
        'balance' => [
            'available_balance' => $balance->available_balance,
            'pending_balance' => $balance->pending_balance,
            'total_earned' => $balance->total_earned,
            'can_withdraw' => $balance->can_withdraw,
        ],
        'stats' => $stats,
        'active_collaborations' => $activeCollaborations,
        'recent_opportunities' => $opportunities,
        'parrain_info' => $parrainInfo,
    ]);
}
```

---

## 📊 Composants Réutilisables

### StatsCard Component

```tsx
// resources/js/components/dashboard/StatsCard.tsx

interface StatsCardProps {
    icon: any;
    title: string;
    value: string | number;
    color: 'blue' | 'green' | 'yellow' | 'red';
    trend?: {
        value: number;
        label: string;
    };
}

export function StatsCard({ icon: Icon, title, value, color, trend }: StatsCardProps) {
    const colorClasses = {
        blue: 'bg-blue-50 text-blue-600',
        green: 'bg-green-50 text-green-600',
        yellow: 'bg-yellow-50 text-yellow-600',
        red: 'bg-red-50 text-red-600',
    };

    return (
        <Card>
            <CardContent className="p-6">
                <div className="flex items-center justify-between">
                    <div className={`p-3 rounded-lg ${colorClasses[color]}`}>
                        <Icon className="h-6 w-6" />
                    </div>
                    {trend && (
                        <TrendBadge value={trend.value} label={trend.label} />
                    )}
                </div>
                <p className="text-2xl font-bold mt-4">{value}</p>
                <p className="text-sm text-gray-600 mt-1">{title}</p>
            </CardContent>
        </Card>
    );
}
```

---

## 🎨 Thème & Branding

### Couleurs POPSPACE

```css
:root {
    --popspace-primary: #217EFD;
    --popspace-primary-dark: #1a66d9;
    --popspace-success: #27ae60;
    --popspace-warning: #f39c12;
    --popspace-error: #e74c3c;
}
```

### Gradient Principal

```css
.popspace-gradient {
    background: linear-gradient(135deg, #217EFD 0%, #1a66d9 100%);
}
```

---

**Documentation créée le** : 2025-11-20
**Version** : 1.0
