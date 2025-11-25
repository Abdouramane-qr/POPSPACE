import { Head, Link, usePage } from '@inertiajs/react';
import { useMemo, useState } from 'react';
import { type SharedData } from '@/types';

interface ParrainDashboardProps {
    user_status: string;
    stats: {
        total_filleuls: number;
        active_filleuls: number;
        total_commissions_earned: number;
        pending_commissions: number;
        paid_commissions: number;
        this_month_commissions: number;
    };
    masterCode: {
        code: string;
        current_uses: number;
    } | null;
    filleuls: {
        id: string;
        pseudonyme: string;
        email: string;
        total_earned: number;
        commission_generated: number;
        parrainee_at: string;
        status: string;
    }[];
}

export default function ParrainDashboard({ user_status, stats, masterCode, filleuls }: ParrainDashboardProps) {
    const { flash } = usePage<SharedData>().props;
    const [copyMessage, setCopyMessage] = useState<string | null>(null);
    const [filleulFilter, setFilleulFilter] = useState<'all' | 'active' | 'pending'>('all');
    const navItems = useMemo(
        () => [
            { id: 'overview', label: 'Aperçu', icon: '📊' },
            { id: 'codes', label: 'Codes POPP', icon: '🎟️' },
            { id: 'network', label: 'Réseau', icon: '👥' },
            { id: 'commissions', label: 'Commissions', icon: '💎' },
            { id: 'help', label: 'FAQ', icon: '💡' },
        ],
        []
    );

    const filteredFilleuls = useMemo(() => {
        if (filleulFilter === 'all') return filleuls;
        if (filleulFilter === 'active') return filleuls.filter((f) => f.status === 'active');
        if (filleulFilter === 'pending')
            return filleuls.filter((f) => f.status === 'pending' || f.status === 'inactive');
        return filleuls;
    }, [filleulFilter, filleuls]);

    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
    };

    const copyToClipboard = async (text: string) => {
        try {
            await navigator.clipboard.writeText(text);
            setCopyMessage('Code copié !');
            setTimeout(() => setCopyMessage(null), 2000);
        } catch (e) {
            setCopyMessage('Impossible de copier, sélectionnez le code et copiez-le manuellement.');
            setTimeout(() => setCopyMessage(null), 3000);
        }
    };

    return (
        <>
            <Head title="Dashboard POP PARRAIN" />

            <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-50">
                {/* Header */}
                <div className="bg-gradient-to-r from-[#217EFD] to-[#1a66d9] text-white shadow-lg">
                    <div className="container mx-auto px-4 py-6">
                        <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div className="flex items-center gap-3">
                                <div className="text-3xl">👑</div>
                                <div>
                                    <h1 className="text-2xl font-bold">POP PARRAIN Dashboard</h1>
                                    <p className="text-sm opacity-90">Gérez votre réseau d'influenceurs</p>
                                </div>
                            </div>
                            <div className="flex items-center gap-2">
                                <span className="rounded-full bg-white/20 px-3 py-1 text-sm font-semibold backdrop-blur">
                                    Espace POP Parrain
                                </span>
                                <span className="hidden text-sm opacity-80 sm:inline">
                                    Suivi des filleuls &amp; commissions
                                </span>
                            </div>
                            <Link
                                href="/logout"
                                method="post"
                                as="button"
                                className="rounded-xl bg-white/20 px-4 py-2 font-semibold transition hover:bg-white/30"
                            >
                                Déconnexion
                            </Link>
                        </div>
                    </div>
                </div>

                <div className="container mx-auto px-4 py-8">
                    {flash?.success && (
                        <div className="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800 shadow">
                            <p className="font-semibold">Succès</p>
                            <p className="text-sm opacity-90">{flash.success}</p>
                        </div>
                    )}

                    {user_status === 'pending' && (
                        <div className="mb-6 rounded-lg border-l-4 border-yellow-400 bg-yellow-50 p-4 text-yellow-800">
                            <p className="font-semibold">Compte en attente de validation</p>
                            <p className="text-sm opacity-90">
                                Votre espace POP Parrain est créé. Les fonctionnalités seront activées après validation
                                par l'équipe POPSPACE.
                            </p>
                        </div>
                    )}

                    <div className="flex flex-col gap-6 lg:flex-row">
                        <aside className="lg:w-72 flex-shrink-0">
                            <div className="sticky top-6 space-y-4">
                                <div className="rounded-2xl border-2 border-[#e2e8f0] bg-white p-5 shadow-lg">
                                    <p className="text-xs font-semibold uppercase tracking-wide text-[#217EFD]">
                                        Navigation
                                    </p>
                                    <div className="mt-3 space-y-2">
                                        {navItems.map((item) => (
                                            <a
                                                key={item.id}
                                                href={`#${item.id}`}
                                                className="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-[#F1F5F7] hover:text-[#217EFD]"
                                            >
                                                <span className="text-lg">{item.icon}</span>
                                                <span>{item.label}</span>
                                            </a>
                                        ))}
                                    </div>
                                </div>

                                <div className="rounded-2xl bg-gradient-to-br from-[#217EFD] to-[#1a66d9] p-5 text-white shadow-xl">
                                    <p className="text-xs uppercase tracking-wide opacity-80">
                                        Statut du compte
                                    </p>
                                    <p className="mt-2 text-xl font-bold">
                                        {user_status === 'pending' ? 'En validation' : 'Actif'}
                                    </p>
                                    <p className="mt-1 text-xs opacity-80">
                                        Accès complet au parrainage dès validation.
                                    </p>
                                    <div className="mt-3 grid grid-cols-2 gap-2 text-[11px]">
                                        <span className="rounded-lg bg-white/15 px-2 py-1 text-center">
                                            KYC validé
                                        </span>
                                        <span className="rounded-lg bg-white/15 px-2 py-1 text-center">
                                            Code POPP actif
                                        </span>
                                        <span className="rounded-lg bg-white/15 px-2 py-1 text-center">
                                            Paiement prêt
                                        </span>
                                        <span className="rounded-lg bg-white/15 px-2 py-1 text-center">
                                            Support prioritaire
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </aside>

                        <main className="flex-1 space-y-6">
                            {/* Code POPP Master */}
                            {masterCode && (
                                <section
                                    id="codes"
                                    className="rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-400 to-orange-400 p-6 text-white shadow-xl"
                                >
                                    <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                        <div>
                                            <div className="mb-1 text-sm font-semibold">🎟️ Votre Code POPP Master</div>
                                            <div className="text-3xl font-bold tracking-wider">{masterCode.code}</div>
                                            <div className="mt-2 text-sm opacity-90">
                                                Utilisations: {masterCode.current_uses} | Illimité
                                            </div>
                                            {copyMessage && (
                                                <div className="mt-2 rounded-lg bg-white/20 px-3 py-1 text-xs font-semibold text-white">
                                                    {copyMessage}
                                                </div>
                                            )}
                                        </div>
                                        <button
                                            className="rounded-xl bg-white/90 px-6 py-3 text-sm font-semibold text-amber-700 shadow hover:bg-white"
                                            onClick={() => copyToClipboard(masterCode.code)}
                                        >
                                            📋 Copier
                                        </button>
                                    </div>
                                </section>
                            )}

                            <section id="overview" className="grid grid-cols-1 gap-6 md:grid-cols-3">
                                <div className="rounded-2xl border-2 border-[#e2e8f0] bg-white p-6 shadow-lg">
                                    <div className="text-sm text-gray-600 mb-1">💰 Commissions Totales</div>
                                    <div className="text-3xl font-bold text-[#27ae60]">
                                        {formatCurrency(stats.total_commissions_earned)}
                                    </div>
                                    <div className="text-xs text-gray-500 mt-2">Depuis le début</div>
                                </div>

                                <div className="rounded-2xl border-2 border-[#e2e8f0] bg-white p-6 shadow-lg">
                                    <div className="text-sm text-gray-600 mb-1">⏳ En Attente</div>
                                    <div className="text-3xl font-bold text-[#f39c12]">
                                        {formatCurrency(stats.pending_commissions)}
                                    </div>
                                    <div className="text-xs text-gray-500 mt-2">À valider par admin</div>
                                </div>

                                <div className="rounded-2xl border-2 border-[#e2e8f0] bg-white p-6 shadow-lg">
                                    <div className="text-sm text-gray-600 mb-1">📅 Ce Mois</div>
                                    <div className="text-3xl font-bold text-[#217EFD]">
                                        {formatCurrency(stats.this_month_commissions)}
                                    </div>
                                    <div className="text-xs text-gray-500 mt-2">Mois en cours</div>
                                </div>
                            </section>

                            <section id="network" className="rounded-2xl bg-white p-6 shadow-lg">
                                <h2 className="text-xl font-bold mb-4 flex items-center gap-2">
                                    <span>👥</span> Mon Réseau
                                </h2>
                                <div className="grid grid-cols-1 gap-4 md:grid-cols-3">
                                    <div className="text-center p-4 rounded-2xl border border-[#e2e8f0] bg-blue-50">
                                        <div className="text-3xl font-bold text-[#217EFD]">{stats.total_filleuls}</div>
                                        <div className="text-sm text-gray-600 mt-1">Total Filleuls</div>
                                    </div>
                                    <div className="text-center p-4 rounded-2xl border border-[#e2e8f0] bg-green-50">
                                        <div className="text-3xl font-bold text-[#27ae60]">{stats.active_filleuls}</div>
                                        <div className="text-sm text-gray-600 mt-1">Actifs</div>
                                    </div>
                                    <div className="text-center p-4 rounded-2xl border border-[#e2e8f0] bg-amber-50">
                                        <div className="text-3xl font-bold text-[#f39c12]">
                                            {stats.total_filleuls - stats.active_filleuls}
                                        </div>
                                        <div className="text-sm text-gray-600 mt-1">En Attente</div>
                                    </div>
                                </div>
                                <div className="mt-6 rounded-2xl border border-[#e2e8f0] bg-[#F1F5F7] p-4">
                                    <div className="mb-3 flex items-center justify-between">
                                        <p className="text-sm font-semibold text-gray-800">Derniers filleuls</p>
                                        <div className="flex items-center gap-2 text-xs">
                                            <select
                                                className="rounded-lg border border-[#e2e8f0] bg-white px-2 py-1 text-xs font-semibold text-gray-700"
                                                value={filleulFilter}
                                                onChange={(e) =>
                                                    setFilleulFilter(e.target.value as 'all' | 'active' | 'pending')
                                                }
                                            >
                                                <option value="all">Tous</option>
                                                <option value="active">Actifs</option>
                                                <option value="pending">En attente/Inactifs</option>
                                            </select>
                                            <Link
                                                href="/parrain/filleuls"
                                                className="text-xs font-semibold text-[#217EFD] hover:underline"
                                            >
                                                Voir tout →
                                            </Link>
                                        </div>
                                    </div>
                                    {filteredFilleuls.length === 0 && (
                                        <p className="text-xs text-gray-600">Aucun filleul pour le moment.</p>
                                    )}
                                    {filteredFilleuls.length > 0 && (
                                        <div className="overflow-x-auto">
                                            <table className="min-w-full text-sm">
                                                <thead>
                                                    <tr className="text-left text-gray-600">
                                                        <th className="py-2 pr-3">Pseudonyme</th>
                                                        <th className="py-2 pr-3">Email</th>
                                                        <th className="py-2 pr-3">Statut</th>
                                                        <th className="py-2 pr-3">Gains</th>
                                                        <th className="py-2 pr-3">Commissions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {filteredFilleuls.map((f) => (
                                                        <tr key={f.id} className="border-t border-[#e2e8f0]">
                                                            <td className="py-2 pr-3 font-semibold text-gray-900">
                                                                {f.pseudonyme}
                                                            </td>
                                                            <td className="py-2 pr-3 text-gray-600">{f.email}</td>
                                                            <td className="py-2 pr-3">
                                                                <span
                                                                    className={`rounded-full px-3 py-1 text-xs font-semibold ${
                                                                        f.status === 'active'
                                                                            ? 'bg-green-50 text-green-700'
                                                                            : f.status === 'pending'
                                                                                ? 'bg-amber-50 text-amber-700'
                                                                                : 'bg-gray-100 text-gray-600'
                                                                    }`}
                                                                >
                                                                    {f.status}
                                                                </span>
                                                            </td>
                                                            <td className="py-2 pr-3 text-gray-800">
                                                                {formatCurrency(f.total_earned)}
                                                            </td>
                                                            <td className="py-2 pr-3 text-gray-800">
                                                                {formatCurrency(f.commission_generated)}
                                                            </td>
                                                        </tr>
                                                    ))}
                                                </tbody>
                                            </table>
                                        </div>
                                    )}
                                </div>
                            </section>

                            <section id="commissions" className="rounded-2xl bg-white p-6 shadow-lg">
                                <h2 className="text-xl font-bold mb-4 flex items-center gap-2">
                                    <span>💎</span> Détail des Commissions
                                </h2>
                                <div className="space-y-3">
                                    <div className="flex justify-between items-center p-3 rounded-2xl border border-[#e2e8f0] bg-green-50">
                                        <span className="font-semibold text-[#27ae60]">Payées</span>
                                        <span className="text-xl font-bold text-[#27ae60]">
                                            {formatCurrency(stats.paid_commissions)}
                                        </span>
                                    </div>
                                    <div className="flex justify-between items-center p-3 rounded-2xl border border-[#e2e8f0] bg-amber-50">
                                        <span className="font-semibold text-[#f39c12]">En Attente</span>
                                        <span className="text-xl font-bold text-[#f39c12]">
                                            {formatCurrency(stats.pending_commissions)}
                                        </span>
                                    </div>
                                    <div className="flex justify-between items-center p-3 rounded-2xl border-2 border-[#1a66d9] bg-blue-50">
                                        <span className="font-bold text-[#1a66d9]">TOTAL</span>
                                        <span className="text-2xl font-bold text-[#1a66d9]">
                                            {formatCurrency(stats.total_commissions_earned)}
                                        </span>
                                    </div>
                                </div>
                            </section>

                            <section
                                id="help"
                                className="rounded-2xl border border-[#e2e8f0] bg-white p-6 shadow-lg"
                            >
                                <h2 className="mb-3 flex items-center gap-2 text-xl font-bold text-gray-900">
                                    <span>💡</span> FAQ Express
                                </h2>
                                <div className="grid gap-3 md:grid-cols-3">
                                    <div className="rounded-2xl border border-[#e2e8f0] bg-[#F1F5F7] p-4">
                                        <p className="text-sm font-semibold text-gray-900">
                                            Booster mon réseau ?
                                        </p>
                                        <p className="mt-1 text-xs text-gray-600">
                                            Partagez votre code master, ciblez les profils actifs, et suivez les relances
                                            hebdomadaires.
                                        </p>
                                    </div>
                                    <div className="rounded-2xl border border-[#e2e8f0] bg-[#F1F5F7] p-4">
                                        <p className="text-sm font-semibold text-gray-900">
                                            Quand suis-je payé ?
                                        </p>
                                        <p className="mt-1 text-xs text-gray-600">
                                            Les commissions passent en “Payées” après validation admin ; les retraits suivent
                                            le cycle paiement.
                                        </p>
                                    </div>
                                    <div className="rounded-2xl border border-[#e2e8f0] bg-[#F1F5F7] p-4">
                                        <p className="text-sm font-semibold text-gray-900">Suivi des filleuls</p>
                                        <p className="mt-1 text-xs text-gray-600">
                                            Surveillez leur statut actif/en attente pour prioriser vos relances et maximiser
                                            vos commissions.
                                        </p>
                                    </div>
                                </div>
                            </section>
                        </main>
                    </div>
                </div>
            </div>
        </>
    );
}
