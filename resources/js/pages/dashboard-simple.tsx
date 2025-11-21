import { Head, Link } from '@inertiajs/react';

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
}

export default function Dashboard({ user_status, balance, stats }: DashboardProps) {
    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
    };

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
                    {/* Status Alert */}
                    {user_status === 'pending' && (
                        <div className="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                            <div className="flex items-center gap-2">
                                <span className="text-2xl">⚠️</span>
                                <div>
                                    <p className="font-semibold text-yellow-800">Compte en attente de validation</p>
                                    <p className="text-sm text-yellow-700">
                                        Votre compte sera activé sous 48h par notre équipe.
                                    </p>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Balance Cards */}
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div className="bg-white rounded-xl shadow-lg p-6 border-t-4 border-green-500">
                            <div className="text-sm text-gray-600 mb-1">💰 Solde Disponible</div>
                            <div className="text-3xl font-bold text-green-600">
                                {formatCurrency(balance.available_balance)}
                            </div>
                            {balance.can_withdraw && (
                                <button className="mt-4 w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-lg transition">
                                    Retirer
                                </button>
                            )}
                        </div>

                        <div className="bg-white rounded-xl shadow-lg p-6 border-t-4 border-orange-500">
                            <div className="text-sm text-gray-600 mb-1">⏳ En Attente</div>
                            <div className="text-3xl font-bold text-orange-600">
                                {formatCurrency(balance.pending_balance)}
                            </div>
                            <div className="text-xs text-gray-500 mt-2">En cours de validation</div>
                        </div>

                        <div className="bg-white rounded-xl shadow-lg p-6 border-t-4 border-blue-500">
                            <div className="text-sm text-gray-600 mb-1">📊 Total Gagné</div>
                            <div className="text-3xl font-bold text-blue-600">
                                {formatCurrency(balance.total_earned)}
                            </div>
                            <div className="text-xs text-gray-500 mt-2">Depuis le début</div>
                        </div>
                    </div>

                    {/* Stats Grid */}
                    <div className="bg-white rounded-xl shadow-lg p-6 mb-8">
                        <h2 className="text-xl font-bold mb-4 flex items-center gap-2">
                            <span>📈</span> Mes Statistiques
                        </h2>
                        <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div className="text-center p-4 bg-blue-50 rounded-lg">
                                <div className="text-3xl font-bold text-blue-600">{stats.total_collaborations}</div>
                                <div className="text-sm text-gray-600 mt-1">Collaborations Totales</div>
                            </div>
                            <div className="text-center p-4 bg-green-50 rounded-lg">
                                <div className="text-3xl font-bold text-green-600">{stats.active_collaborations}</div>
                                <div className="text-sm text-gray-600 mt-1">En Cours</div>
                            </div>
                            <div className="text-center p-4 bg-purple-50 rounded-lg">
                                <div className="text-3xl font-bold text-purple-600">{stats.completed_collaborations}</div>
                                <div className="text-sm text-gray-600 mt-1">Terminées</div>
                            </div>
                            <div className="text-center p-4 bg-orange-50 rounded-lg">
                                <div className="text-3xl font-bold text-orange-600">{stats.total_applications}</div>
                                <div className="text-sm text-gray-600 mt-1">Candidatures</div>
                            </div>
                        </div>
                    </div>

                    {/* Quick Actions */}
                    <div className="bg-white rounded-xl shadow-lg p-6">
                        <h2 className="text-xl font-bold mb-4 flex items-center gap-2">
                            <span>🚀</span> Actions Rapides
                        </h2>
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <button className="p-4 border-2 border-blue-200 hover:border-blue-400 rounded-lg transition text-left">
                                <div className="text-2xl mb-2">🎯</div>
                                <div className="font-semibold">Voir les Opportunités</div>
                                <div className="text-sm text-gray-500">Découvrir les campagnes</div>
                            </button>
                            <button className="p-4 border-2 border-green-200 hover:border-green-400 rounded-lg transition text-left">
                                <div className="text-2xl mb-2">💼</div>
                                <div className="font-semibold">Mes Collaborations</div>
                                <div className="text-sm text-gray-500">Gérer mes projets</div>
                            </button>
                            <button className="p-4 border-2 border-purple-200 hover:border-purple-400 rounded-lg transition text-left">
                                <div className="text-2xl mb-2">👤</div>
                                <div className="font-semibold">Mon Profil</div>
                                <div className="text-sm text-gray-500">Mettre à jour</div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
