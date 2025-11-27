import { Head, Link, usePage } from '@inertiajs/react';
import { useEffect, useMemo, useState } from 'react';
import { useForm } from '@inertiajs/react';
import { type SharedData } from '@/types';

interface DashboardProps {
    user_status: string;
    balance: {
        available_balance: number;
        pending_balance: number;
        total_earned: number;
        can_withdraw: boolean;
    };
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
    stats: {
        total_collaborations: number;
        active_collaborations: number;
        completed_collaborations: number;
        total_applications: number;
        total_campaigns: number;
        draft_campaigns: number;
        active_campaigns: number;
        pending_campaigns: number;
        approved_campaigns: number;
    };
}

type MyOpportunity = {
    id: string;
    title: string;
    sector: string;
    campaign_type: string;
    budget_min: number;
    budget_max: number;
    spots_total?: number;
    approval_status: string;
    status: string;
    deadline: string;
    created_at: string;
    description?: string;
    requirements?: Record<string, any>;
    deliverables?: { type?: string; description?: string }[];
    target_audience?: Record<string, any>;
    review_notes?: string | null;
};

type OpportunityDetail = MyOpportunity & {
    description: string;
};

export default function Dashboard({ user_status, balance, stats, withdrawals, payments }: DashboardProps) {
    const { flash } = usePage<SharedData>().props;
    const withdrawalForm = useForm({
        amount: '',
        phone: '',
        method: 'orange_money',
    });
    const [myOpportunities, setMyOpportunities] = useState<MyOpportunity[]>([]);
    const [loadingCampaigns, setLoadingCampaigns] = useState(false);
    const [formOpen, setFormOpen] = useState(false);
    const [editingId, setEditingId] = useState<string | null>(null);
    const [formErrors, setFormErrors] = useState<Record<string, string>>({});
    const [submitMessage, setSubmitMessage] = useState<string | null>(null);
    const [selectedOpportunity, setSelectedOpportunity] = useState<OpportunityDetail | null>(null);
    const [loadingDetails, setLoadingDetails] = useState(false);
    const [formData, setFormData] = useState({
        name: '',
        sector: '',
        start_date: '',
        end_date: '',
        description: '',
        total_budget: '',
        budget_per_influencer: '',
        spots_total: '1',
        format: 'post',
        objective: 'product',
        instructions: '',
        initial_status: 'draft',
        selection_criteria: {
            min_story_views: false,
            has_instagram: false,
            location_ouaga: false,
            active_posters: false,
        },
    });

    const resetForm = () => {
        setFormData({
            name: '',
            sector: '',
            start_date: '',
            end_date: '',
            description: '',
            total_budget: '',
            budget_per_influencer: '',
            spots_total: '1',
            format: 'post',
            objective: 'product',
            instructions: '',
            initial_status: 'draft',
            selection_criteria: {
                min_story_views: false,
                has_instagram: false,
                location_ouaga: false,
                active_posters: false,
            },
        });
        setFormErrors({});
        setEditingId(null);
    };

    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
    };

    const formatDate = (isoDate: string) => {
        return new Intl.DateTimeFormat('fr-FR', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        }).format(new Date(isoDate));
    };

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

    const getCsrfToken = () => {
        if (typeof document === 'undefined') return '';
        const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
        return match ? decodeURIComponent(match[1]) : '';
    };

    const loadMyOpportunities = async () => {
        setLoadingCampaigns(true);
        try {
            const res = await fetch('/api/my-opportunities', {
                credentials: 'include', // ensure session cookie is sent (sanctum)
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-XSRF-TOKEN': getCsrfToken(),
                },
            });
            if (!res.ok) {
                if (res.status === 401) {
                    setSubmitMessage('Session expirée, veuillez vous reconnecter.');
                }
                throw new Error('Erreur de chargement');
            }
            const data = await res.json();
            setMyOpportunities(data.data ?? data);
        } catch (e) {
            console.error(e);
        } finally {
            setLoadingCampaigns(false);
        }
    };

    useEffect(() => {
        loadMyOpportunities();
    }, []);

    const canEditOpportunity = (opp: MyOpportunity) => opp.status === 'draft';
    const canDeleteOpportunity = (opp: MyOpportunity) => opp.status === 'draft';

    const validateForm = () => {
        const errors: Record<string, string> = {};
        if (!formData.name) errors.name = 'Nom de campagne requis';
        if (!formData.sector) errors.sector = 'Secteur requis';
        if (!formData.start_date) errors.start_date = 'Date de début requise';
        if (!formData.end_date) errors.end_date = 'Date de fin requise';
        const startDate = formData.start_date ? new Date(formData.start_date) : null;
        const endDate = formData.end_date ? new Date(formData.end_date) : null;
        const tomorrow = new Date();
        tomorrow.setHours(0, 0, 0, 0);
        tomorrow.setDate(tomorrow.getDate() + 1);
        if (startDate && endDate && endDate <= startDate) {
            errors.end_date = 'La date de fin doit être après la date de début';
        }
        if (endDate && endDate <= tomorrow) {
            errors.end_date = 'Choisissez une date de fin au-delà de demain.';
        }
        if (!formData.description) errors.description = 'Description requise';
        if (!formData.total_budget) {
            errors.total_budget = 'Budget total requis';
        } else if (Number(formData.total_budget) <= 0) {
            errors.total_budget = 'Le budget total doit être positif.';
        }
        if (!formData.budget_per_influencer) {
            errors.budget_per_influencer = 'Budget par posteur requis';
        } else if (Number(formData.budget_per_influencer) <= 0) {
            errors.budget_per_influencer = 'Le budget par posteur doit être positif.';
        }
        if (!formData.spots_total) {
            errors.spots_total = 'Nombre de posteurs requis';
        } else if (Number(formData.spots_total) <= 0) {
            errors.spots_total = 'Indiquez au moins 1 posteur.';
        }
        setFormErrors(errors);
        return Object.keys(errors).length === 0;
    };

    const hydrateFormFromOpportunity = (opp: OpportunityDetail) => {
        const requirements = opp.requirements ?? {};
        const selection = requirements.selection_criteria ?? {};
        setFormData({
            name: opp.title ?? '',
            sector: opp.sector ?? '',
            start_date: requirements.start_date ?? '',
            end_date: opp.deadline ? opp.deadline.slice(0, 10) : '',
            description: opp.description ?? '',
            total_budget: String(requirements.total_budget ?? opp.budget_max ?? ''),
            budget_per_influencer: String(opp.budget_min ?? ''),
            spots_total: String(opp.spots_total ?? requirements.spots_total ?? 1),
            format: opp.campaign_type ?? 'post',
            objective: requirements.objective ?? 'product',
            instructions:
                opp.deliverables?.find((d) => d?.type === 'instructions')?.description ??
                requirements.instructions ??
                '',
            initial_status: requirements.initial_status ?? 'draft',
            selection_criteria: {
                min_story_views: selection.min_story_views ?? false,
                has_instagram: selection.has_instagram ?? false,
                location_ouaga: selection.location_ouaga ?? false,
                active_posters: selection.active_posters ?? false,
            },
        });
        setFormOpen(true);
    };

    const submitForm = async () => {
        setSubmitMessage(null);
        if (!validateForm()) return;

        const payload = {
            title: formData.name,
            description: formData.description,
            campaign_type: formData.format,
            sector: formData.sector,
            budget_min: Number(formData.budget_per_influencer),
            budget_max: Number(formData.budget_per_influencer),
            currency: 'FCFA',
            deadline: formData.end_date,
            spots_total: Number(formData.spots_total),
            requirements: {
                start_date: formData.start_date,
                total_budget: Number(formData.total_budget),
                selection_criteria: formData.selection_criteria,
                objective: formData.objective,
                initial_status: formData.initial_status,
            },
            deliverables: formData.instructions
                ? [{ type: 'instructions', description: formData.instructions }]
                : undefined,
        };

        const isEditing = Boolean(editingId);

        try {
            const res = await fetch(isEditing ? `/api/my-opportunities/${editingId}` : '/api/my-opportunities', {
                method: isEditing ? 'PUT' : 'POST',
                credentials: 'include', // keep session for sanctum auth
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-XSRF-TOKEN': getCsrfToken(),
                },
                body: JSON.stringify(payload),
            });

            if (res.status === 422) {
                const data = await res.json();
                const apiErrors = data.errors ?? {};
                const pick = (value: string | string[]) =>
                    Array.isArray(value) ? value[0] : value;
                const mappedErrors: Record<string, string> = {};
                if (apiErrors.title) mappedErrors.name = pick(apiErrors.title);
                if (apiErrors.sector) mappedErrors.sector = pick(apiErrors.sector);
                if (apiErrors.description) mappedErrors.description = pick(apiErrors.description);
                if (apiErrors.deadline) mappedErrors.end_date = pick(apiErrors.deadline);
                if (apiErrors.budget_min || apiErrors.budget_max) {
                    mappedErrors.budget_per_influencer = pick(
                        apiErrors.budget_min ?? apiErrors.budget_max
                    );
                }
                if (apiErrors.spots_total) mappedErrors.spots_total = pick(apiErrors.spots_total);
                setFormErrors(mappedErrors);
                setSubmitMessage('Corrigez les erreurs et réessayez.');
                return;
            }

            if (!res.ok) {
                if (res.status === 401) {
                    setSubmitMessage('Session expirée, veuillez vous reconnecter.');
                    return;
                }
                if (res.status === 403) {
                    setSubmitMessage(
                        'Cette campagne est déjà envoyée/active : modification bloquée. Contactez un admin si besoin.'
                    );
                    return;
                }
                setSubmitMessage(isEditing ? 'Erreur lors de la mise à jour.' : 'Erreur lors de la création.');
                return;
            }

            setSubmitMessage(
                isEditing
                    ? 'Campagne mise à jour et renvoyée pour validation.'
                    : 'Campagne créée et envoyée pour validation.'
            );
            resetForm();
            loadMyOpportunities();
        } catch (e) {
            console.error(e);
            setSubmitMessage(isEditing ? 'Erreur lors de la mise à jour.' : 'Erreur lors de la création.');
        }
    };

    const loadOpportunityDetails = async (id: string, mode: 'view' | 'edit' = 'view') => {
        setLoadingDetails(true);
        setSubmitMessage(null);
        try {
            const res = await fetch(`/api/opportunities/${id}`, {
                credentials: 'include',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-XSRF-TOKEN': getCsrfToken(),
                },
            });

            if (res.status === 401) {
                setSubmitMessage('Session expirée, veuillez vous reconnecter.');
                return;
            }

            if (!res.ok) {
                setSubmitMessage('Impossible de récupérer la campagne.');
                return;
            }

            const data = await res.json();
            const opportunity: OpportunityDetail = data.opportunity ?? data;
            if (mode === 'view') {
                setSelectedOpportunity(opportunity);
            } else {
                setSelectedOpportunity(null);
            }

            if (mode === 'edit') {
                setEditingId(id);
                hydrateFormFromOpportunity(opportunity);
            }
        } catch (e) {
            console.error(e);
            setSubmitMessage('Impossible de récupérer la campagne.');
        } finally {
            setLoadingDetails(false);
        }
    };

    const deleteOpportunity = async (id: string) => {
        if (!confirm('Supprimer définitivement cette campagne ?')) return;
        setSubmitMessage(null);
        try {
            const res = await fetch(`/api/my-opportunities/${id}`, {
                method: 'DELETE',
                credentials: 'include',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-XSRF-TOKEN': getCsrfToken(),
                },
            });

            if (res.status === 401) {
                setSubmitMessage('Session expirée, veuillez vous reconnecter.');
                return;
            }

            if (res.status === 403) {
                setSubmitMessage(
                    'Impossible de supprimer : la campagne est déjà envoyée ou active. Passez par un admin.'
                );
                return;
            }

            if (!res.ok) {
                setSubmitMessage('Suppression impossible pour cette campagne.');
                return;
            }

            setSubmitMessage('Campagne supprimée.');
            if (selectedOpportunity?.id === id) {
                setSelectedOpportunity(null);
            }
            loadMyOpportunities();
        } catch (e) {
            console.error(e);
            setSubmitMessage('Suppression impossible pour cette campagne.');
        }
    };

    const statusLabels = useMemo(
        () => ({
            pending_parrain: 'En attente parrain',
            pending_admin: 'En attente admin',
            approved: 'Approuvée',
            rejected: 'Rejetée',
        }),
        []
    );

    const navItems = useMemo(
        () => [
            { id: 'statut', label: 'Validation compte', icon: '🛡️' },
            { id: 'balance', label: 'Mes gains', icon: '💰' },
            { id: 'withdrawal', label: 'Retrait', icon: '💸' },
            { id: 'stats', label: 'Statistiques', icon: '📈' },
            { id: 'actions', label: 'Actions', icon: '🚀' },
            { id: 'campaigns', label: 'Campagnes', icon: '📢' },
            { id: 'help', label: 'FAQ Express', icon: '💡' },
        ],
        []
    );

    return (
        <>
            <Head title="Dashboard Influenceur" />

            <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-50">
                {/* Header */}
                <div className="bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg">
                    <div className="container mx-auto px-4 py-6">
                        <div className="flex items-center justify-between">
                            <div className="flex items-center gap-3">
                                <div className="text-3xl">✨</div>
                                <h1 className="text-2xl font-bold">POPSPACE</h1>
                            </div>
                            <div className="flex items-center gap-3">
                                <span className="rounded-full bg-white/20 px-3 py-1 text-sm font-semibold backdrop-blur">
                                    Espace Influenceur
                                </span>
                                <span className="text-sm opacity-80 hidden sm:inline">
                                    Opportunités &amp; gains directs
                                </span>
                            </div>
                            <Link
                                href="/logout"
                                method="post"
                                as="button"
                                className="px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg transition"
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
                    {flash?.error && (
                        <div className="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800 shadow">
                            <p className="font-semibold">Erreur</p>
                            <p className="text-sm opacity-90">{flash.error}</p>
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
                                        Accès complet aux campagnes dès validation.
                                    </p>
                                    <div className="mt-3 grid grid-cols-2 gap-2 text-[11px]">
                                        <span className="rounded-lg bg-white/15 px-2 py-1 text-center">
                                            Profil complet
                                        </span>
                                        <span className="rounded-lg bg-white/15 px-2 py-1 text-center">
                                            Réseaux reliés
                                        </span>
                                        <span className="rounded-lg bg-white/15 px-2 py-1 text-center">
                                            KYC validé
                                        </span>
                                        <span className="rounded-lg bg-white/15 px-2 py-1 text-center">
                                            Paiement prêt
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </aside>

                        <main className="flex-1 space-y-6">
                            {user_status === 'pending' && (
                                <div
                                    id="statut"
                                    className="relative overflow-hidden rounded-2xl bg-gradient-to-r from-amber-400 via-orange-400 to-amber-500 p-6 text-white shadow-xl"
                                >
                                    <div className="absolute right-0 top-0 h-full w-48 rotate-12 bg-white/10 blur-2xl" />
                                    <div className="relative flex items-center gap-4">
                                        <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 text-2xl">
                                            ⏳
                                        </div>
                                        <div>
                                            <p className="text-lg font-semibold">
                                                Compte en cours de validation
                                            </p>
                                            <p className="text-sm text-amber-50">
                                                Merci de patienter : notre équipe confirme vos informations sous 48h.
                                                Vous serez notifié dès l'activation.
                                            </p>
                                        </div>
                                    </div>
                                    <div className="relative mt-4 flex flex-wrap gap-2 text-xs">
                                        <span className="rounded-full bg-white/25 px-3 py-1">
                                            Notifications activées
                                        </span>
                                        <span className="rounded-full bg-white/25 px-3 py-1">
                                            Opportunités visibles en lecture seule
                                        </span>
                                    </div>
                                </div>
                            )}

                            <section id="balance" className="grid grid-cols-1 gap-6 md:grid-cols-3">
                                <div className="rounded-2xl border border-green-50 bg-white p-6 shadow-lg">
                                    <div className="text-sm text-gray-600 mb-1">💰 Solde Disponible</div>
                                    <div className="text-3xl font-bold text-green-600">
                                        {formatCurrency(balance.available_balance)}
                                    </div>
                                    {balance.can_withdraw && (
                                        <button
                                            onClick={() => {
                                                const anchor = document.getElementById('withdrawal');
                                                if (anchor) anchor.scrollIntoView({ behavior: 'smooth' });
                                            }}
                                            className="mt-4 w-full rounded-xl bg-green-500 py-2 text-white shadow hover:bg-green-600 transition"
                                        >
                                            Retirer
                                        </button>
                                    )}
                                </div>

                                <div className="rounded-2xl border border-orange-50 bg-white p-6 shadow-lg">
                                    <div className="text-sm text-gray-600 mb-1">⏳ En Attente</div>
                                    <div className="text-3xl font-bold text-orange-600">
                                        {formatCurrency(balance.pending_balance)}
                                    </div>
                                    <div className="text-xs text-gray-500 mt-2">En cours de validation</div>
                                </div>

                                <div className="rounded-2xl border border-blue-50 bg-white p-6 shadow-lg">
                                    <div className="text-sm text-gray-600 mb-1">📊 Total Gagné</div>
                                    <div className="text-3xl font-bold text-blue-600">
                                        {formatCurrency(balance.total_earned)}
                                    </div>
                                    <div className="text-xs text-gray-500 mt-2">Depuis le début</div>
                                </div>
                            </section>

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
                                            Minimum 5000 FCFA. Transfert Mobile Money après validation admin.
                                        </p>
                                    </div>
                                </form>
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
                                                    <td className="py-2 pr-3 text-gray-600">{formatDate(w.created_at)}</td>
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

                            <section id="stats" className="rounded-2xl bg-white p-6 shadow-lg">
                                <h2 className="mb-4 flex items-center gap-2 text-xl font-bold">
                                    <span>📈</span> Mes Statistiques
                                </h2>
                                <div className="grid grid-cols-2 gap-4 md:grid-cols-4">
                                    <div className="rounded-lg bg-blue-50 p-4 text-center">
                                        <div className="text-3xl font-bold text-blue-600">
                                            {stats.total_collaborations}
                                        </div>
                                        <div className="mt-1 text-sm text-gray-600">Collaborations Totales</div>
                                    </div>
                                    <div className="rounded-lg bg-green-50 p-4 text-center">
                                        <div className="text-3xl font-bold text-green-600">
                                            {stats.active_collaborations}
                                        </div>
                                        <div className="mt-1 text-sm text-gray-600">En Cours</div>
                                    </div>
                                    <div className="rounded-lg bg-purple-50 p-4 text-center">
                                        <div className="text-3xl font-bold text-purple-600">
                                            {stats.completed_collaborations}
                                        </div>
                                        <div className="mt-1 text-sm text-gray-600">Terminées</div>
                                    </div>
                                    <div className="rounded-lg bg-orange-50 p-4 text-center">
                                        <div className="text-3xl font-bold text-orange-600">
                                            {stats.total_applications}
                                        </div>
                                        <div className="mt-1 text-sm text-gray-600">Candidatures</div>
                                    </div>
                                </div>
                                <div className="mt-6 grid grid-cols-2 gap-4 md:grid-cols-4">
                                    <div className="rounded-lg bg-indigo-50 p-4 text-center">
                                        <div className="text-3xl font-bold text-indigo-600">{stats.total_campaigns}</div>
                                        <div className="mt-1 text-sm text-gray-600">Campagnes créées</div>
                                    </div>
                                    <div className="rounded-lg bg-slate-50 p-4 text-center">
                                        <div className="text-3xl font-bold text-slate-700">{stats.draft_campaigns}</div>
                                        <div className="mt-1 text-sm text-gray-600">Brouillons</div>
                                    </div>
                                    <div className="rounded-lg bg-amber-50 p-4 text-center">
                                        <div className="text-3xl font-bold text-amber-700">{stats.pending_campaigns}</div>
                                        <div className="mt-1 text-sm text-gray-600">En validation</div>
                                    </div>
                                    <div className="rounded-lg bg-emerald-50 p-4 text-center">
                                        <div className="text-3xl font-bold text-emerald-700">{stats.active_campaigns}</div>
                                        <div className="mt-1 text-sm text-gray-600">Actives</div>
                                        <div className="text-xs text-emerald-700/80">
                                            Approuvées: {stats.approved_campaigns}
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <section id="actions" className="rounded-2xl bg-white p-6 shadow-lg">
                                <h2 className="mb-4 flex items-center gap-2 text-xl font-bold">
                                    <span>🚀</span> Actions Rapides
                                </h2>
                                <div className="grid grid-cols-1 gap-4 md:grid-cols-3">
                                    <button
                                        className="rounded-2xl border-2 border-[#e2e8f0] bg-white p-4 text-left shadow-sm transition hover:-translate-y-1 hover:border-[#217EFD] hover:shadow-lg"
                                        onClick={() => {
                                            resetForm();
                                            setFormOpen(true);
                                        }}
                                    >
                                        <div className="mb-2 text-2xl">🎯</div>
                                        <div className="font-semibold text-gray-900">Créer une campagne</div>
                                        <div className="text-sm text-gray-500">Soumettre pour validation</div>
                                    </button>
                                    <button className="rounded-2xl border-2 border-[#e2e8f0] bg-white p-4 text-left shadow-sm transition hover:-translate-y-1 hover:border-[#217EFD] hover:shadow-lg">
                                        <div className="mb-2 text-2xl">📑</div>
                                        <div className="font-semibold text-gray-900">Dupliquer un brouillon</div>
                                        <div className="text-sm text-gray-500">Gagner du temps sur la base existante</div>
                                    </button>
                                    <button className="rounded-2xl border-2 border-[#e2e8f0] bg-white p-4 text-left shadow-sm transition hover:-translate-y-1 hover:border-[#217EFD] hover:shadow-lg">
                                        <div className="mb-2 text-2xl">👁️</div>
                                        <div className="font-semibold text-gray-900">Prévisualiser</div>
                                        <div className="text-sm text-gray-500">Voir comme un influenceur</div>
                                    </button>
                                </div>
                            </section>

                            <section id="campaigns" className="rounded-2xl bg-white p-6 shadow-lg">
                                <div className="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                                    <div className="flex items-center gap-3">
                                        <h2 className="flex items-center gap-2 text-xl font-bold">
                                            <span>📢</span> Mes campagnes
                                        </h2>
                                        <div className="flex gap-2 text-xs">
                                            <span className="rounded-full bg-blue-50 px-3 py-1 text-blue-700">
                                                Total {stats.total_campaigns}
                                            </span>
                                            <span className="rounded-full bg-amber-50 px-3 py-1 text-amber-700">
                                                En validation {stats.pending_campaigns}
                                            </span>
                                            <span className="rounded-full bg-slate-50 px-3 py-1 text-slate-700">
                                                Brouillons {stats.draft_campaigns}
                                            </span>
                                        </div>
                                    </div>
                                    <div className="flex flex-wrap gap-2">
                                        <select
                                            className="rounded-xl border border-[#e2e8f0] bg-white px-3 py-2 text-sm"
                                            onChange={(e) => {
                                                const val = e.target.value;
                                                if (val === 'all') {
                                                    loadMyOpportunities();
                                                    return;
                                                }
                                                // simple client filter
                                                setMyOpportunities((prev) =>
                                                    prev.filter(
                                                        (p) =>
                                                            p.status === val ||
                                                            p.approval_status === val ||
                                                            (val === 'pending' &&
                                                                ['pending_admin', 'pending_parrain'].includes(
                                                                    p.approval_status
                                                                ))
                                                    )
                                                );
                                            }}
                                        >
                                            <option value="all">Tous les statuts</option>
                                            <option value="draft">Brouillons</option>
                                            <option value="pending">En validation</option>
                                            <option value="active">Actives</option>
                                        </select>
                                        <button
                                            className="rounded-xl border border-[#217EFD] px-3 py-2 text-sm font-semibold text-[#217EFD] transition hover:bg-[#217EFD] hover:text-white"
                                            onClick={() => {
                                                if (!formOpen) {
                                                    resetForm();
                                                }
                                                setSelectedOpportunity(null);
                                                setFormOpen((p) => !p);
                                            }}
                                        >
                                            {formOpen ? 'Fermer le formulaire' : 'Créer une campagne'}
                                        </button>
                                    </div>
                                </div>

                                {formOpen && (
                                    <div className="mb-6 space-y-4 rounded-xl border border-blue-100 bg-blue-50/40 p-4">
                                        {editingId && (
                                            <div className="rounded bg-blue-100 px-3 py-2 text-sm font-semibold text-blue-800">
                                                Édition d&apos;une campagne brouillon (renvoie en validation).
                                            </div>
                                        )}
                                        <div className="grid gap-4 md:grid-cols-2">
                                            <div>
                                                <label className="text-sm font-semibold">Nom de la campagne</label>
                                                <input
                                                    className="w-full rounded border px-3 py-2"
                                                    value={formData.name}
                                                    onChange={(e) =>
                                                        setFormData({ ...formData, name: e.target.value })
                                                    }
                                                    placeholder="Ex: Campagne Mode Automne 2025"
                                                />
                                                {formErrors.name && (
                                                    <p className="text-xs text-red-600">{formErrors.name}</p>
                                                )}
                                            </div>
                                            <div>
                                                <label className="text-sm font-semibold">Secteur / industrie</label>
                                                <input
                                                    className="w-full rounded border px-3 py-2"
                                                    value={formData.sector}
                                                    onChange={(e) =>
                                                        setFormData({ ...formData, sector: e.target.value })
                                                    }
                                                    placeholder="Mode, Tech, Beauté..."
                                                />
                                                {formErrors.sector && (
                                                    <p className="text-xs text-red-600">{formErrors.sector}</p>
                                                )}
                                            </div>
                                        </div>

                                        <div className="grid gap-4 md:grid-cols-2">
                                            <div>
                                                <label className="text-sm font-semibold">Date de début</label>
                                                <input
                                                    type="date"
                                                    className="w-full rounded border px-3 py-2"
                                                    value={formData.start_date}
                                                    onChange={(e) =>
                                                        setFormData({ ...formData, start_date: e.target.value })
                                                    }
                                                />
                                                {formErrors.start_date && (
                                                    <p className="text-xs text-red-600">{formErrors.start_date}</p>
                                                )}
                                            </div>
                                            <div>
                                                <label className="text-sm font-semibold">Date de fin</label>
                                                <input
                                                    type="date"
                                                    className="w-full rounded border px-3 py-2"
                                                    value={formData.end_date}
                                                    onChange={(e) =>
                                                        setFormData({ ...formData, end_date: e.target.value })
                                                    }
                                                />
                                                {formErrors.end_date && (
                                                    <p className="text-xs text-red-600">{formErrors.end_date}</p>
                                                )}
                                            </div>
                                        </div>

                                        <div>
                                            <label className="text-sm font-semibold">Description &amp; objectifs</label>
                                            <textarea
                                                className="w-full rounded border px-3 py-2"
                                                value={formData.description}
                                                onChange={(e) =>
                                                    setFormData({ ...formData, description: e.target.value })
                                                }
                                                placeholder="Décrivez les objectifs, le message et les résultats attendus..."
                                                rows={3}
                                            />
                                            {formErrors.description && (
                                                <p className="text-xs text-red-600">{formErrors.description}</p>
                                            )}
                                        </div>

                                        <div className="grid gap-4 md:grid-cols-3">
                                            <div>
                                                <label className="text-sm font-semibold">Budget total (FCFA)</label>
                                                <input
                                                    type="number"
                                                    className="w-full rounded border px-3 py-2"
                                                    value={formData.total_budget}
                                                    onChange={(e) =>
                                                        setFormData({ ...formData, total_budget: e.target.value })
                                                    }
                                                    placeholder="2500000"
                                                />
                                                {formErrors.total_budget && (
                                                    <p className="text-xs text-red-600">{formErrors.total_budget}</p>
                                                )}
                                            </div>
                                            <div>
                                                <label className="text-sm font-semibold">Budget par posteur (FCFA)</label>
                                                <input
                                                    type="number"
                                                    className="w-full rounded border px-3 py-2"
                                                    value={formData.budget_per_influencer}
                                                    onChange={(e) =>
                                                        setFormData({
                                                            ...formData,
                                                            budget_per_influencer: e.target.value,
                                                        })
                                                    }
                                                    placeholder="50000"
                                                />
                                                {formErrors.budget_per_influencer && (
                                                    <p className="text-xs text-red-600">
                                                        {formErrors.budget_per_influencer}
                                                    </p>
                                                )}
                                            </div>
                                            <div>
                                                <label className="text-sm font-semibold">Nombre de posteurs</label>
                                                <input
                                                    type="number"
                                                    className="w-full rounded border px-3 py-2"
                                                    value={formData.spots_total}
                                                    onChange={(e) =>
                                                        setFormData({ ...formData, spots_total: e.target.value })
                                                    }
                                                    placeholder="1"
                                                />
                                                {formErrors.spots_total && (
                                                    <p className="text-xs text-red-600">{formErrors.spots_total}</p>
                                                )}
                                            </div>
                                        </div>

                                        <div className="grid gap-4 md:grid-cols-3">
                                            <div>
                                                <label className="text-sm font-semibold">Format</label>
                                                <select
                                                    className="w-full rounded border px-3 py-2"
                                                    value={formData.format}
                                                    onChange={(e) =>
                                                        setFormData({ ...formData, format: e.target.value })
                                                    }
                                                >
                                                    <option value="post">Post</option>
                                                    <option value="story">Story</option>
                                                    <option value="video">Vidéo</option>
                                                    <option value="event">Événement</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label className="text-sm font-semibold">Type de campagne</label>
                                                <select
                                                    className="w-full rounded border px-3 py-2"
                                                    value={formData.objective}
                                                    onChange={(e) =>
                                                        setFormData({ ...formData, objective: e.target.value })
                                                    }
                                                >
                                                    <option value="product">Produit / Service</option>
                                                    <option value="brand">Notoriété de marque</option>
                                                    <option value="event">Événement</option>
                                                    <option value="seasonal">Saisonnier</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label className="text-sm font-semibold">Statut initial</label>
                                                <select
                                                    className="w-full rounded border px-3 py-2"
                                                    value={formData.initial_status}
                                                    onChange={(e) =>
                                                        setFormData({ ...formData, initial_status: e.target.value })
                                                    }
                                                >
                                                    <option value="draft">Brouillon</option>
                                                    <option value="scheduled">Programmée</option>
                                                    <option value="active">Active immédiatement</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div>
                                            <p className="text-sm font-semibold">Critères de sélection des posteurs</p>
                                            <div className="mt-2 grid gap-3 md:grid-cols-2">
                                                <label className="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm shadow-sm transition hover:border-blue-200">
                                                    <input
                                                        type="checkbox"
                                                        checked={formData.selection_criteria.min_story_views}
                                                        onChange={() =>
                                                            setFormData({
                                                                ...formData,
                                                                selection_criteria: {
                                                                    ...formData.selection_criteria,
                                                                    min_story_views: !formData.selection_criteria
                                                                        .min_story_views,
                                                                },
                                                            })
                                                        }
                                                        className="mt-1"
                                                    />
                                                    <span>Minimum 1000 vues sur stories</span>
                                                </label>
                                                <label className="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm shadow-sm transition hover:border-blue-200">
                                                    <input
                                                        type="checkbox"
                                                        checked={formData.selection_criteria.has_instagram}
                                                        onChange={() =>
                                                            setFormData({
                                                                ...formData,
                                                                selection_criteria: {
                                                                    ...formData.selection_criteria,
                                                                    has_instagram: !formData.selection_criteria
                                                                        .has_instagram,
                                                                },
                                                            })
                                                        }
                                                        className="mt-1"
                                                    />
                                                    <span>Présence sur Instagram</span>
                                                </label>
                                                <label className="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm shadow-sm transition hover:border-blue-200">
                                                    <input
                                                        type="checkbox"
                                                        checked={formData.selection_criteria.location_ouaga}
                                                        onChange={() =>
                                                            setFormData({
                                                                ...formData,
                                                                selection_criteria: {
                                                                    ...formData.selection_criteria,
                                                                    location_ouaga: !formData.selection_criteria
                                                                        .location_ouaga,
                                                                },
                                                            })
                                                        }
                                                        className="mt-1"
                                                    />
                                                    <span>Localisation Ouagadougou</span>
                                                </label>
                                                <label className="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm shadow-sm transition hover:border-blue-200">
                                                    <input
                                                        type="checkbox"
                                                        checked={formData.selection_criteria.active_posters}
                                                        onChange={() =>
                                                            setFormData({
                                                                ...formData,
                                                                selection_criteria: {
                                                                    ...formData.selection_criteria,
                                                                    active_posters: !formData.selection_criteria
                                                                        .active_posters,
                                                                },
                                                            })
                                                        }
                                                        className="mt-1"
                                                    />
                                                    <span>Posteurs actifs (30 derniers jours)</span>
                                                </label>
                                            </div>
                                        </div>

                                        <div>
                                            <label className="text-sm font-semibold">Instructions pour les posteurs</label>
                                            <textarea
                                                className="w-full rounded border px-3 py-2"
                                                value={formData.instructions}
                                                onChange={(e) =>
                                                    setFormData({ ...formData, instructions: e.target.value })
                                                }
                                                placeholder="Hashtags, mentions, format attendu, timing..."
                                                rows={3}
                                            />
                                        </div>

                                        {submitMessage && <p className="text-sm text-blue-700">{submitMessage}</p>}
                                        <div className="flex justify-end gap-2">
                                            <button
                                                type="button"
                                                className="rounded bg-gray-200 px-4 py-2"
                                                onClick={() => setFormOpen(false)}
                                            >
                                                Fermer
                                            </button>
                                            <button
                                                type="button"
                                                className="rounded bg-blue-600 px-4 py-2 text-white"
                                                onClick={submitForm}
                                            >
                                                {editingId ? 'Mettre à jour' : 'Soumettre'}
                                            </button>
                                        </div>
                                    </div>
                                )}

                                <div className="space-y-3">
                                    {loadingCampaigns && <p>Chargement des campagnes...</p>}
                                    {!loadingCampaigns && myOpportunities.length === 0 && (
                                        <div className="rounded-2xl border-2 border-dashed border-[#e2e8f0] bg-white p-6 text-sm text-gray-600">
                                            Aucune campagne créée pour le moment. Lancez-en une avec le bouton ci-dessus.
                                        </div>
                                    )}
                                    {!loadingCampaigns &&
                                        myOpportunities.map((opp) => (
                                            <div
                                                key={opp.id}
                                                className="flex flex-col gap-3 rounded-lg border p-4 md:flex-row md:items-start md:justify-between"
                                            >
                                                <div className="space-y-1">
                                                    <p className="font-semibold">{opp.title}</p>
                                                    <p className="text-sm text-gray-600">
                                                        {opp.sector} · {opp.campaign_type} · Deadline{' '}
                                                        {opp.deadline?.slice(0, 10)}
                                                    </p>
                                                    <p className="text-sm text-gray-700">
                                                        Budget {formatCurrency(opp.budget_min)} -{' '}
                                                        {formatCurrency(opp.budget_max)}
                                                        {opp.spots_total ? ` · ${opp.spots_total} posteur(s)` : ''}
                                                    </p>
                                                </div>
                                                <div className="text-right">
                                                    <div className="mb-2 flex items-center justify-end gap-2 text-xs">
                                                        <span className="rounded bg-gray-100 px-2 py-1">
                                                            {statusLabels[opp.approval_status] ?? opp.approval_status}
                                                        </span>
                                                        <span className="rounded bg-blue-50 px-2 py-1 text-blue-700">
                                                            {opp.status}
                                                        </span>
                                                    </div>
                                                    {opp.status !== 'draft' && (
                                                        <p className="text-[11px] text-gray-500">
                                                            Campagne envoyée/active : modification via support.
                                                        </p>
                                                    )}
                                                    <div className="flex flex-wrap justify-end gap-2 text-xs">
                                                        <button
                                                            className="rounded border px-2 py-1 text-blue-700 hover:bg-blue-50"
                                                            onClick={() => loadOpportunityDetails(opp.id, 'view')}
                                                        >
                                                            Détails
                                                        </button>
                                                        <button
                                                            className={`rounded border px-2 py-1 ${
                                                                canEditOpportunity(opp)
                                                                    ? 'text-amber-700 hover:bg-amber-50'
                                                                    : 'cursor-not-allowed text-gray-400'
                                                            }`}
                                                            disabled={!canEditOpportunity(opp)}
                                                            title={
                                                                canEditOpportunity(opp)
                                                                    ? ''
                                                                    : 'Modification limitée aux brouillons. Si active, contactez un admin.'
                                                            }
                                                            onClick={() => loadOpportunityDetails(opp.id, 'edit')}
                                                        >
                                                            Modifier
                                                        </button>
                                                        <button
                                                            className={`rounded border px-2 py-1 ${
                                                                canDeleteOpportunity(opp)
                                                                    ? 'text-red-700 hover:bg-red-50'
                                                                    : 'cursor-not-allowed text-gray-400'
                                                            }`}
                                                            disabled={!canDeleteOpportunity(opp)}
                                                            title={
                                                                canDeleteOpportunity(opp)
                                                                    ? ''
                                                                    : 'Suppression limitée aux brouillons. Si active, contactez un admin.'
                                                            }
                                                            onClick={() => deleteOpportunity(opp.id)}
                                                        >
                                                            Supprimer
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        ))}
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
                                            Comment être approuvé ?
                                        </p>
                                        <p className="mt-1 text-xs text-gray-600">
                                            Complétez votre profil, reliez au moins un compte social et ajoutez un
                                            portfolio. Statut passe en “En validation”, réponse sous 48h.
                                        </p>
                                    </div>
                                    <div className="rounded-2xl border border-[#e2e8f0] bg-[#F1F5F7] p-4">
                                        <p className="text-sm font-semibold text-gray-900">
                                            Fixer le bon budget ?
                                        </p>
                                        <p className="mt-1 text-xs text-gray-600">
                                            Calculez à partir de vos vues/engagements. Un minimum cohérent augmente les
                                            chances d’approbation par admin/parrain.
                                        </p>
                                    </div>
                                    <div className="rounded-2xl border border-[#e2e8f0] bg-[#F1F5F7] p-4">
                                        <p className="text-sm font-semibold text-gray-900">Livrables attendus</p>
                                        <p className="mt-1 text-xs text-gray-600">
                                            Décrivez format, mentions, hashtags et timing. Plus c’est clair, plus la
                                            validation est rapide.
                                        </p>
                                    </div>
                                </div>
                            </section>

                            {selectedOpportunity && (
                                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm px-4 py-8">
                                    <div className="relative w-full max-w-4xl max-h-[90vh] overflow-y-auto rounded-3xl border border-blue-100 bg-gradient-to-br from-white to-blue-50 p-6 shadow-2xl">
                                        <button
                                            onClick={() => setSelectedOpportunity(null)}
                                            className="absolute right-4 top-4 rounded-full bg-gradient-to-r from-[#217EFD] to-[#1a66d9] px-3 py-1 text-sm font-semibold text-white shadow hover:shadow-lg"
                                        >
                                            Fermer ✕
                                        </button>

                                        <div className="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                            <div className="space-y-1">
                                                <p className="text-xs uppercase tracking-wide text-blue-600">
                                                    Détails de la campagne
                                                </p>
                                                <h3 className="text-2xl font-bold text-gray-900">
                                                    {selectedOpportunity.title}
                                                </h3>
                                                <p className="text-sm text-gray-600">
                                                    Secteur {selectedOpportunity.sector} · Type{' '}
                                                    {selectedOpportunity.campaign_type}
                                                </p>
                                            </div>
                                            <div className="flex flex-wrap items-center justify-end gap-2 text-xs">
                                                <span className="rounded-full bg-gray-100 px-3 py-1">
                                                    {statusLabels[selectedOpportunity.approval_status] ??
                                                        selectedOpportunity.approval_status}
                                                </span>
                                                <span className="rounded-full bg-blue-50 px-3 py-1 text-blue-700">
                                                    {selectedOpportunity.status}
                                                </span>
                                            </div>
                                        </div>

                                        {loadingDetails ? (
                                            <p className="mt-4 text-sm text-gray-600">Chargement des détails...</p>
                                        ) : (
                                            <div className="mt-5 space-y-5">
                                                <div className="grid gap-3 sm:grid-cols-3">
                                                    <div className="rounded-2xl border border-[#e2e8f0] bg-white/80 p-3 shadow-sm">
                                                        <p className="text-xs text-gray-500">Budget</p>
                                                        <p className="text-lg font-semibold text-gray-900">
                                                            {formatCurrency(selectedOpportunity.budget_min)} -{' '}
                                                            {formatCurrency(selectedOpportunity.budget_max)}
                                                        </p>
                                                    </div>
                                                    <div className="rounded-2xl border border-[#e2e8f0] bg-white/80 p-3 shadow-sm">
                                                        <p className="text-xs text-gray-500">Places</p>
                                                        <p className="text-lg font-semibold text-gray-900">
                                                            {selectedOpportunity.spots_total ?? 1} posteur(s)
                                                        </p>
                                                    </div>
                                                    <div className="rounded-2xl border border-[#e2e8f0] bg-white/80 p-3 shadow-sm">
                                                        <p className="text-xs text-gray-500">Deadline</p>
                                                        <p className="text-lg font-semibold text-gray-900">
                                                            {selectedOpportunity.deadline?.slice(0, 10)}
                                                        </p>
                                                    </div>
                                                </div>

                                                <div className="rounded-2xl border border-[#e2e8f0] bg-white/80 p-4 shadow-sm">
                                                    <p className="text-sm font-semibold text-gray-800">Description</p>
                                                    <p className="mt-2 text-sm text-gray-700">
                                                        {selectedOpportunity.description}
                                                    </p>
                                                </div>

                                                {selectedOpportunity.deliverables && (
                                                    <div className="rounded-2xl border border-[#e2e8f0] bg-white/80 p-4 shadow-sm">
                                                        <p className="text-sm font-semibold text-gray-800">Livrables</p>
                                                        <ul className="mt-2 flex flex-col gap-2 text-sm text-gray-700">
                                                            {selectedOpportunity.deliverables.map((d, idx) => (
                                                                <li key={idx} className="rounded bg-blue-50 px-3 py-2">
                                                                    <span className="font-semibold">{d.type}:</span>{' '}
                                                                    {d.description}
                                                                </li>
                                                            ))}
                                                        </ul>
                                                    </div>
                                                )}

                                                {selectedOpportunity.requirements?.selection_criteria && (
                                                    <div className="rounded-2xl border border-[#e2e8f0] bg-white/80 p-4 shadow-sm">
                                                        <p className="text-sm font-semibold text-gray-800">
                                                            Critères de sélection
                                                        </p>
                                                        <div className="mt-2 grid gap-2 sm:grid-cols-2">
                                                            {Object.entries(
                                                                selectedOpportunity.requirements.selection_criteria
                                                            ).map(([key, value]) => (
                                                                <div
                                                                    key={key}
                                                                    className="flex items-center gap-2 rounded-lg bg-gray-50 px-3 py-2 text-sm text-gray-700"
                                                                >
                                                                    <span className="text-lg">{value ? '✅' : '❌'}</span>
                                                                    <span className="capitalize">
                                                                        {key.replace(/_/g, ' ')}
                                                                    </span>
                                                                </div>
                                                            ))}
                                                        </div>
                                                    </div>
                                                )}

                                                <div className="flex flex-wrap justify-end gap-2 text-sm">
                                                    <button
                                                        className={`rounded-full border-2 px-4 py-2 font-semibold ${
                                                            canEditOpportunity(selectedOpportunity)
                                                                ? 'border-[#f39c12] text-[#f39c12] hover:bg-amber-50'
                                                                : 'cursor-not-allowed border-[#e2e8f0] text-gray-400'
                                                        }`}
                                                        disabled={!canEditOpportunity(selectedOpportunity)}
                                                        title={
                                                            canEditOpportunity(selectedOpportunity)
                                                                ? ''
                                                                : 'Modification limitée aux brouillons. Si active, contactez un admin.'
                                                        }
                                                        onClick={() => loadOpportunityDetails(selectedOpportunity.id, 'edit')}
                                                    >
                                                        Modifier
                                                    </button>
                                                    <button
                                                        className={`rounded-full border-2 px-4 py-2 font-semibold ${
                                                            canDeleteOpportunity(selectedOpportunity)
                                                                ? 'border-[#e74c3c] text-[#e74c3c] hover:bg-red-50'
                                                                : 'cursor-not-allowed border-[#e2e8f0] text-gray-400'
                                                        }`}
                                                        disabled={!canDeleteOpportunity(selectedOpportunity)}
                                                        onClick={() => deleteOpportunity(selectedOpportunity.id)}
                                                    >
                                                        Supprimer
                                                    </button>
                                                </div>
                                            </div>
                                        )}
                                    </div>
                                </div>
                            )}
                        </main>
                    </div>
                </div>
            </div>
        </>
    );
}
