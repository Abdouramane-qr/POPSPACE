import { Head, Link } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    DollarSign,
    TrendingUp,
    Clock,
    CheckCircle,
    XCircle,
    Calendar,
    User,
    Sparkles,
} from 'lucide-react';

interface Commission {
    id: string;
    parrainage_id: string;
    original_payment_amount: number;
    commission_amount: number;
    commission_rate: number;
    status: string;
    paid_at?: string;
    created_at: string;
    parrainage: {
        filleul: {
            pseudonyme: string;
            email: string;
        };
    };
}

interface CommissionsProps {
    commissions: {
        data: Commission[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
}

const statusConfig = {
    pending: {
        label: 'En attente',
        variant: 'secondary' as const,
        icon: Clock,
        color: 'text-yellow-500',
    },
    paid: {
        label: 'Payée',
        variant: 'default' as const,
        icon: CheckCircle,
        color: 'text-green-500',
    },
    cancelled: {
        label: 'Annulée',
        variant: 'destructive' as const,
        icon: XCircle,
        color: 'text-red-500',
    },
};

export default function Commissions({ commissions }: CommissionsProps) {
    const totalCommissions = commissions.data.reduce(
        (sum, c) => sum + c.commission_amount,
        0
    );
    const paidCommissions = commissions.data
        .filter((c) => c.status === 'paid')
        .reduce((sum, c) => sum + c.commission_amount, 0);
    const pendingCommissions = commissions.data
        .filter((c) => c.status === 'pending')
        .reduce((sum, c) => sum + c.commission_amount, 0);

    return (
        <AppLayout>
            <Head title="Mes Commissions" />

            <div className="flex h-full flex-1 flex-col gap-6 p-6">
                {/* Header avec Branding POPSPACE */}
                <div className="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#217EFD] to-[#1a66d9] px-8 py-6 text-white shadow-[0_10px_30px_rgba(33,126,253,0.3)]">
                    <div className="relative z-10 flex items-center justify-between">
                        <div className="flex items-center gap-3">
                            <DollarSign className="h-8 w-8" />
                            <div>
                                <h1 className="text-3xl font-bold">Mes Commissions</h1>
                                <p className="opacity-90">
                                    Historique de vos commissions de parrainage
                                </p>
                            </div>
                        </div>
                        <Link href={'/parrain/dashboard'}>
                            <Button className="rounded-2xl bg-white font-semibold text-[#217EFD] hover:bg-white/90">
                                Retour au dashboard
                            </Button>
                        </Link>
                    </div>
                </div>

                {/* Stats avec Branding POPSPACE */}
                <div className="grid gap-4 md:grid-cols-3">
                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1">
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Total Commissions
                            </CardTitle>
                            <DollarSign className="h-5 w-5 text-[#217EFD]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-[#217EFD]">
                                {totalCommissions.toLocaleString()} FCFA
                            </div>
                            <p className="text-xs text-muted-foreground">
                                {commissions.total} commission
                                {commissions.total > 1 ? 's' : ''}
                            </p>
                        </CardContent>
                    </Card>

                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1">
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Payées
                            </CardTitle>
                            <CheckCircle className="h-5 w-5 text-[#27ae60]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-[#27ae60]">
                                {paidCommissions.toLocaleString()} FCFA
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Commissions reçues
                            </p>
                        </CardContent>
                    </Card>

                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1">
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                En Attente
                            </CardTitle>
                            <TrendingUp className="h-5 w-5 text-[#f39c12]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {pendingCommissions.toLocaleString()} FCFA
                            </div>
                            <p className="text-xs text-muted-foreground">
                                À payer
                            </p>
                        </CardContent>
                    </Card>
                </div>

                {/* Commissions List */}
                <Card>
                    <CardHeader>
                        <CardTitle>Historique des Commissions</CardTitle>
                        <CardDescription>
                            {commissions.total} commission
                            {commissions.total > 1 ? 's' : ''} enregistrée
                            {commissions.total > 1 ? 's' : ''}
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        {commissions.data.length > 0 ? (
                            <div className="space-y-4">
                                {commissions.data.map((commission) => {
                                    const StatusIcon =
                                        statusConfig[
                                            commission.status as keyof typeof statusConfig
                                        ]?.icon || Clock;
                                    const statusInfo =
                                        statusConfig[
                                            commission.status as keyof typeof statusConfig
                                        ];

                                    return (
                                        <div
                                            key={commission.id}
                                            className="rounded-lg border p-4 hover:bg-accent transition-colors"
                                        >
                                            <div className="flex items-start justify-between">
                                                <div className="flex-1">
                                                    {/* Header */}
                                                    <div className="mb-2 flex items-center gap-3">
                                                        <Badge
                                                            variant={
                                                                statusInfo?.variant
                                                            }
                                                        >
                                                            <StatusIcon className="mr-1 h-3 w-3" />
                                                            {statusInfo?.label ||
                                                                commission.status}
                                                        </Badge>
                                                        <span className="text-sm text-muted-foreground">
                                                            <Calendar className="mr-1 inline h-3 w-3" />
                                                            {new Date(
                                                                commission.created_at
                                                            ).toLocaleDateString(
                                                                'fr-FR',
                                                                {
                                                                    year: 'numeric',
                                                                    month: 'long',
                                                                    day: 'numeric',
                                                                }
                                                            )}
                                                        </span>
                                                    </div>

                                                    {/* Filleul Info */}
                                                    <div className="mb-3">
                                                        <div className="flex items-center gap-2">
                                                            <User className="h-4 w-4 text-muted-foreground" />
                                                            <span className="font-medium">
                                                                {
                                                                    commission
                                                                        .parrainage
                                                                        .filleul
                                                                        .pseudonyme
                                                                }
                                                            </span>
                                                            <span className="text-sm text-muted-foreground">
                                                                ({commission.parrainage.filleul.email})
                                                            </span>
                                                        </div>
                                                    </div>

                                                    {/* Amounts */}
                                                    <div className="grid gap-4 md:grid-cols-3">
                                                        <div className="rounded-md bg-muted/50 p-3">
                                                            <p className="text-xs text-muted-foreground mb-1">
                                                                Paiement du
                                                                filleul
                                                            </p>
                                                            <p className="text-lg font-semibold">
                                                                {commission.original_payment_amount.toLocaleString()}{' '}
                                                                FCFA
                                                            </p>
                                                        </div>
                                                        <div className="rounded-md bg-muted/50 p-3">
                                                            <p className="text-xs text-muted-foreground mb-1">
                                                                Taux de
                                                                commission
                                                            </p>
                                                            <p className="text-lg font-semibold">
                                                                {
                                                                    commission.commission_rate
                                                                }
                                                                %
                                                            </p>
                                                        </div>
                                                        <div className="rounded-md bg-green-50 dark:bg-green-950 p-3">
                                                            <p className="text-xs text-green-600 dark:text-green-400 mb-1">
                                                                Votre commission
                                                            </p>
                                                            <p className="text-lg font-bold text-green-600 dark:text-green-400">
                                                                {commission.commission_amount.toLocaleString()}{' '}
                                                                FCFA
                                                            </p>
                                                        </div>
                                                    </div>

                                                    {/* Paid Date */}
                                                    {commission.status ===
                                                        'paid' &&
                                                        commission.paid_at && (
                                                            <div className="mt-3 flex items-center gap-2 text-sm text-muted-foreground">
                                                                <CheckCircle className="h-4 w-4 text-green-500" />
                                                                Payée le{' '}
                                                                {new Date(
                                                                    commission.paid_at
                                                                ).toLocaleDateString(
                                                                    'fr-FR',
                                                                    {
                                                                        year: 'numeric',
                                                                        month: 'long',
                                                                        day: 'numeric',
                                                                    }
                                                                )}
                                                            </div>
                                                        )}
                                                </div>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        ) : (
                            <div className="py-12 text-center">
                                <DollarSign className="mx-auto mb-4 h-12 w-12 text-muted-foreground" />
                                <p className="text-muted-foreground">
                                    Aucune commission pour le moment
                                </p>
                                <p className="mt-2 text-sm text-muted-foreground">
                                    Les commissions apparaîtront ici lorsque vos
                                    filleuls gagneront de l'argent
                                </p>
                            </div>
                        )}

                        {/* Pagination */}
                        {commissions.last_page > 1 && (
                            <div className="mt-6 flex items-center justify-between">
                                <p className="text-sm text-muted-foreground">
                                    Page {commissions.current_page} sur{' '}
                                    {commissions.last_page}
                                </p>
                                <div className="flex gap-2">
                                    <Link
                                        href={`/parrain/commissions?page=${commissions.current_page - 1}`}
                                        preserveState
                                    >
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            disabled={
                                                commissions.current_page === 1
                                            }
                                        >
                                            Précédent
                                        </Button>
                                    </Link>
                                    <Link
                                        href={`/parrain/commissions?page=${commissions.current_page + 1}`}
                                        preserveState
                                    >
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            disabled={
                                                commissions.current_page ===
                                                commissions.last_page
                                            }
                                        >
                                            Suivant
                                        </Button>
                                    </Link>
                                </div>
                            </div>
                        )}
                    </CardContent>
                </Card>

                {/* Info Box */}
                <Card>
                    <CardHeader>
                        <CardTitle>Comment fonctionnent les commissions ?</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-3">
                        <div>
                            <h4 className="mb-1 font-medium">
                                1. Vos filleuls gagnent de l'argent
                            </h4>
                            <p className="text-sm text-muted-foreground">
                                Lorsqu'un de vos filleuls complète une
                                collaboration et reçoit un paiement
                            </p>
                        </div>
                        <div>
                            <h4 className="mb-1 font-medium">
                                2. Commission automatique créée
                            </h4>
                            <p className="text-sm text-muted-foreground">
                                Le système calcule automatiquement votre
                                commission (10% par défaut)
                            </p>
                        </div>
                        <div>
                            <h4 className="mb-1 font-medium">
                                3. Validation et paiement
                            </h4>
                            <p className="text-sm text-muted-foreground">
                                Un administrateur valide et paie vos
                                commissions, qui sont ajoutées à votre solde
                            </p>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
