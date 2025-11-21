import { Head, Link } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Users, Mail, MapPin, Calendar, CheckCircle, XCircle, Clock, Sparkles } from 'lucide-react';

interface Filleul {
    id: string;
    filleul_id: string;
    status: string;
    parrainee_at: string;
    commission_rate: number;
    total_earned_by_filleul: number;
    total_commission_earned: number;
    filleul: {
        id: string;
        email: string;
        pseudonyme: string;
        status: string;
        created_at: string;
        profile?: {
            nom: string;
            prenoms: string;
            pays: string;
            ville?: string;
        };
    };
}

interface FilleulsProps {
    filleuls: {
        data: Filleul[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
}

const statusConfig = {
    active: {
        label: 'Actif',
        variant: 'default' as const,
        icon: CheckCircle,
        color: 'text-green-500',
    },
    inactive: {
        label: 'Inactif',
        variant: 'secondary' as const,
        icon: XCircle,
        color: 'text-gray-500',
    },
    suspended: {
        label: 'Suspendu',
        variant: 'destructive' as const,
        icon: XCircle,
        color: 'text-red-500',
    },
    pending: {
        label: 'En attente',
        variant: 'outline' as const,
        icon: Clock,
        color: 'text-yellow-500',
    },
};

export default function Filleuls({ filleuls }: FilleulsProps) {
    const totalCommissionsEarned = filleuls.data.reduce(
        (sum, f) => sum + f.total_commission_earned,
        0
    );
    const activeFilleuls = filleuls.data.filter((f) => f.status === 'active').length;

    return (
        <AppLayout>
            <Head title="Mes Filleuls" />

            <div className="flex h-full flex-1 flex-col gap-6 p-6">
                {/* Header avec Branding POPSPACE */}
                <div className="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#217EFD] to-[#1a66d9] px-8 py-6 text-white shadow-[0_10px_30px_rgba(33,126,253,0.3)]">
                    <div className="relative z-10 flex items-center justify-between">
                        <div className="flex items-center gap-3">
                            <Users className="h-8 w-8" />
                            <div>
                                <h1 className="text-3xl font-bold">Mes Filleuls</h1>
                                <p className="opacity-90">
                                    Gérez votre réseau d'influenceurs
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
                                Total Filleuls
                            </CardTitle>
                            <Users className="h-5 w-5 text-[#217EFD]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-[#217EFD]">
                                {filleuls.total}
                            </div>
                            <p className="text-xs text-muted-foreground">
                                {activeFilleuls} actifs
                            </p>
                        </CardContent>
                    </Card>

                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1">
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Commissions Gagnées
                            </CardTitle>
                            <CheckCircle className="h-5 w-5 text-[#27ae60]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-[#27ae60]">
                                {totalCommissionsEarned.toLocaleString()} FCFA
                            </div>
                            <p className="text-xs text-muted-foreground">
                                De vos filleuls
                            </p>
                        </CardContent>
                    </Card>

                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1">
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Taux de Commission
                            </CardTitle>
                            <CheckCircle className="h-5 w-5 text-[#217EFD]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {filleuls.data[0]?.commission_rate || 10}%
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Sur tous les gains
                            </p>
                        </CardContent>
                    </Card>
                </div>

                {/* Filleuls List */}
                <Card>
                    <CardHeader>
                        <CardTitle>Liste des Filleuls</CardTitle>
                        <CardDescription>
                            {filleuls.total} influenceur
                            {filleuls.total > 1 ? 's' : ''} dans votre réseau
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        {filleuls.data.length > 0 ? (
                            <div className="space-y-4">
                                {filleuls.data.map((filleul) => {
                                    const StatusIcon =
                                        statusConfig[
                                            filleul.status as keyof typeof statusConfig
                                        ]?.icon || Clock;
                                    const statusInfo =
                                        statusConfig[
                                            filleul.status as keyof typeof statusConfig
                                        ];

                                    return (
                                        <div
                                            key={filleul.id}
                                            className="rounded-lg border p-4 hover:bg-accent transition-colors"
                                        >
                                            <div className="flex items-start justify-between">
                                                <div className="flex-1">
                                                    {/* Header */}
                                                    <div className="mb-2 flex items-center gap-3">
                                                        <h3 className="text-lg font-semibold">
                                                            {filleul.filleul
                                                                .pseudonyme}
                                                        </h3>
                                                        <Badge
                                                            variant={
                                                                statusInfo?.variant
                                                            }
                                                        >
                                                            <StatusIcon className="mr-1 h-3 w-3" />
                                                            {statusInfo?.label ||
                                                                filleul.status}
                                                        </Badge>
                                                        {filleul.filleul
                                                            .status ===
                                                            'pending' && (
                                                            <Badge variant="outline">
                                                                <Clock className="mr-1 h-3 w-3" />
                                                                Compte en
                                                                attente
                                                            </Badge>
                                                        )}
                                                    </div>

                                                    {/* Info */}
                                                    <div className="grid gap-2 md:grid-cols-2">
                                                        {filleul.filleul
                                                            .profile && (
                                                            <div className="flex items-center gap-2 text-sm text-muted-foreground">
                                                                <Users className="h-4 w-4" />
                                                                {
                                                                    filleul
                                                                        .filleul
                                                                        .profile
                                                                        .prenoms
                                                                }{' '}
                                                                {
                                                                    filleul
                                                                        .filleul
                                                                        .profile
                                                                        .nom
                                                                }
                                                            </div>
                                                        )}
                                                        <div className="flex items-center gap-2 text-sm text-muted-foreground">
                                                            <Mail className="h-4 w-4" />
                                                            {
                                                                filleul.filleul
                                                                    .email
                                                            }
                                                        </div>
                                                        {filleul.filleul
                                                            .profile?.pays && (
                                                            <div className="flex items-center gap-2 text-sm text-muted-foreground">
                                                                <MapPin className="h-4 w-4" />
                                                                {
                                                                    filleul
                                                                        .filleul
                                                                        .profile
                                                                        .pays
                                                                }
                                                                {filleul.filleul
                                                                    .profile
                                                                    .ville &&
                                                                    `, ${filleul.filleul.profile.ville}`}
                                                            </div>
                                                        )}
                                                        <div className="flex items-center gap-2 text-sm text-muted-foreground">
                                                            <Calendar className="h-4 w-4" />
                                                            Parrainé le{' '}
                                                            {new Date(
                                                                filleul.parrainee_at
                                                            ).toLocaleDateString(
                                                                'fr-FR'
                                                            )}
                                                        </div>
                                                    </div>

                                                    {/* Stats */}
                                                    <div className="mt-3 flex gap-6 border-t pt-3">
                                                        <div>
                                                            <p className="text-xs text-muted-foreground">
                                                                Gains du filleul
                                                            </p>
                                                            <p className="font-semibold text-green-600">
                                                                {filleul.total_earned_by_filleul.toLocaleString()}{' '}
                                                                FCFA
                                                            </p>
                                                        </div>
                                                        <div>
                                                            <p className="text-xs text-muted-foreground">
                                                                Vos commissions
                                                            </p>
                                                            <p className="font-semibold text-blue-600">
                                                                {filleul.total_commission_earned.toLocaleString()}{' '}
                                                                FCFA
                                                            </p>
                                                        </div>
                                                        <div>
                                                            <p className="text-xs text-muted-foreground">
                                                                Taux
                                                            </p>
                                                            <p className="font-semibold">
                                                                {
                                                                    filleul.commission_rate
                                                                }
                                                                %
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        ) : (
                            <div className="py-12 text-center">
                                <Users className="mx-auto mb-4 h-12 w-12 text-muted-foreground" />
                                <p className="text-muted-foreground">
                                    Aucun filleul pour le moment
                                </p>
                                <p className="mt-2 text-sm text-muted-foreground">
                                    Générez un code POPP pour commencer à
                                    recruter des influenceurs
                                </p>
                            </div>
                        )}

                        {/* Pagination */}
                        {filleuls.last_page > 1 && (
                            <div className="mt-6 flex items-center justify-between">
                                <p className="text-sm text-muted-foreground">
                                    Page {filleuls.current_page} sur{' '}
                                    {filleuls.last_page}
                                </p>
                                <div className="flex gap-2">
                                    <Link
                                        href={`/parrain/filleuls?page=${filleuls.current_page - 1}`}
                                        preserveState
                                    >
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            disabled={
                                                filleuls.current_page === 1
                                            }
                                        >
                                            Précédent
                                        </Button>
                                    </Link>
                                    <Link
                                        href={`/parrain/filleuls?page=${filleuls.current_page + 1}`}
                                        preserveState
                                    >
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            disabled={
                                                filleuls.current_page ===
                                                filleuls.last_page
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
            </div>
        </AppLayout>
    );
}
