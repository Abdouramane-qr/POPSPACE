import { Head, Link, router } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Users, DollarSign, TrendingUp, Code, Sparkles, Copy, Share2, ExternalLink, CheckCircle, Clock } from 'lucide-react';
import { useState } from 'react';
import { LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer } from 'recharts';

interface ParrainStats {
    total_filleuls: number;
    active_filleuls: number;
    pending_filleuls: number;
    total_commissions_earned: number;
    pending_commissions: number;
    paid_commissions: number;
    this_month: {
        new_filleuls: number;
        commissions_earned: number;
    };
}

interface MasterCode {
    id: string;
    code: string;
    current_uses: number;
    is_master_code: boolean;
}

interface Filleul {
    id: string;
    pseudonyme: string;
    email: string;
    total_earned: number;
    commission_generated: number;
    parrainee_at: string;
}

interface RecentCommission {
    id: string;
    amount: number;
    filleul: string;
    status: string;
    created_at: string;
    paid_at: string | null;
}

interface RevenueChartDataPoint {
    date: string;
    total: number;
}

interface ParrainDashboardProps {
    stats: ParrainStats;
    masterCode: MasterCode | null;
    filleuls: Filleul[];
    recentCommissions: RecentCommission[];
    revenueChartData: RevenueChartDataPoint[];
}

export default function ParrainDashboard({ stats, masterCode, filleuls, recentCommissions, revenueChartData }: ParrainDashboardProps) {
    const [copied, setCopied] = useState(false);

    const copyToClipboard = (text: string) => {
        navigator.clipboard.writeText(text);
        setCopied(true);
        setTimeout(() => setCopied(false), 2000);
    };

    const shareCode = () => {
        if (masterCode && navigator.share) {
            navigator.share({
                title: 'Rejoignez POPSPACE',
                text: `Inscrivez-vous sur POPSPACE avec mon code POPP: ${masterCode.code}`,
                url: window.location.origin + '/register?code=' + masterCode.code,
            }).catch(() => {
                // Fallback to copy
                copyToClipboard(window.location.origin + '/register?code=' + masterCode.code);
            });
        } else if (masterCode) {
            copyToClipboard(window.location.origin + '/register?code=' + masterCode.code);
        }
    };

    const getStatusBadge = (status: string) => {
        switch (status) {
            case 'paid':
                return <Badge className="bg-[#27ae60] hover:bg-[#27ae60]"><CheckCircle className="mr-1 h-3 w-3" />Payé</Badge>;
            case 'pending':
                return <Badge variant="secondary"><Clock className="mr-1 h-3 w-3" />En attente</Badge>;
            default:
                return <Badge variant="outline">{status}</Badge>;
        }
    };
    return (
        <AppLayout>
            <Head title="Dashboard POP PARRAIN" />

            <div className="flex h-full flex-1 flex-col gap-6 p-6">
                {/* Header avec Branding POPSPACE */}
                <div className="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#217EFD] to-[#1a66d9] px-8 py-6 text-white shadow-[0_10px_30px_rgba(33,126,253,0.3)]">
                    <div className="relative z-10 flex items-center justify-between">
                        <div className="flex items-center gap-3">
                            <Sparkles className="h-8 w-8" />
                            <div>
                                <h1 className="text-3xl font-bold">Dashboard POP PARRAIN</h1>
                                <p className="opacity-90">
                                    Gérez votre réseau d'influenceurs
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Stats Cards avec Branding POPSPACE */}
                <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                    {/* Total Filleuls */}
                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1">
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Filleuls Actifs
                            </CardTitle>
                            <Users className="h-5 w-5 text-[#217EFD]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-[#217EFD]">{stats.active_filleuls}</div>
                            <p className="text-xs text-muted-foreground">
                                {stats.total_filleuls} total, {stats.pending_filleuls} en attente
                            </p>
                        </CardContent>
                    </Card>

                    {/* Gains Totaux */}
                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1">
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Gains Totaux
                            </CardTitle>
                            <DollarSign className="h-5 w-5 text-[#27ae60]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-[#27ae60]">
                                {stats.total_commissions_earned.toLocaleString()} FCFA
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Commissions sur vos filleuls
                            </p>
                        </CardContent>
                    </Card>

                    {/* En Attente */}
                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1">
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                En Attente
                            </CardTitle>
                            <Clock className="h-5 w-5 text-[#f39c12]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-[#f39c12]">
                                {stats.pending_commissions.toLocaleString()} FCFA
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Commissions à valider
                            </p>
                        </CardContent>
                    </Card>

                    {/* Payés */}
                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1">
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">
                                Payés
                            </CardTitle>
                            <CheckCircle className="h-5 w-5 text-[#27ae60]" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {stats.paid_commissions.toLocaleString()} FCFA
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Commissions reçues
                            </p>
                        </CardContent>
                    </Card>
                </div>

                {/* Code POPP Master */}
                {masterCode && (
                    <Card className="border-2 border-[#217EFD] shadow-[0_10px_30px_rgba(33,126,253,0.2)]">
                        <CardHeader>
                            <div className="flex items-center justify-between">
                                <div>
                                    <CardTitle className="flex items-center gap-2">
                                        <Code className="h-5 w-5 text-[#217EFD]" />
                                        Votre Code POPP Master
                                    </CardTitle>
                                    <CardDescription>
                                        Code unique réutilisable à l'infini pour recruter des influenceurs
                                    </CardDescription>
                                </div>
                                <Badge className="bg-[#217EFD] hover:bg-[#217EFD]">
                                    {masterCode.current_uses} utilisations
                                </Badge>
                            </div>
                        </CardHeader>
                        <CardContent>
                            <div className="flex items-center gap-3">
                                <div className="flex-1 rounded-lg bg-[rgba(33,126,253,0.1)] p-4">
                                    <p className="text-3xl font-bold text-[#217EFD] tracking-wider">
                                        {masterCode.code}
                                    </p>
                                </div>
                                <Button
                                    onClick={() => copyToClipboard(masterCode.code)}
                                    className="rounded-2xl bg-[#217EFD] hover:bg-[#1a66d9]"
                                    size="lg"
                                >
                                    {copied ? (
                                        <>
                                            <CheckCircle className="mr-2 h-4 w-4" />
                                            Copié!
                                        </>
                                    ) : (
                                        <>
                                            <Copy className="mr-2 h-4 w-4" />
                                            Copier
                                        </>
                                    )}
                                </Button>
                                <Button
                                    onClick={shareCode}
                                    variant="outline"
                                    className="rounded-2xl border-2 border-[#217EFD] text-[#217EFD] hover:bg-[rgba(33,126,253,0.1)]"
                                    size="lg"
                                >
                                    <Share2 className="mr-2 h-4 w-4" />
                                    Partager
                                </Button>
                            </div>
                        </CardContent>
                    </Card>
                )}

                {/* Filleuls & Commissions Grid */}
                <div className="grid gap-4 md:grid-cols-2">
                    {/* Recent Filleuls */}
                    <Card>
                        <CardHeader>
                            <div className="flex items-center justify-between">
                                <div>
                                    <CardTitle>Filleuls Récents</CardTitle>
                                    <CardDescription>
                                        Top 5 derniers influenceurs recrutés
                                    </CardDescription>
                                </div>
                                <Link href="/parrain/filleuls">
                                    <Button variant="ghost" size="sm" className="text-[#217EFD]">
                                        Voir tout
                                        <ExternalLink className="ml-2 h-3 w-3" />
                                    </Button>
                                </Link>
                            </div>
                        </CardHeader>
                        <CardContent>
                            {filleuls && filleuls.length > 0 ? (
                                <div className="space-y-4">
                                    {filleuls.map((filleul) => (
                                        <div
                                            key={filleul.id}
                                            className="flex items-center justify-between border-b pb-3 last:border-0"
                                        >
                                            <div className="flex-1">
                                                <p className="font-medium">{filleul.pseudonyme}</p>
                                                <p className="text-xs text-muted-foreground">
                                                    {filleul.email}
                                                </p>
                                                <p className="text-xs text-[#27ae60] font-medium mt-1">
                                                    Commission générée: {filleul.commission_generated.toLocaleString()} FCFA
                                                </p>
                                            </div>
                                            <div className="text-right">
                                                <p className="text-sm font-medium">
                                                    {filleul.total_earned.toLocaleString()} FCFA
                                                </p>
                                                <p className="text-xs text-muted-foreground">
                                                    Gains total
                                                </p>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <p className="text-center text-muted-foreground py-8">
                                    Aucun filleul pour le moment. Partagez votre code POPP!
                                </p>
                            )}
                        </CardContent>
                    </Card>

                    {/* Recent Commissions */}
                    <Card>
                        <CardHeader>
                            <div className="flex items-center justify-between">
                                <div>
                                    <CardTitle>Commissions Récentes</CardTitle>
                                    <CardDescription>
                                        Top 5 dernières commissions
                                    </CardDescription>
                                </div>
                                <Link href="/parrain/commissions">
                                    <Button variant="ghost" size="sm" className="text-[#217EFD]">
                                        Voir tout
                                        <ExternalLink className="ml-2 h-3 w-3" />
                                    </Button>
                                </Link>
                            </div>
                        </CardHeader>
                        <CardContent>
                            {recentCommissions && recentCommissions.length > 0 ? (
                                <div className="space-y-4">
                                    {recentCommissions.map((commission) => (
                                        <div
                                            key={commission.id}
                                            className="flex items-center justify-between border-b pb-3 last:border-0"
                                        >
                                            <div className="flex-1">
                                                <p className="font-medium text-[#27ae60]">
                                                    +{commission.amount.toLocaleString()} FCFA
                                                </p>
                                                <p className="text-xs text-muted-foreground">
                                                    De {commission.filleul}
                                                </p>
                                                <p className="text-xs text-muted-foreground">
                                                    {new Date(commission.created_at).toLocaleDateString('fr-FR')}
                                                </p>
                                            </div>
                                            <div>
                                                {getStatusBadge(commission.status)}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <p className="text-center text-muted-foreground py-8">
                                    Aucune commission pour le moment.
                                </p>
                            )}
                        </CardContent>
                    </Card>
                </div>

                {/* Revenue Chart - 30 derniers jours */}
                <Card>
                    <CardHeader>
                        <CardTitle className="flex items-center gap-2">
                            <TrendingUp className="h-5 w-5 text-[#217EFD]" />
                            Graphique des Revenus
                        </CardTitle>
                        <CardDescription>
                            Évolution de vos commissions sur les 30 derniers jours
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        {revenueChartData && revenueChartData.length > 0 ? (
                            <ResponsiveContainer width="100%" height={300}>
                                <LineChart data={revenueChartData}>
                                    <CartesianGrid strokeDasharray="3 3" stroke="#e5e7eb" />
                                    <XAxis
                                        dataKey="date"
                                        tick={{ fontSize: 12 }}
                                        tickFormatter={(value) => new Date(value).toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit' })}
                                    />
                                    <YAxis
                                        tick={{ fontSize: 12 }}
                                        tickFormatter={(value) => `${value.toLocaleString()} FCFA`}
                                    />
                                    <Tooltip
                                        formatter={(value: number) => [`${value.toLocaleString()} FCFA`, 'Commissions']}
                                        labelFormatter={(label) => new Date(label).toLocaleDateString('fr-FR', {
                                            weekday: 'long',
                                            day: 'numeric',
                                            month: 'long'
                                        })}
                                        contentStyle={{
                                            backgroundColor: 'white',
                                            border: '1px solid #e5e7eb',
                                            borderRadius: '8px',
                                            padding: '12px'
                                        }}
                                    />
                                    <Line
                                        type="monotone"
                                        dataKey="total"
                                        stroke="#217EFD"
                                        strokeWidth={3}
                                        dot={{ fill: '#217EFD', r: 4 }}
                                        activeDot={{ r: 6, fill: '#1a66d9' }}
                                    />
                                </LineChart>
                            </ResponsiveContainer>
                        ) : (
                            <div className="flex h-[300px] items-center justify-center text-gray-500">
                                <div className="text-center">
                                    <TrendingUp className="mx-auto h-12 w-12 text-gray-300 mb-3" />
                                    <p>Aucune commission sur les 30 derniers jours</p>
                                    <p className="text-sm mt-1">Vos revenus apparaîtront ici dès que vous gagnerez vos premières commissions</p>
                                </div>
                            </div>
                        )}
                    </CardContent>
                </Card>

                {/* Quick Actions & Guide */}
                <div className="grid gap-4 md:grid-cols-2">
                    <Card className="border-2 border-transparent transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)]">
                        <CardHeader>
                            <CardTitle>Actions Rapides</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-2">
                            <Link href="/parrain/filleuls">
                                <Button variant="outline" className="w-full justify-start rounded-2xl border-2 hover:border-[#217EFD] hover:bg-[rgba(33,126,253,0.1)]">
                                    <Users className="mr-2 h-4 w-4" />
                                    Voir tous mes filleuls
                                </Button>
                            </Link>
                            <Link href="/parrain/commissions">
                                <Button variant="outline" className="w-full justify-start rounded-2xl border-2 hover:border-[#217EFD] hover:bg-[rgba(33,126,253,0.1)]">
                                    <DollarSign className="mr-2 h-4 w-4" />
                                    Historique des commissions
                                </Button>
                            </Link>
                            <Button
                                variant="outline"
                                className="w-full justify-start rounded-2xl border-2 hover:border-[#217EFD] hover:bg-[rgba(33,126,253,0.1)]"
                                onClick={() => masterCode && copyToClipboard(masterCode.code)}
                            >
                                <Code className="mr-2 h-4 w-4" />
                                Copier mon code POPP
                            </Button>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Guide Parrain</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-3">
                            <div>
                                <h4 className="font-medium mb-1">1. Partagez votre code POPP</h4>
                                <p className="text-sm text-muted-foreground">
                                    Utilisez le code unique ci-dessus pour recruter des influenceurs
                                </p>
                            </div>
                            <div>
                                <h4 className="font-medium mb-1">2. Recrutez des créateurs</h4>
                                <p className="text-sm text-muted-foreground">
                                    Partagez votre code avec des créateurs de contenu talentueux
                                </p>
                            </div>
                            <div>
                                <h4 className="font-medium mb-1">3. Gagnez 10% automatiquement</h4>
                                <p className="text-sm text-muted-foreground">
                                    Recevez une commission sur chaque gain de vos filleuls
                                </p>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AppLayout>
    );
}
