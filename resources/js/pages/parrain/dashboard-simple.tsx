import { Head, Link } from '@inertiajs/react';

interface ParrainDashboardProps {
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
}

export default function ParrainDashboard({ stats, masterCode }: ParrainDashboardProps) {
    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
    };

    return (
        <>
            <Head title="Dashboard POP PARRAIN" />

            <div className="min-h-screen bg-gradient-to-br from-purple-50 to-indigo-50">
                {/* Header */}
                <div className="bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg">
                    <div className="container mx-auto px-4 py-6">
                        <div className="flex items-center justify-between">
                            <div className="flex items-center gap-3">
                                <div className="text-3xl">👑</div>
                                <div>
                                    <h1 className="text-2xl font-bold">POP PARRAIN Dashboard</h1>
                                    <p className="text-sm opacity-90">Gérez votre réseau d'influenceurs</p>
                                </div>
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
                    {/* Code POPP Master */}
                    {masterCode && (
                        <div className="mb-6 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-xl shadow-xl p-6 text-white">
                            <div className="flex items-center justify-between">
                                <div>
                                    <div className="text-sm font-semibold mb-1">🎟️ Votre Code POPP Master</div>
                                    <div className="text-3xl font-bold tracking-wider">{masterCode.code}</div>
                                    <div className="text-sm mt-2 opacity-90">
                                        Utilisations: {masterCode.current_uses} | Illimité
                                    </div>
                                </div>
                                <button className="bg-white text-purple-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                                    📋 Copier
                                </button>
                            </div>
                        </div>
                    )}

                    {/* Commissions Cards */}
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div className="bg-white rounded-xl shadow-lg p-6 border-t-4 border-green-500">
                            <div className="text-sm text-gray-600 mb-1">💰 Commissions Totales</div>
                            <div className="text-3xl font-bold text-green-600">
                                {formatCurrency(stats.total_commissions_earned)}
                            </div>
                            <div className="text-xs text-gray-500 mt-2">Depuis le début</div>
                        </div>

                        <div className="bg-white rounded-xl shadow-lg p-6 border-t-4 border-orange-500">
                            <div className="text-sm text-gray-600 mb-1">⏳ En Attente</div>
                            <div className="text-3xl font-bold text-orange-600">
                                {formatCurrency(stats.pending_commissions)}
                            </div>
                            <div className="text-xs text-gray-500 mt-2">À valider par admin</div>
                        </div>

                        <div className="bg-white rounded-xl shadow-lg p-6 border-t-4 border-blue-500">
                            <div className="text-sm text-gray-600 mb-1">📅 Ce Mois</div>
                            <div className="text-3xl font-bold text-blue-600">
                                {formatCurrency(stats.this_month_commissions)}
                            </div>
                            <div className="text-xs text-gray-500 mt-2">Mois en cours</div>
                        </div>
                    </div>

                    {/* Filleuls Stats */}
                    <div className="bg-white rounded-xl shadow-lg p-6 mb-8">
                        <h2 className="text-xl font-bold mb-4 flex items-center gap-2">
                            <span>👥</span> Mon Réseau
                        </h2>
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div className="text-center p-4 bg-blue-50 rounded-lg">
                                <div className="text-3xl font-bold text-blue-600">{stats.total_filleuls}</div>
                                <div className="text-sm text-gray-600 mt-1">Total Filleuls</div>
                            </div>
                            <div className="text-center p-4 bg-green-50 rounded-lg">
                                <div className="text-3xl font-bold text-green-600">{stats.active_filleuls}</div>
                                <div className="text-sm text-gray-600 mt-1">Actifs</div>
                            </div>
                            <div className="text-center p-4 bg-purple-50 rounded-lg">
                                <div className="text-3xl font-bold text-purple-600">
                                    {stats.total_filleuls - stats.active_filleuls}
                                </div>
                                <div className="text-sm text-gray-600 mt-1">En Attente</div>
                            </div>
                        </div>
                    </div>

                    {/* Commission Details */}
                    <div className="bg-white rounded-xl shadow-lg p-6">
                        <h2 className="text-xl font-bold mb-4 flex items-center gap-2">
                            <span>💎</span> Détail des Commissions
                        </h2>
                        <div className="space-y-3">
                            <div className="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                                <span className="font-semibold text-green-800">Payées</span>
                                <span className="text-xl font-bold text-green-600">
                                    {formatCurrency(stats.paid_commissions)}
                                </span>
                            </div>
                            <div className="flex justify-between items-center p-3 bg-orange-50 rounded-lg">
                                <span className="font-semibold text-orange-800">En Attente</span>
                                <span className="text-xl font-bold text-orange-600">
                                    {formatCurrency(stats.pending_commissions)}
                                </span>
                            </div>
                            <div className="flex justify-between items-center p-3 bg-purple-50 rounded-lg border-2 border-purple-300">
                                <span className="font-bold text-purple-800">TOTAL</span>
                                <span className="text-2xl font-bold text-purple-600">
                                    {formatCurrency(stats.total_commissions_earned)}
                                </span>
                            </div>
                        </div>
                    </div>

                    {/* Info Box */}
                    <div className="mt-6 bg-blue-50 border-l-4 border-blue-400 p-4 rounded">
                        <div className="flex items-start gap-2">
                            <span className="text-2xl">ℹ️</span>
                            <div className="text-sm text-blue-800">
                                <p className="font-semibold mb-1">Comment gagner plus de commissions ?</p>
                                <ul className="list-disc list-inside space-y-1">
                                    <li>Partagez votre code POPP avec des influenceurs potentiels</li>
                                    <li>Vous gagnez 10% sur tous leurs gains</li>
                                    <li>Plus vos filleuls sont actifs, plus vous gagnez!</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
