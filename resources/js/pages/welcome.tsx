import { Head, Link, useForm, usePage } from '@inertiajs/react';
import { type FormEvent } from 'react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { POPSPACE_CLASSES, PAYS_AFRIQUE } from '@/lib/branding';
import { type SharedData } from '@/types';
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
    Building2,
} from 'lucide-react';

interface WelcomeProps {
    canRegister?: boolean;
}

export default function Welcome({ canRegister = true }: WelcomeProps) {
    const { flash } = usePage<SharedData>().props;
    const { data, setData, post, processing, errors, reset } = useForm({
        name: '',
        email: '',
        phone: '',
        type: 'brand' as 'brand' | 'influencer' | 'parrain',
    });

    const submitLead = (e: FormEvent) => {
        e.preventDefault();
        post(route('leads.store'), {
            onSuccess: () => reset(),
        });
    };

    return (
        <>
            <Head title="Bienvenue sur POPSPACE">
                <meta
                    name="description"
                    content="POPSPACE - La plateforme de marketing d'influence pour l'Afrique de l'Ouest. Connectez marques et posteurs."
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
                                Connectez marques et posteurs. Gérez vos
                                campagnes. Développez votre réseau avec notre système
                                de parrainage unique POPP.
                            </p>

                            <div className="flex flex-col items-center justify-center gap-6 sm:flex-row">
                                <div className="flex flex-col gap-3 rounded-2xl bg-white/10 p-4 backdrop-blur-sm border border-white/20">
                                    <p className="text-sm uppercase tracking-wide text-white/70">Je suis une marque</p>
                                    <div className="flex gap-3">
                                        <Link href={route('login')}>
                                            <Button
                                                size="lg"
                                                className="w-full rounded-2xl bg-white font-semibold text-[#217EFD] hover:bg-white/90 hover:shadow-[0_15px_35px_rgba(255,255,255,0.4)]"
                                            >
                                                <Building2 className="mr-2 h-5 w-5" />
                                                Lancer une campagne
                                            </Button>
                                        </Link>
                                    </div>
                                    <p className="text-xs text-white/70">Accédez au tableau de bord campagne.</p>
                                </div>
                                <div className="flex flex-col gap-3 rounded-2xl bg-white/10 p-4 backdrop-blur-sm border border-white/20">
                                    <p className="text-sm uppercase tracking-wide text-white/70">Je suis posteur</p>
                                    <div className="flex gap-3">
                                        <Link href={route('register')}>
                                            <Button
                                                size="lg"
                                                className="w-full rounded-2xl bg-[#F9F9FF] font-semibold text-[#217EFD] hover:bg-white/90 hover:shadow-[0_15px_35px_rgba(255,255,255,0.35)]"
                                            >
                                                <UserPlus className="mr-2 h-5 w-5" />
                                                Rejoindre POPSPACE
                                            </Button>
                                        </Link>
                                    </div>
                                    <p className="text-xs text-white/70">Inscription par code POPP, paiement Mobile Money.</p>
                                </div>
                            </div>

                            {/* Stats */}
                            <div className="mt-16 grid gap-8 md:grid-cols-3">
                                <div className="rounded-2xl bg-white/10 p-8 backdrop-blur-sm border border-white/20">
                                    <Users className="mx-auto mb-3 h-10 w-10 text-white" />
                                    <div className="text-4xl font-bold">500+</div>
                                    <div className="text-sm text-white/80">
                                        Posteurs actifs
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

                            {/* Logos brands */}
                            <div className="mt-10 flex flex-wrap items-center justify-center gap-3 text-white/80">
                                {['Orange Money', 'Canal+', 'UBA', 'Moov Africa', 'Société Générale'].map((brand) => (
                                    <div
                                        key={brand}
                                        className="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm backdrop-blur-sm"
                                    >
                                        {brand}
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </section>

                {/* Section capture leads */}
                <section className="bg-gradient-to-br from-white via-white to-blue-50 py-16">
                    <div className="container mx-auto px-6">
                        <div className="grid gap-8 lg:grid-cols-[1.3fr_1fr]">
                            <div>
                                <h2 className="text-4xl font-bold text-gray-900">Prêt à rejoindre POPSPACE ?</h2>
                                <p className="mt-3 text-lg text-gray-600">
                                    On active les comptes en direct : passez au bureau ou laissez vos coordonnées pour un rappel.
                                    Le recrutement se fait par parrainage et rendez-vous.
                                </p>
                                <div className="mt-6 flex flex-wrap gap-3 text-sm text-gray-600">
                                    <span className="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-2 text-[#1a66d9]">
                                        <Sparkles className="h-4 w-4" /> Activation en bureau ou parrainage
                                    </span>
                                    <span className="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-2 text-green-700">
                                        <CheckCircle className="h-4 w-4" /> Paiement Mobile Money
                                    </span>
                                    <span className="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-2 text-amber-700">
                                        <Target className="h-4 w-4" /> Briefs et reporting inclus
                                    </span>
                                    <span className="inline-flex items-center gap-2 rounded-full bg-gray-100 px-3 py-2 text-gray-700">
                                        <Building2 className="h-4 w-4" /> Bureau : Ouaga, Zone 4, lun-ven 9h-17h
                                    </span>
                                </div>
                            </div>
                            <div className="rounded-2xl bg-white p-6 shadow-lg ring-1 ring-gray-100">
                                {flash?.success && (
                                    <div className="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                                        {flash.success}
                                    </div>
                                )}
                                <form className="space-y-4" onSubmit={submitLead}>
                                    <div>
                                        <label className="text-sm font-semibold text-gray-700">Nom complet</label>
                                        <input
                                            type="text"
                                            className="mt-1 w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-[#217EFD] focus:ring-2 focus:ring-[#217EFD]/20"
                                            placeholder="Votre nom"
                                            value={data.name}
                                            onChange={(e) => setData('name', e.target.value)}
                                        />
                                        {errors.name && <p className="mt-1 text-xs text-red-600">{errors.name}</p>}
                                    </div>
                                    <div className="grid gap-4 md:grid-cols-2">
                                        <div>
                                            <label className="text-sm font-semibold text-gray-700">Email</label>
                                            <input
                                                type="email"
                                                className="mt-1 w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-[#217EFD] focus:ring-2 focus:ring-[#217EFD]/20"
                                                placeholder="vous@example.com"
                                                value={data.email}
                                                onChange={(e) => setData('email', e.target.value)}
                                            />
                                            {errors.email && <p className="mt-1 text-xs text-red-600">{errors.email}</p>}
                                        </div>
                                        <div>
                                            <label className="text-sm font-semibold text-gray-700">Téléphone</label>
                                            <input
                                                type="tel"
                                                className="mt-1 w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-[#217EFD] focus:ring-2 focus:ring-[#217EFD]/20"
                                                placeholder="+226 ..."
                                                value={data.phone}
                                                onChange={(e) => setData('phone', e.target.value)}
                                            />
                                            {errors.phone && <p className="mt-1 text-xs text-red-600">{errors.phone}</p>}
                                        </div>
                                    </div>
                                    <div>
                                        <label className="text-sm font-semibold text-gray-700">Je suis</label>
                                        <select
                                            className="mt-1 w-full rounded-xl border border-gray-200 px-4 py-2 text-sm focus:border-[#217EFD] focus:ring-2 focus:ring-[#217EFD]/20"
                                            value={data.type}
                                            onChange={(e) =>
                                                setData('type', e.target.value as 'brand' | 'influencer' | 'parrain')
                                            }
                                        >
                                            <option value="brand">Une marque / agence</option>
                                            <option value="influencer">Un posteur</option>
                                            <option value="parrain">Un POP Parrain</option>
                                        </select>
                                        {errors.type && <p className="mt-1 text-xs text-red-600">{errors.type}</p>}
                                    </div>
                                    <Button
                                        type="submit"
                                        disabled={processing}
                                        className="w-full rounded-xl bg-[#217EFD] text-white hover:bg-[#1a66d9] disabled:opacity-70"
                                    >
                                        Être recontacté
                                    </Button>
                                    <p className="text-xs text-gray-500">
                                        En soumettant, vous acceptez d’être contacté par POPSPACE (email ou téléphone).
                                    </p>
                                </form>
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

                            {/* Posteur */}
                            <Card className="border-2 border-green-200 bg-white transition-all hover:border-green-400 hover:shadow-[0_20px_60px_rgba(34,197,94,0.2)] hover:-translate-y-2">
                                <CardHeader>
                                    <div className="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-green-500 to-green-600 shadow-lg">
                                        <Zap className="h-8 w-8 text-white" />
                                    </div>
                                    <CardTitle className="text-3xl text-gray-900">
                                        Posteur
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
                                    Invitez des posteurs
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
                            © 2025 POPSPACE - Plateforme certifiée pour posteurs africains
                            <br />
                            Tous droits réservés
                        </p>
                    </div>
                </footer>
            </div>
        </>
    );
}
