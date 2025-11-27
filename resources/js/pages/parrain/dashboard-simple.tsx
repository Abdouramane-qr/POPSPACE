import { Head, Link, usePage } from '@inertiajs/react';
import { useEffect, useMemo, useState } from 'react';
import { type SharedData } from '@/types';
import { useForm } from '@inertiajs/react';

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
    withdrawals: {
        id: string;
        amount_requested: number;
        status: string;
        recipient_phone: string;
        method?: string | null;
        created_at: string;
        reviewed_at?: string | null;
    }[];
    payments: {
        id: string;
        amount: number;
        status: string;
        method: string | null;
        recipient_phone: string | null;
        transaction_id: string | null;
        created_at: string;
    }[];
}

export default function ParrainDashboard({
    user_status,
    stats,
    masterCode,
    filleuls,
    withdrawals,
    payments,
}: ParrainDashboardProps) {
    const { flash } = usePage<SharedData>().props;
    const [copyMessage, setCopyMessage] = useState<string | null>(null);
    const [filleulFilter, setFilleulFilter] = useState<
        'all' | 'active' | 'pending_or_inactive' | 'suspended_or_rejected'
    >('all');
    const [sortKey, setSortKey] = useState<'recent' | 'oldest' | 'gains' | 'commissions'>('recent');
    const [currentPage, setCurrentPage] = useState(1);
    const pageSize = 5;
    const withdrawalForm = useForm({
        amount: '',
        phone: '',
        method: 'orange_money',
    });
    const statusBadge = (status: string) => {
        switch (status) {
            case 'paid':
            case 'completed':
                return { label: 'Payé', classes: 'bg-green-50 text-green-700' };
            case 'processing':
                return { label: 'En cours', classes: 'bg-blue-50 text-blue-700' };
            case 'pending':
                return { label: 'En attente', classes: 'bg-amber-50 text-amber-700' };
            case 'rejected':
            case 'failed':
                return { label: 'Échoué', classes: 'bg-red-50 text-red-700' };
            default:
                return { label: status, classes: 'bg-gray-100 text-gray-700' };
        }
    };

    const methodDisplay = (method?: string | null) => {
        switch (method) {
            case 'orange_money':
                return { label: 'Orange Money', badge: 'OM', classes: 'bg-[#f60] text-white' };
            case 'moov_money':
                return { label: 'Moov Money', badge: 'MV', classes: 'bg-[#005baa] text-white' };
            case 'wave':
                return { label: 'Wave', badge: 'WV', classes: 'bg-[#0095ff] text-white' };
            case 'coris_money':
                return { label: 'Coris Money', badge: 'CR', classes: 'bg-[#1f3c88] text-white' };
            default:
                return { label: '—', badge: '??', classes: 'bg-gray-200 text-gray-700' };
        }
    };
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
        if (filleulFilter === 'pending_or_inactive')
            return filleuls.filter((f) => f.status === 'pending' || f.status === 'inactive');
        if (filleulFilter === 'suspended_or_rejected')
            return filleuls.filter((f) => f.status === 'suspended' || f.status === 'rejected');
        return filleuls;
    }, [filleulFilter, filleuls]);

    const sortedFilleuls = useMemo(() => {
        const getDate = (value: string) => (value ? new Date(value).getTime() : 0);
        return [...filteredFilleuls].sort((a, b) => {
            switch (sortKey) {
                case 'recent':
                    return getDate(b.parrainee_at) - getDate(a.parrainee_at);
                case 'oldest':
                    return getDate(a.parrainee_at) - getDate(b.parrainee_at);
                case 'gains':
                    return b.total_earned - a.total_earned;
                case 'commissions':
                    return b.commission_generated - a.commission_generated;
                default:
                    return 0;
            }
        });
    }, [filteredFilleuls, sortKey]);

    useEffect(() => {
        setCurrentPage(1);
    }, [filleulFilter, sortKey]);

    const totalPages = useMemo(() => Math.max(1, Math.ceil(sortedFilleuls.length / pageSize)), [sortedFilleuls.length]);
    const paginatedFilleuls = useMemo(
        () => sortedFilleuls.slice((currentPage - 1) * pageSize, currentPage * pageSize),
        [sortedFilleuls, currentPage, pageSize]
    );

    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
    };

    const formatDate = (isoDate: string) => {
        if (!isoDate) return '—';
        return new Intl.DateTimeFormat('fr-FR', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        }).format(new Date(isoDate));
    };

    const statusDisplay = (status: string) => {
        switch (status) {
            case 'active':
                return { label: 'Actif', classes: 'bg-green-50 text-green-700' };
            case 'pending':
                return { label: 'En attente', classes: 'bg-amber-50 text-amber-700' };
            case 'inactive':
                return { label: 'Inactif', classes: 'bg-gray-100 text-gray-600' };
            case 'suspended':
                return { label: 'Suspendu', classes: 'bg-red-50 text-red-700' };
            case 'rejected':
                return { label: 'Rejeté', classes: 'bg-red-50 text-red-700' };
            default:
                return { label: status, classes: 'bg-gray-100 text-gray-600' };
        }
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

                            <section id="withdrawal" className="rounded-2xl border border-[#e2e8f0] bg-white p-6 shadow-lg">
                                <h2 className="mb-4 flex items-center gap-2 text-xl font-bold text-gray-900">
                                    <span>💸</span> Retirer mes gains
                                </h2>
                                {flash?.success && (
                                    <div className="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                                        {flash.success}
                                    </div>
                                )}
                                {flash?.error && (
                                    <div className="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                                        {flash.error}
                                    </div>
                                )}
                                <form
                                    className="grid gap-4 md:grid-cols-2"
                                    onSubmit={(e) => {
                                        e.preventDefault();
                                        withdrawalForm.post('/withdrawals', {
                                            preserveScroll: true,
                                            onSuccess: () => withdrawalForm.reset(),
                                        });
                                    }}
                                >
                                    <div>
                                        <label className="text-sm font-semibold text-gray-700">Montant (FCFA)</label>
                                        <input
                                            type="number"
                                            min={5000}
                                            className="mt-1 w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-[#217EFD] focus:ring-2 focus:ring-[#217EFD]/20"
                                            placeholder="Min. 5000"
                                            value={withdrawalForm.data.amount}
                                            onChange={(e) => withdrawalForm.setData('amount', e.target.value)}
                                        />
                                        {withdrawalForm.errors.amount && (
                                            <p className="mt-1 text-xs text-red-600">{withdrawalForm.errors.amount}</p>
                                        )}
                                    </div>
                                    <div>
                                        <label className="text-sm font-semibold text-gray-700">Téléphone Mobile Money</label>
                                        <input
                                            type="tel"
                                            className="mt-1 w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-[#217EFD] focus:ring-2 focus:ring-[#217EFD]/20"
                                            placeholder="+226 ..."
                                            value={withdrawalForm.data.phone}
                                            onChange={(e) => withdrawalForm.setData('phone', e.target.value)}
                                        />
                                        {withdrawalForm.errors.phone && (
                                            <p className="mt-1 text-xs text-red-600">{withdrawalForm.errors.phone}</p>
                                        )}
                                    </div>
                                    <div>
                                        <label className="text-sm font-semibold text-gray-700">Opérateur</label>
                                        <select
                                            className="mt-1 w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-[#217EFD] focus:ring-2 focus:ring-[#217EFD]/20"
                                            value={withdrawalForm.data.method}
                                            onChange={(e) =>
                                                withdrawalForm.setData(
                                                    'method',
                                                    e.target.value as 'orange_money' | 'moov_money' | 'wave' | 'coris_money'
                                                )
                                            }
                                        >
                                            <option value="orange_money">Orange Money</option>
                                            <option value="moov_money">Moov Money</option>
                                            <option value="wave">Wave</option>
                                            <option value="coris_money">Coris Money</option>
                                        </select>
                                        {withdrawalForm.errors.method && (
                                            <p className="mt-1 text-xs text-red-600">{withdrawalForm.errors.method}</p>
                                        )}
                                    </div>
                                    <div className="md:col-span-2 flex items-center gap-3">
                                        <button
                                            type="submit"
                                            disabled={withdrawalForm.processing}
                                            className="rounded-xl bg-[#217EFD] px-5 py-2 text-sm font-semibold text-white hover:bg-[#1a66d9] disabled:opacity-60"
                                        >
                                            Envoyer la demande
                                        </button>
                                        <p className="text-xs text-gray-500">
                                            Minimum 5000 FCFA. Transfert Mobile Money après validation.
                                        </p>
                                    </div>
                                </form>
                            </section>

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
                                        <div className="flex items-center gap-3 text-xs">
                                            <span className="text-gray-600">
                                                {filteredFilleuls.length} affiché{filteredFilleuls.length > 1 ? 's' : ''}
                                            </span>
                                            <div className="flex flex-wrap items-center gap-2">
                                                <select
                                                    className="rounded-lg border border-[#e2e8f0] bg-white px-2 py-1 text-xs font-semibold text-gray-700"
                                                    value={filleulFilter}
                                                    onChange={(e) =>
                                                        setFilleulFilter(
                                                            e.target.value as
                                                                | 'all'
                                                                | 'active'
                                                                | 'pending_or_inactive'
                                                                | 'suspended_or_rejected'
                                                        )
                                                    }
                                                >
                                                    <option value="all">Tous</option>
                                                    <option value="active">Actifs</option>
                                                    <option value="pending_or_inactive">En attente / Inactifs</option>
                                                    <option value="suspended_or_rejected">Suspendus / Rejetés</option>
                                                </select>
                                                <select
                                                    className="rounded-lg border border-[#e2e8f0] bg-white px-2 py-1 text-xs font-semibold text-gray-700"
                                                    value={sortKey}
                                                    onChange={(e) =>
                                                        setSortKey(
                                                            e.target.value as 'recent' | 'oldest' | 'gains' | 'commissions'
                                                        )
                                                    }
                                                >
                                                    <option value="recent">Tri: plus récents</option>
                                                    <option value="oldest">Tri: plus anciens</option>
                                                    <option value="gains">Tri: gains</option>
                                                    <option value="commissions">Tri: commissions</option>
                                                </select>
                                            </div>
                                            <div className="flex items-center gap-1 text-xs text-gray-700">
                                                <button
                                                    className="rounded-lg border border-[#e2e8f0] bg-white px-2 py-1 font-semibold disabled:opacity-50"
                                                    onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
                                                    disabled={currentPage === 1}
                                                >
                                                    ←
                                                </button>
                                                <span className="px-2">
                                                    Page {currentPage}/{totalPages}
                                                </span>
                                                <button
                                                    className="rounded-lg border border-[#e2e8f0] bg-white px-2 py-1 font-semibold disabled:opacity-50"
                                                    onClick={() => setCurrentPage((p) => Math.min(totalPages, p + 1))}
                                                    disabled={currentPage === totalPages}
                                                >
                                                    →
                                                </button>
                                            </div>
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
                                        <div className="space-y-3">
                                            <div className="text-[11px] text-gray-600">
                                                <span className="mr-3 inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-1 text-green-700">
                                                    ● Actif
                                                </span>
                                                <span className="mr-3 inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-1 text-amber-700">
                                                    ● En attente
                                                </span>
                                                <span className="mr-3 inline-flex items-center gap-1 rounded-full bg-gray-100 px-2 py-1 text-gray-700">
                                                    ● Inactif
                                                </span>
                                                <span className="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-1 text-red-700">
                                                    ● Suspendu/Rejeté
                                                </span>
                                            </div>
                                            <div className="overflow-x-auto">
                                                <table className="min-w-full text-sm">
                                                    <thead>
                                                        <tr className="text-left text-gray-600">
                                                            <th className="py-2 pr-3">Pseudonyme</th>
                                                            <th className="py-2 pr-3">Email</th>
                                                            <th className="py-2 pr-3">Statut</th>
                                                            <th className="py-2 pr-3">Inscription</th>
                                                            <th className="py-2 pr-3">Gains</th>
                                                            <th className="py-2 pr-3">Commissions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    {paginatedFilleuls.map((f) => (
                                                            <tr key={f.id} className="border-t border-[#e2e8f0]">
                                                                <td className="py-2 pr-3 font-semibold text-gray-900">
                                                                    {f.pseudonyme}
                                                                </td>
                                                                <td className="py-2 pr-3 text-gray-600">{f.email}</td>
                                                                <td className="py-2 pr-3">
                                                                    <span
                                                                        className={`rounded-full px-3 py-1 text-xs font-semibold ${statusDisplay(f.status).classes}`}
                                                                    >
                                                                        {statusDisplay(f.status).label}
                                                                    </span>
                                                                </td>
                                                                <td className="py-2 pr-3 text-gray-600">
                                                                    {formatDate(f.parrainee_at)}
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

                            <section id="withdrawals-history" className="rounded-2xl bg-white p-6 shadow-lg">
                                <h2 className="mb-3 flex items-center gap-2 text-xl font-bold text-gray-900">
                                    <span>📜</span> Historique retraits
                                </h2>
                                <div className="overflow-x-auto">
                                    <table className="min-w-full text-sm">
                                        <thead>
                                            <tr className="text-left text-gray-600">
                                                <th className="py-2 pr-3">Montant</th>
                                                <th className="py-2 pr-3">Téléphone</th>
                                                <th className="py-2 pr-3">Opérateur</th>
                                                <th className="py-2 pr-3">Statut</th>
                                                <th className="py-2 pr-3">Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {withdrawals.map((w) => (
                                                <tr key={w.id} className="border-t border-[#e2e8f0]">
                                                    <td className="py-2 pr-3 font-semibold text-gray-900">
                                                        {formatCurrency(w.amount_requested)}
                                                    </td>
                                                    <td className="py-2 pr-3 text-gray-600">{w.recipient_phone}</td>
                                                    <td className="py-2 pr-3 text-gray-700">
                                                        <span
                                                            className={`inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold ${methodDisplay(w.method).classes}`}
                                                        >
                                                            <span className="rounded-full bg-white/20 px-2 py-0.5 text-[10px]">
                                                                {methodDisplay(w.method).badge}
                                                            </span>
                                                            {methodDisplay(w.method).label}
                                                        </span>
                                                    </td>
                                                    <td className="py-2 pr-3">
                                                        <span
                                                            className={`rounded-full px-3 py-1 text-xs font-semibold ${statusBadge(w.status).classes}`}
                                                        >
                                                            {statusBadge(w.status).label}
                                                        </span>
                                                    </td>
                                                    <td className="py-2 pr-3 text-gray-600">
                                                        {formatDate(w.created_at)}
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                    {withdrawals.length === 0 && (
                                        <p className="mt-2 text-xs text-gray-600">Aucun retrait pour le moment.</p>
                                    )}
                                </div>
                            </section>

                            <section id="payments-history" className="rounded-2xl bg-white p-6 shadow-lg">
                                <h2 className="mb-3 flex items-center gap-2 text-xl font-bold text-gray-900">
                                    <span>🧾</span> Paiements Mobile Money
                                </h2>
                                <div className="overflow-x-auto">
                                    <table className="min-w-full text-sm">
                                        <thead>
                                            <tr className="text-left text-gray-600">
                                                <th className="py-2 pr-3">Montant</th>
                                                <th className="py-2 pr-3">Méthode</th>
                                                <th className="py-2 pr-3">Téléphone</th>
                                                <th className="py-2 pr-3">Statut</th>
                                                <th className="py-2 pr-3">Réf</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {payments.map((p) => (
                                                <tr key={p.id} className="border-t border-[#e2e8f0]">
                                                    <td className="py-2 pr-3 font-semibold text-gray-900">
                                                        {formatCurrency(p.amount)}
                                                    </td>
                                                    <td className="py-2 pr-3 text-gray-700">
                                                        <span
                                                            className={`inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold ${methodDisplay(p.method).classes}`}
                                                        >
                                                            <span className="rounded-full bg-white/20 px-2 py-0.5 text-[10px]">
                                                                {methodDisplay(p.method).badge}
                                                            </span>
                                                            {methodDisplay(p.method).label}
                                                        </span>
                                                    </td>
                                                    <td className="py-2 pr-3 text-gray-600">{p.recipient_phone ?? '—'}</td>
                                                    <td className="py-2 pr-3">
                                                        <span
                                                            className={`rounded-full px-3 py-1 text-xs font-semibold ${statusBadge(p.status).classes}`}
                                                        >
                                                            {statusBadge(p.status).label}
                                                        </span>
                                                    </td>
                                                    <td className="py-2 pr-3 text-gray-600">{p.transaction_id ?? '—'}</td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                    {payments.length === 0 && (
                                        <p className="mt-2 text-xs text-gray-600">Aucun paiement déclenché.</p>
                                    )}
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
