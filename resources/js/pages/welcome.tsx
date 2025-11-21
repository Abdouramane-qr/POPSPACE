import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { POPSPACE_CLASSES, PAYS_AFRIQUE } from '@/lib/branding';
import {
    Users,
    TrendingUp,
    DollarSign,
    Target,
    CheckCircle,
    Sparkles,
    Award,
    UserPlus,
    Zap,
} from 'lucide-react';

interface WelcomeProps {
    canRegister?: boolean;
}

export default function Welcome({ canRegister = true }: WelcomeProps) {
    return (
        <>
            <Head title="Bienvenue sur POPSPACE">
                <meta
                    name="description"
                    content="POPSPACE - La plateforme de marketing d'influence pour l'Afrique de l'Ouest. Connectez marques et influenceurs."
                />
            </Head>

            <div className="min-h-screen bg-gradient-to-br from-[#217EFD] to-[#1a66d9]">
                {/* Header */}
                <header className="border-b border-white/20 bg-white/10 backdrop-blur-sm">
                    <div className="container mx-auto flex items-center justify-between px-6 py-4">
                        <div className="flex items-center gap-3">
                            <div className="flex h-12 w-12 items-center justify-center rounded-2xl bg-white shadow-lg">
                                <Sparkles className="h-7 w-7 text-[#217EFD]" />
                            </div>
                            <span className="text-3xl font-bold text-white">
                                POPSPACE
                            </span>
                        </div>

                        <nav className="flex items-center gap-4">
                            <Link href={route('login')}>
                                <Button variant="ghost" className="text-white hover:bg-white/20 hover:text-white">
                                    Connexion
                                </Button>
                            </Link>
                            <Link href="/admin">
                                <Button variant="ghost" className="text-white hover:bg-white/20 hover:text-white">
                                    Admin
                                </Button>
                            </Link>
                            {canRegister && (
                                <Link href={route('register')}>
                                    <Button className="rounded-2xl bg-white font-semibold text-[#217EFD] hover:bg-white/90 hover:shadow-[0_10px_30px_rgba(255,255,255,0.3)]">
                                        Inscription
                                    </Button>
                                </Link>
                            )}
                        </nav>
                    </div>
                </header>

                {/* Hero Section */}
                <section className="container mx-auto px-6 py-20 text-center text-white">
                    <div className="relative">
                        {/* Background animation */}
                        <div className="absolute inset-0 opacity-10">
                            <div className="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(255,255,255,0.3),transparent_70%)] animate-[float_6s_ease-in-out_infinite]" />
                        </div>

                        <div className="relative z-10">
                            <Badge className="mb-6 bg-white/20 text-white hover:bg-white/30 backdrop-blur-sm border-white/30">
                                <Sparkles className="mr-1 h-3 w-3" />
                                7 Pays d'Afrique de l'Ouest
                            </Badge>

                            <h1 className="mb-6 text-6xl font-bold leading-tight md:text-7xl">
                                Plateforme de{' '}
                                <span className="relative">
                                    <span className="relative z-10">marketing d'influence</span>
                                    <span className="absolute bottom-2 left-0 right-0 h-4 bg-white/30 blur-xl" />
                                </span>
                                <br />
                                pour l'Afrique
                            </h1>

                            <p className="mx-auto mb-12 max-w-2xl text-xl text-white/90">
                                Connectez marques et influenceurs. Gérez vos
                                campagnes. Développez votre réseau avec notre système
                                de parrainage unique POPP.
                            </p>

                            <div className="flex flex-col items-center justify-center gap-4 sm:flex-row">
                                <Link href={route('register')}>
                                    <Button
                                        size="lg"
                                        className="w-full rounded-2xl bg-white font-semibold text-[#217EFD] hover:bg-white/90 hover:shadow-[0_15px_35px_rgba(255,255,255,0.4)] sm:w-auto"
                                    >
                                        <UserPlus className="mr-2 h-5 w-5" />
                                        Devenir Influenceur
                                    </Button>
                                </Link>
                                <Link href={route('login')}>
                                    <Button
                                        size="lg"
                                        variant="outline"
                                        className="w-full rounded-2xl border-2 border-white/50 bg-white/10 text-white hover:bg-white/20 hover:border-white backdrop-blur-sm sm:w-auto"
                                    >
                                        <TrendingUp className="mr-2 h-5 w-5" />
                                        Espace POP PARRAIN
                                    </Button>
                                </Link>
                                <Link href="/admin">
                                    <Button
                                        size="lg"
                                        variant="outline"
                                        className="w-full rounded-2xl border-2 border-white text-white hover:bg-white/20 sm:w-auto"
                                    >
                                        <Award className="mr-2 h-5 w-5" />
                                        Accès Admin
                                    </Button>
                                </Link>
                            </div>

                            {/* Stats */}
                            <div className="mt-16 grid gap-8 md:grid-cols-3">
                                <div className="rounded-2xl bg-white/10 p-8 backdrop-blur-sm border border-white/20">
                                    <Users className="mx-auto mb-3 h-10 w-10 text-white" />
                                    <div className="text-4xl font-bold">500+</div>
                                    <div className="text-sm text-white/80">
                                        Influenceurs actifs
                                    </div>
                                </div>
                                <div className="rounded-2xl bg-white/10 p-8 backdrop-blur-sm border border-white/20">
                                    <Target className="mx-auto mb-3 h-10 w-10 text-white" />
                                    <div className="text-4xl font-bold">1000+</div>
                                    <div className="text-sm text-white/80">
                                        Campagnes réussies
                                    </div>
                                </div>
                                <div className="rounded-2xl bg-white/10 p-8 backdrop-blur-sm border border-white/20">
                                    <DollarSign className="mx-auto mb-3 h-10 w-10 text-white" />
                                    <div className="text-4xl font-bold">5M+</div>
                                    <div className="text-sm text-white/80">
                                        FCFA distribués
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Features Section */}
                <section className="bg-white py-20">
                    <div className="container mx-auto px-6">
                        <div className="mb-16 text-center">
                            <h2 className="mb-4 text-5xl font-bold text-gray-900">
                                Trois niveaux d'accès
                            </h2>
                            <p className="text-xl text-gray-600">
                                Une plateforme adaptée à chaque rôle
                            </p>
                        </div>

                        <div className="grid gap-8 md:grid-cols-3">
                            {/* Admin */}
                            <Card className="border-2 border-red-200 bg-white transition-all hover:border-red-400 hover:shadow-[0_20px_60px_rgba(239,68,68,0.2)] hover:-translate-y-2">
                                <CardHeader>
                                    <div className="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-red-500 to-red-600 shadow-lg">
                                        <Award className="h-8 w-8 text-white" />
                                    </div>
                                    <CardTitle className="text-3xl text-gray-900">
                                        Admin
                                    </CardTitle>
                                    <CardDescription className="text-base">
                                        Gestion complète de la plateforme
                                    </CardDescription>
                                </CardHeader>
                                <CardContent>
                                    <ul className="space-y-3">
                                        <li className="flex items-start gap-3">
                                            <CheckCircle className="mt-1 h-5 w-5 flex-shrink-0 text-red-500" />
                                            <span className="text-gray-700">Validation des utilisateurs et profils</span>
                                        </li>
                                        <li className="flex items-start gap-3">
                                            <CheckCircle className="mt-1 h-5 w-5 flex-shrink-0 text-red-500" />
                                            <span className="text-gray-700">Gestion des opportunités et collaborations</span>
                                        </li>
                                        <li className="flex items-start gap-3">
                                            <CheckCircle className="mt-1 h-5 w-5 flex-shrink-0 text-red-500" />
                                            <span className="text-gray-700">Traitement des paiements et retraits</span>
                                        </li>
                                        <li className="flex items-start gap-3">
                                            <CheckCircle className="mt-1 h-5 w-5 flex-shrink-0 text-red-500" />
                                            <span className="text-gray-700">Statistiques et rapports détaillés</span>
                                        </li>
                                    </ul>
                                </CardContent>
                            </Card>

                            {/* POP PARRAIN */}
                            <Card className="border-2 border-[#217EFD] bg-gradient-to-br from-blue-50 to-white transition-all hover:border-[#1a66d9] hover:shadow-[0_20px_60px_rgba(33,126,253,0.3)] hover:-translate-y-2">
                                <CardHeader>
                                    <div className="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-[#217EFD] to-[#1a66d9] shadow-lg">
                                        <TrendingUp className="h-8 w-8 text-white" />
                                    </div>
                                    <CardTitle className="text-3xl text-gray-900">
                                        POP PARRAIN
                                    </CardTitle>
                                    <CardDescription className="text-base">
                                        Référent et gestionnaire de réseau
                                    </CardDescription>
                                </CardHeader>
                                <CardContent>
                                    <ul className="space-y-3">
                                        <li className="flex items-start gap-3">
                                            <CheckCircle className="mt-1 h-5 w-5 flex-shrink-0 text-[#217EFD]" />
                                            <span className="text-gray-700">Génération de codes POPP d'invitation</span>
                                        </li>
                                        <li className="flex items-start gap-3">
                                            <CheckCircle className="mt-1 h-5 w-5 flex-shrink-0 text-[#217EFD]" />
                                            <span className="text-gray-700">Recrutement et gestion des filleuls</span>
                                        </li>
                                        <li className="flex items-start gap-3">
                                            <CheckCircle className="mt-1 h-5 w-5 flex-shrink-0 text-[#217EFD]" />
                                            <span className="text-gray-700">Commission automatique de 10% sur gains filleuls</span>
                                        </li>
                                        <li className="flex items-start gap-3">
                                            <CheckCircle className="mt-1 h-5 w-5 flex-shrink-0 text-[#217EFD]" />
                                            <span className="text-gray-700">Suivi des performances du réseau</span>
                                        </li>
                                    </ul>
                                </CardContent>
                            </Card>

                            {/* Influenceur */}
                            <Card className="border-2 border-green-200 bg-white transition-all hover:border-green-400 hover:shadow-[0_20px_60px_rgba(34,197,94,0.2)] hover:-translate-y-2">
                                <CardHeader>
                                    <div className="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-green-500 to-green-600 shadow-lg">
                                        <Zap className="h-8 w-8 text-white" />
                                    </div>
                                    <CardTitle className="text-3xl text-gray-900">
                                        Influenceur
                                    </CardTitle>
                                    <CardDescription className="text-base">
                                        Créateur de contenu et ambassadeur
                                    </CardDescription>
                                </CardHeader>
                                <CardContent>
                                    <ul className="space-y-3">
                                        <li className="flex items-start gap-3">
                                            <CheckCircle className="mt-1 h-5 w-5 flex-shrink-0 text-green-500" />
                                            <span className="text-gray-700">Inscription avec code POPP obligatoire</span>
                                        </li>
                                        <li className="flex items-start gap-3">
                                            <CheckCircle className="mt-1 h-5 w-5 flex-shrink-0 text-green-500" />
                                            <span className="text-gray-700">Accès aux opportunités de collaboration</span>
                                        </li>
                                        <li className="flex items-start gap-3">
                                            <CheckCircle className="mt-1 h-5 w-5 flex-shrink-0 text-green-500" />
                                            <span className="text-gray-700">Soumission de livrables et suivi</span>
                                        </li>
                                        <li className="flex items-start gap-3">
                                            <CheckCircle className="mt-1 h-5 w-5 flex-shrink-0 text-green-500" />
                                            <span className="text-gray-700">Paiements directs via Mobile Money</span>
                                        </li>
                                    </ul>
                                </CardContent>
                            </Card>
                        </div>
                    </div>
                </section>

                {/* Parrainage Section */}
                <section className="bg-gradient-to-br from-[#217EFD] to-[#1a66d9] py-20 text-white">
                    <div className="container mx-auto px-6">
                        <div className="mb-12 text-center">
                            <h2 className="mb-4 text-5xl font-bold">
                                Système de Parrainage POPP
                            </h2>
                            <p className="text-xl text-white/90">
                                Développez votre réseau et gagnez des commissions
                            </p>
                        </div>

                        <div className="grid gap-8 md:grid-cols-3">
                            <div className="text-center">
                                <div className="mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-white/20 mx-auto backdrop-blur-sm border-2 border-white/30">
                                    <span className="text-4xl font-bold">1</span>
                                </div>
                                <h3 className="mb-3 text-2xl font-bold">
                                    Obtenez votre code POPP
                                </h3>
                                <p className="text-white/80">
                                    Devenez POP PARRAIN et recevez vos codes d'invitation uniques
                                </p>
                            </div>

                            <div className="text-center">
                                <div className="mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-white/20 mx-auto backdrop-blur-sm border-2 border-white/30">
                                    <span className="text-4xl font-bold">2</span>
                                </div>
                                <h3 className="mb-3 text-2xl font-bold">
                                    Invitez des influenceurs
                                </h3>
                                <p className="text-white/80">
                                    Partagez vos codes avec des créateurs de contenu qualifiés
                                </p>
                            </div>

                            <div className="text-center">
                                <div className="mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-white/20 mx-auto backdrop-blur-sm border-2 border-white/30">
                                    <span className="text-4xl font-bold">3</span>
                                </div>
                                <h3 className="mb-3 text-2xl font-bold">
                                    Gagnez 10% de commissions
                                </h3>
                                <p className="text-white/80">
                                    Touchez automatiquement 10% sur chaque gain de vos filleuls
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Countries Footer */}
                <footer className="border-t border-white/20 bg-white/10 py-8 backdrop-blur-sm">
                    <div className="container mx-auto px-6">
                        <div className="mb-6 flex flex-wrap justify-center gap-4">
                            {PAYS_AFRIQUE.map((pays) => (
                                <Badge
                                    key={pays.code}
                                    className="bg-white/20 text-white hover:bg-white/30 backdrop-blur-sm border-white/30 text-base px-4 py-2"
                                >
                                    {pays.emoji} {pays.nom}
                                </Badge>
                            ))}
                        </div>
                        <p className="text-center text-sm text-white/70">
                            © 2025 POPSPACE - Plateforme certifiée pour influenceurs africains
                            <br />
                            Tous droits réservés
                        </p>
                    </div>
                </footer>
            </div>
        </>
    );
}
