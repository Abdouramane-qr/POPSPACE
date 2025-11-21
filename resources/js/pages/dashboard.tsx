import { Head } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Alert, AlertDescription } from '@/components/ui/alert';
import {
    Wallet,
    TrendingUp,
    Briefcase,
    Target,
    AlertCircle,
    ExternalLink,
    Users,
    Sparkles,
} from 'lucide-react';

interface DashboardProps {
    user_status: string;
    balance: {
        available_balance: number;
        pending_balance: number;
        total_earned: number;
        can_withdraw: boolean;
    };
    stats: {
        total_collaborations: number;
        active_collaborations: number;
        completed_collaborations: number;
        total_applications: number;
    };
    active_collaborations: Array<{
        id: string;
        opportunity_title: string;
        brand_name: string;
        status: string;
        payment_amount: number;
        started_at: string;
    }>;
    recent_opportunities: Array<{
        id: string;
        title: string;
        brand_name: string;
        campaign_type: string;
        payment_min: number;
        payment_max: number;
        deadline: string;
        available_spots: number;
    }>;
    parrain_info?: {
        parrain_pseudonyme: string;
        parrainee_at: string;
        commission_rate: number;
    } | null;
}

const statusColors: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
    pending: 'secondary',
    in_progress: 'default',
    under_review: 'outline',
    completed: 'default',
};

export default function Dashboard({
    user_status,
    balance,
    stats,
    active_collaborations,
    recent_opportunities,
    parrain_info,
}: DashboardProps) {
    return (
        <AppLayout>
            <Head title="Dashboard" />

            <div className="flex h-full flex-1 flex-col gap-6 p-6">
                {/* Header avec Branding POPSPACE */}
                <div className="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#217EFD] to-[#1a66d9] px-8 py-6 text-white shadow-[0_10px_30px_rgba(33,126,253,0.3)]">
                    <div className="relative z-10 flex items-center gap-3">
                        <Sparkles className="h-8 w-8" />
                        <div>
                            <h1 className="text-3xl font-bold">Dashboard Influenceur</h1>
                            <p className="opacity-90">
                                Bienvenue sur votre espace POPSPACE
                            </p>
                        </div>
                    </div>
                </div>

                {/* Pending Status Alert */}
                {user_status === 'pending' && (
                    <Alert variant="destructive">
                        <AlertCircle className="h-4 w-4" />
                        <AlertDescription>
                            Votre compte est en attente de validation par un
                            administrateur. Vous pourrez postuler aux
                            opportunités une fois votre compte activé.
                        </AlertDescription>
                    </Alert>
                )}

                {/* Parrain Info */}
                {parrain_info && (
                    <Alert>
                        <Users className="h-4 w-4" />
                        <AlertDescription>
                            Vous êtes parrainé par{' '}
                            <strong>{parrain_info.parrain_pseudonyme}</strong>{' '}
                            (depuis le {parrain_info.parrainee_at}). Votre
                            parrain gagne {parrain_info.commission_rate}% sur
                            vos gains.
                        </AlertDescription>
                    </Alert>
                )}

                {/* Balance Cards avec Branding POPSPACE */}
                <div className="grid gap-4 md:grid-cols-3">
                    {/* Available Balance */}
                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1">
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Solde Disponible
                            </CardTitle>
                            <Wallet className="h-5 w-5 text-[#217EFD]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-[#217EFD]">
                                {balance.available_balance.toLocaleString()}{' '}
                                FCFA
                            </div>
                            <p className="text-xs text-muted-foreground">
                                {balance.can_withdraw
                                    ? 'Retrait disponible'
                                    : 'Minimum 5,000 FCFA pour retrait'}
                            </p>
                        </CardContent>
                    </Card>

                    {/* Pending Balance */}
                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1">
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                En Attente
                            </CardTitle>
                            <TrendingUp className="h-5 w-5 text-[#f39c12]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {balance.pending_balance.toLocaleString()} FCFA
                            </div>
                            <p className="text-xs text-muted-foreground">
                                En attente de validation
                            </p>
                        </CardContent>
                    </Card>

                    {/* Total Earned */}
                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1">
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Total Gagné
                            </CardTitle>
                            <Briefcase className="h-5 w-5 text-[#27ae60]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-[#27ae60]">
                                {balance.total_earned.toLocaleString()} FCFA
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Historique total
                            </p>
                        </CardContent>
                    </Card>
                </div>

                {/* Stats Cards */}
                <div className="grid gap-4 md:grid-cols-4">
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Collaborations
                            </CardTitle>
                            <Briefcase className="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {stats.total_collaborations}
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Total
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Actives
                            </CardTitle>
                            <TrendingUp className="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {stats.active_collaborations}
                            </div>
                            <p className="text-xs text-muted-foreground">
                                En cours
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Terminées
                            </CardTitle>
                            <Target className="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {stats.completed_collaborations}
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Complétées
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Candidatures
                            </CardTitle>
                            <ExternalLink className="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {stats.total_applications}
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Total
                            </p>
                        </CardContent>
                    </Card>
                </div>

                {/* Active Collaborations */}
                {active_collaborations.length > 0 && (
                    <Card>
                        <CardHeader>
                            <CardTitle>Collaborations Actives</CardTitle>
                            <CardDescription>
                                Vos collaborations en cours
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-4">
                                {active_collaborations.map((collaboration) => (
                                    <div
                                        key={collaboration.id}
                                        className="flex items-center justify-between border-b pb-3 last:border-0"
                                    >
                                        <div>
                                            <p className="font-medium">
                                                {collaboration.opportunity_title}
                                            </p>
                                            <p className="text-sm text-muted-foreground">
                                                {collaboration.brand_name} •{' '}
                                                {collaboration.payment_amount.toLocaleString()}{' '}
                                                FCFA
                                            </p>
                                        </div>
                                        <Badge
                                            variant={
                                                statusColors[
                                                    collaboration.status
                                                ]
                                            }
                                        >
                                            {collaboration.status}
                                        </Badge>
                                    </div>
                                ))}
                            </div>
                        </CardContent>
                    </Card>
                )}

                {/* Recent Opportunities */}
                <Card>
                    <CardHeader>
                        <CardTitle>Opportunités Disponibles</CardTitle>
                        <CardDescription>
                            Nouvelles campagnes pour vous
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        {recent_opportunities.length > 0 ? (
                            <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                                {recent_opportunities.map((opportunity) => (
                                    <div
                                        key={opportunity.id}
                                        className="rounded-lg border p-4 hover:bg-accent"
                                    >
                                        <h4 className="mb-2 font-semibold">
                                            {opportunity.title}
                                        </h4>
                                        <p className="mb-2 text-sm text-muted-foreground">
                                            {opportunity.brand_name}
                                        </p>
                                        <div className="mb-3 flex items-center gap-2">
                                            <Badge variant="outline">
                                                {opportunity.campaign_type}
                                            </Badge>
                                            <span className="text-sm font-medium text-green-600">
                                                {opportunity.payment_min.toLocaleString()}{' '}
                                                -{' '}
                                                {opportunity.payment_max.toLocaleString()}{' '}
                                                FCFA
                                            </span>
                                        </div>
                                        <div className="flex items-center justify-between text-xs text-muted-foreground">
                                            <span>
                                                Deadline: {opportunity.deadline}
                                            </span>
                                            <span>
                                                {opportunity.available_spots}{' '}
                                                places
                                            </span>
                                        </div>
                                        <Button
                                            variant="outline"
                                            className="mt-3 w-full"
                                            size="sm"
                                            disabled={user_status === 'pending'}
                                        >
                                            Postuler
                                        </Button>
                                    </div>
                                ))}
                            </div>
                        ) : (
                            <p className="py-8 text-center text-muted-foreground">
                                Aucune opportunité disponible pour le moment
                            </p>
                        )}
                    </CardContent>
                </Card>

                {/* Quick Actions */}
                <div className="grid gap-4 md:grid-cols-2">
                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)]">
                        <CardHeader>
                            <CardTitle>Actions Rapides</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-2">
                            <Button
                                variant="outline"
                                className="w-full justify-start rounded-2xl border-2 hover:border-[#217EFD] hover:bg-[rgba(33,126,253,0.1)]"
                                disabled={!balance.can_withdraw}
                            >
                                <Wallet className="mr-2 h-4 w-4" />
                                Demander un retrait
                            </Button>
                            <Button
                                variant="outline"
                                className="w-full justify-start rounded-2xl border-2 hover:border-[#217EFD] hover:bg-[rgba(33,126,253,0.1)]"
                            >
                                <Briefcase className="mr-2 h-4 w-4" />
                                Voir toutes les opportunités
                            </Button>
                            <Button
                                variant="outline"
                                className="w-full justify-start rounded-2xl border-2 hover:border-[#217EFD] hover:bg-[rgba(33,126,253,0.1)]"
                            >
                                <Target className="mr-2 h-4 w-4" />
                                Mes candidatures
                            </Button>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Besoin d'aide ?</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-3">
                            <div>
                                <h4 className="mb-1 font-medium">
                                    1. Complétez votre profil
                                </h4>
                                <p className="text-sm text-muted-foreground">
                                    Ajoutez vos réseaux sociaux pour maximiser
                                    vos chances
                                </p>
                            </div>
                            <div>
                                <h4 className="mb-1 font-medium">
                                    2. Postulez aux campagnes
                                </h4>
                                <p className="text-sm text-muted-foreground">
                                    Sélectionnez les opportunités qui vous
                                    correspondent
                                </p>
                            </div>
                            <div>
                                <h4 className="mb-1 font-medium">
                                    3. Gagnez des revenus
                                </h4>
                                <p className="text-sm text-muted-foreground">
                                    Collaborez avec des marques et retirez vos
                                    gains
                                </p>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AppLayout>
    );
}
