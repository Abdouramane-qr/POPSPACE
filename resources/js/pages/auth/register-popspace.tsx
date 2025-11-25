import { Head, useForm } from '@inertiajs/react';
import { FormEventHandler, useState } from 'react';
import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Sparkles, CheckCircle2, XCircle } from 'lucide-react';

// Logos des réseaux sociaux en SVG
const SnapchatIcon = ({ className }: { className?: string }) => (
    <svg className={className} viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
        <path d="M12.206.793c.99 0 4.347.276 5.93 3.821.529 1.193.403 3.219.299 4.847l-.003.06c-.012.18-.022.345-.03.51.075.045.203.09.401.09.3 0 .73-.127 1.23-.127.853 0 1.681.407 2.104.989.42.581.598 1.338.33 2.065-.344.918-1.32 1.418-2.18 1.658-.065.018-.133.034-.198.05-.788.19-1.403.472-1.615 1.068-.105.29-.058.646.09 1.075l.02.053c.5 1.31 1.223 3.207 3.036 3.464.384.054.603.309.603.532 0 .335-.359.534-.695.534-.254 0-.48-.058-.672-.098l-.014-.003c-.528-.114-1.001-.217-1.515-.217-.545 0-1.113.118-1.73.397-.992.45-1.946.845-3.166.845-.663 0-1.293-.177-1.908-.347-.607-.168-1.21-.334-1.834-.334-.625 0-1.228.166-1.834.334-.616.17-1.246.347-1.909.347-1.22 0-2.174-.395-3.165-.845-.618-.279-1.186-.397-1.73-.397-.515 0-.988.103-1.516.217l-.013.003c-.193.04-.419.098-.673.098-.336 0-.695-.2-.695-.534 0-.223.219-.478.603-.532 1.813-.257 2.536-2.154 3.036-3.464l.02-.053c.147-.429.194-.785.09-1.075-.212-.596-.827-.878-1.616-1.068-.065-.016-.132-.032-.197-.05-.86-.24-1.836-.74-2.18-1.658-.269-.727-.09-1.484.33-2.065.423-.582 1.25-.989 2.104-.989.5 0 .93.127 1.23.127.198 0 .326-.045.401-.09-.008-.165-.018-.33-.03-.51l-.003-.06c-.104-1.628-.23-3.654.299-4.847C7.86 1.07 11.216.793 12.206.793z"/>
    </svg>
);

const WhatsAppIcon = ({ className }: { className?: string }) => (
    <svg className={className} viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
    </svg>
);

const InstagramIcon = ({ className }: { className?: string }) => (
    <svg className={className} viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
    </svg>
);

const FacebookIcon = ({ className }: { className?: string }) => (
    <svg className={className} viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
    </svg>
);

const phoneRegex = /^\+?[0-9\s]{7,20}$/;
const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
const pseudoRegex = /^[a-zA-Z0-9_-]+$/;
const allowedCountries = ['BF', 'CI', 'ML', 'SN', 'NE', 'TG', 'BJ'];

interface RegisterFormData {
    // Étape 1: Code POPP
    invitation_code: string;

    // Étape 2: Données personnelles
    nom: string;
    prenoms: string;
    email: string;
    telephone: string;
    pays: string;
    ville: string;
    quartier: string;
    annee_naissance: string;
    residence: string;
    pseudonyme: string;
    password: string;
    password_confirmation: string;

    // Étape 3: Données professionnelles
    statut_professionnel: string;
    domaine: string;

    // Étape 4: Réseaux sociaux
    has_snapchat: boolean;
    snapchat_username: string;
    snapchat_screenshot: File | null;

    has_whatsapp: boolean;
    whatsapp_number: string;
    whatsapp_screenshot: File | null;

    has_instagram: boolean;
    instagram_username: string;
    instagram_screenshot: File | null;

    has_facebook: boolean;
    facebook_username: string;
    facebook_screenshot: File | null;

    // Étape 5: Paiement
    numero_mobile_money: string;
    accept_terms: boolean;
    newsletter: boolean;
}

export default function RegisterMultiStep() {
    const [currentStep, setCurrentStep] = useState(1);
    const totalSteps = 5;

    const [codeValid, setCodeValid] = useState<boolean | null>(null);
    const [parrainInfo, setParrainInfo] = useState<string>('');
    const [submitMessage, setSubmitMessage] = useState<{ type: 'success' | 'error'; text: string } | null>(null);

    const { data, setData, post, processing, errors, reset } = useForm<RegisterFormData>({
        invitation_code: '',
        nom: '',
        prenoms: '',
        email: '',
        telephone: '',
        pays: 'BF',
        ville: '',
        quartier: '',
        annee_naissance: '',
        residence: '',
        pseudonyme: '',
        password: '',
        password_confirmation: '',
        statut_professionnel: '',
        domaine: '',
        has_snapchat: false,
        snapchat_username: '',
        snapchat_screenshot: null,
        has_whatsapp: false,
        whatsapp_number: '',
        whatsapp_screenshot: null,
        has_instagram: false,
        instagram_username: '',
        instagram_screenshot: null,
        has_facebook: false,
        facebook_username: '',
        facebook_screenshot: null,
        numero_mobile_money: '',
        accept_terms: false,
        newsletter: false,
    });

    const normalizeCode = (code: string) => code.replace(/\s+/g, '').toUpperCase();

    const verifyInvitationCode = async (rawCode: string) => {
        const code = normalizeCode(rawCode);
        if (code.length < 5) {
            setCodeValid(null);
            return;
        }

        try {
            const response = await fetch('/api/auth/verify-invitation-code', {
                method: 'POST',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-XSRF-TOKEN':
                        (document.cookie.match(/XSRF-TOKEN=([^;]+)/)?.[1] &&
                            decodeURIComponent(document.cookie.match(/XSRF-TOKEN=([^;]+)/)![1])) ||
                        '',
                },
                body: JSON.stringify({ code }),
            });

            const result = await response.json();

            if (response.ok && result.valid) {
                setCodeValid(true);
                setParrainInfo(`Parrain: ${result.parrain.pseudonyme}`);
            } else {
                setCodeValid(false);
                setParrainInfo('');
            }
        } catch (error) {
            setCodeValid(false);
            setParrainInfo('');
        }
    };

    const [validationError, setValidationError] = useState<string | null>(null);

    const getStepValidationError = (step: number): string | null => {
        switch (step) {
            case 1:
                if (!(codeValid === true && normalizeCode(data.invitation_code).length > 0)) {
                    return 'Veuillez entrer un code d\'invitation valide.';
                }
                return null;
            case 2:
                if (
                    !(
                        data.nom &&
                        data.prenoms &&
                        data.email &&
                        data.telephone &&
                        data.pays &&
                        data.ville &&
                        data.quartier &&
                        data.annee_naissance &&
                        data.residence &&
                        data.pseudonyme &&
                        data.password &&
                        data.password_confirmation
                    )
                ) {
                    return 'Veuillez remplir tous les champs obligatoires (nom, prénom, email, téléphone...).';
                }
                if (!allowedCountries.includes(data.pays)) {
                    return 'Pays non supporté.';
                }
                if (!phoneRegex.test(data.telephone)) {
                    return 'Téléphone invalide (+XXXXXXXX).';
                }
                if (!pseudoRegex.test(data.pseudonyme)) {
                    return 'Pseudonyme: lettres/chiffres/underscore/tiret uniquement.';
                }
                if (!passwordRegex.test(data.password)) {
                    return 'Mot de passe: 8+ caractères avec majuscule, minuscule et chiffre.';
                }
                if (data.password !== data.password_confirmation) {
                    return 'Les mots de passe doivent correspondre.';
                }
                return null;
            case 3:
                if (!(data.statut_professionnel && data.domaine)) {
                    return 'Veuillez renseigner votre statut professionnel et votre domaine.';
                }
                return null;
            case 4:
                return null; // réseaux sociaux optionnels ici
            case 5:
                if (!(data.numero_mobile_money && data.accept_terms)) {
                    return 'Numéro Mobile Money et acceptation des CGU requis.';
                }
                return null;
            default:
                return 'Étape inconnue.';
        }
    };

    const validateStep = (step: number): boolean => {
        const error = getStepValidationError(step);
        if (error) {
            setValidationError(error);
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return false;
        }

        setValidationError(null);
        return true;
    };

    const isStepValid = (step: number): boolean => getStepValidationError(step) === null;

    const nextStep = () => {
        if (!validateStep(currentStep)) {
            return;
        }

        if (currentStep < totalSteps) {
            setCurrentStep(currentStep + 1);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    };

    const prevStep = () => {
        if (currentStep > 1) {
            setCurrentStep(currentStep - 1);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    };

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        setSubmitMessage(null);

        if (!validateStep(currentStep)) {
            setSubmitMessage({ type: 'error', text: 'Veuillez remplir tous les champs obligatoires avant de soumettre.' });
            return;
        }

        post(route('register'), {
            onSuccess: () => {
                setSubmitMessage({ type: 'success', text: 'Inscription réussie ! Vous allez être redirigé...' });
            },
            onError: (errors) => {
                const errorMessage = Object.values(errors)[0] as string || 'Une erreur est survenue lors de l\'inscription.';
                setSubmitMessage({ type: 'error', text: errorMessage });
            },
            onFinish: () => reset('password', 'password_confirmation'),
        });
    };

    const progressPercentage = (currentStep / totalSteps) * 100;

    const getDomainLabel = () => {
        switch (data.statut_professionnel) {
            case 'eleve':
                return "Nom de l'établissement";
            case 'entrepreneur':
                return "Secteur d'activité";
            case 'fonctionnaire':
                return 'Fonction ou poste';
            default:
                return 'Domaine spécifique';
        }
    };

    const getDomainPlaceholder = () => {
        switch (data.statut_professionnel) {
            case 'eleve':
                return "Ex: Université Joseph Ki-Zerbo, Lycée Mixte de Gounghin";
            case 'entrepreneur':
                return 'Ex: Commerce, Technologie, Mode, Beauté, Agriculture';
            case 'fonctionnaire':
                return 'Ex: Enseignant, Administrateur, Agent technique';
            default:
                return 'Spécifiez selon votre statut';
        }
    };

    return (
        <div className="min-h-screen bg-gradient-to-br from-[#217EFD] to-[#1a66d9] p-5">
            <Head title="Inscription Influenceur" />

            <div className="mx-auto max-w-4xl">
                {/* Container principal */}
                <div className="overflow-hidden rounded-[25px] bg-white shadow-2xl">
                    {/* Barre de gradient animée en haut */}
                    <div className="h-1.5 bg-gradient-to-r from-[#217EFD] via-[#1a66d9] to-[#217EFD] bg-[length:200%_100%] animate-[shimmer_3s_ease-in-out_infinite]" />

                    {/* Header */}
                    <div className="relative overflow-hidden bg-gradient-to-br from-[#217EFD] to-[#1a66d9] px-10 py-10 text-center text-white">
                        <div className="absolute inset-0 opacity-10">
                            <div className="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(255,255,255,0.3),transparent_70%)] animate-[float_6s_ease-in-out_infinite]" />
                        </div>
                        <div className="relative z-10 flex items-center justify-center gap-3">
                            <Sparkles className="h-8 w-8" />
                            <h1 className="text-5xl font-bold">POPSPACE</h1>
                        </div>
                        <p className="relative z-10 mt-2 text-lg opacity-90">
                            Rejoignez la communauté des influenceurs
                        </p>
                    </div>

                    {/* Barre de progression */}
                    <div className="bg-gray-100 px-10">
                        <div className="h-2 overflow-hidden bg-gray-100">
                            <div
                                className="h-full bg-gradient-to-r from-[#217EFD] to-[#1a66d9] transition-all duration-500 ease-out"
                                style={{ width: `${progressPercentage}%` }}
                            />
                        </div>
                    </div>

                    {/* Indicateurs d'étapes */}
                    <div className="flex justify-between bg-gray-100 px-10 py-5">
                        {[
                            { num: 1, label: "Code d'accès" },
                            { num: 2, label: 'Données personnelles' },
                            { num: 3, label: 'Professionnel' },
                            { num: 4, label: 'Réseaux sociaux' },
                            { num: 5, label: 'Paiement' },
                        ].map((step, index) => (
                            <div key={step.num} className="relative flex flex-1 flex-col items-center">
                                {index < 4 && (
                                    <div
                                        className={`absolute left-[50%] top-[15px] h-0.5 w-full ${
                                            step.num < currentStep ? 'bg-green-500' : 'bg-gray-300'
                                        }`}
                                    />
                                )}
                                <div
                                    className={`relative z-10 flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold text-white transition-all ${
                                        step.num === currentStep
                                            ? 'scale-125 bg-[#217EFD] shadow-[0_0_0_4px_rgba(33,126,253,0.2)]'
                                            : step.num < currentStep
                                              ? 'bg-green-500'
                                              : 'bg-gray-400'
                                    }`}
                                >
                                    {step.num < currentStep ? '✓' : step.num}
                                </div>
                                <div
                                    className={`mt-2 text-center text-xs font-medium ${
                                        step.num === currentStep
                                            ? 'text-[#217EFD]'
                                            : 'text-gray-500'
                                    }`}
                                >
                                    {step.label}
                                </div>
                            </div>
                        ))}
                    </div>

                    {/* Contenu du formulaire */}
                    <form onSubmit={submit} className="p-12">
                        {/* Message d'erreur de validation */}
                        {validationError && (
                            <div className="mb-6 rounded-2xl border-2 border-red-500 bg-red-50 p-4 flex items-start gap-3">
                                <XCircle className="h-6 w-6 text-red-600 flex-shrink-0" />
                                <p className="text-sm font-medium text-red-800">
                                    {validationError}
                                </p>
                            </div>
                        )}

                        {/* Étape 1: Code POPP */}
                        {currentStep === 1 && (
                            <div className="animate-[slideIn_0.4s_ease-out]">
                                <div className="mb-4 flex items-center gap-4 text-4xl font-bold text-[#217EFD]">
                                    🔐 Code d'accès POPP
                                </div>
                                <p className="mb-10 text-lg leading-relaxed text-gray-600">
                                    Entrez le code d'invitation que vous avez reçu pour rejoindre la
                                    communauté POPSPACE. Ce code garantit la qualité de notre réseau
                                    d'influenceurs.
                                </p>

                                <div className="mb-8">
                                    <Label htmlFor="invitation_code" className="text-base font-semibold">
                                        Code POPP <span className="text-red-500">*</span>
                                    </Label>
                                    <div className="relative mt-2">
                                        <Input
                                            id="invitation_code"
                                            type="text"
                                            required
                                            autoFocus
                                            value={data.invitation_code}
                                            onChange={(e) => {
                                                const normalized = normalizeCode(e.target.value);
                                                setData('invitation_code', normalized);
                                                verifyInvitationCode(normalized);
                                            }}
                                            placeholder="POPP2025-XXXXX"
                                            className={`h-14 rounded-2xl border-2 text-base transition-all ${
                                                codeValid === true
                                                    ? 'border-green-500 focus:shadow-[0_0_0_4px_rgba(34,197,94,0.1)]'
                                                    : codeValid === false
                                                      ? 'border-red-500'
                                                      : 'border-gray-200 focus:border-[#217EFD] focus:shadow-[0_0_0_4px_rgba(33,126,253,0.1)]'
                                            }`}
                                        />
                                        {codeValid === true && (
                                            <span className="absolute right-4 top-4 text-xl text-green-500">
                                                ✓
                                            </span>
                                        )}
                                    </div>
                                    {parrainInfo && (
                                        <p className="mt-2 text-sm text-green-600">{parrainInfo}</p>
                                    )}
                                    <p className="mt-2 text-sm italic text-gray-400">
                                        Code alphanumérique de 12 caractères minimum
                                    </p>
                                    <InputError message={errors.invitation_code} />
                                </div>

                                <div className="mt-12 flex gap-6">
                                    <Button
                                        type="button"
                                        onClick={() => window.history.back()}
                                        className="flex-1 h-14 rounded-2xl bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-semibold hover:from-gray-200 hover:to-gray-300"
                                    >
                                        ← Retour à la connexion
                                    </Button>
                                    <Button
                                        type="button"
                                        onClick={nextStep}
                                        disabled={!isStepValid(1)}
                                        className="flex-1 h-14 rounded-2xl bg-gradient-to-r from-[#217EFD] to-[#1a66d9] font-semibold hover:shadow-[0_10px_30px_rgba(33,126,253,0.4)]"
                                    >
                                        Vérifier et continuer →
                                    </Button>
                                </div>
                            </div>
                        )}

                        {/* Étape 2: Données personnelles */}
                        {currentStep === 2 && (
                            <div className="animate-[slideIn_0.4s_ease-out]">
                                <div className="mb-4 flex items-center gap-4 text-4xl font-bold text-[#217EFD]">
                                    👤 Vos informations personnelles
                                </div>
                                <p className="mb-10 text-lg leading-relaxed text-gray-600">
                                    Ces informations nous permettent de créer votre profil et de vous
                                    identifier de manière unique sur la plateforme.
                                </p>

                                <div className="grid grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <Label htmlFor="nom" className="font-semibold">
                                            Nom <span className="text-red-500">*</span>
                                        </Label>
                                        <Input
                                            id="nom"
                                            value={data.nom}
                                            onChange={(e) => setData('nom', e.target.value)}
                                            placeholder="Ouédraogo"
                                            className="mt-2 h-14 rounded-2xl border-2"
                                            required
                                        />
                                        <InputError message={errors.nom} />
                                    </div>
                                    <div>
                                        <Label htmlFor="prenoms" className="font-semibold">
                                            Prénom(s) <span className="text-red-500">*</span>
                                        </Label>
                                        <Input
                                            id="prenoms"
                                            value={data.prenoms}
                                            onChange={(e) => setData('prenoms', e.target.value)}
                                            placeholder="Aminata Marie"
                                            className="mt-2 h-14 rounded-2xl border-2"
                                            required
                                        />
                                        <InputError message={errors.prenoms} />
                                    </div>
                                </div>

                                <div className="mb-6">
                                    <Label htmlFor="email" className="font-semibold">
                                        Adresse e-mail <span className="text-red-500">*</span>
                                    </Label>
                                    <Input
                                        id="email"
                                        type="email"
                                        value={data.email}
                                        onChange={(e) => setData('email', e.target.value)}
                                        placeholder="aminata@exemple.com"
                                        className="mt-2 h-14 rounded-2xl border-2"
                                        required
                                    />
                                    <p className="mt-2 text-sm italic text-gray-400">
                                        Utilisée pour les notifications importantes
                                    </p>
                                    <InputError message={errors.email} />
                                </div>

                                <div className="mb-6">
                                    <Label htmlFor="telephone" className="font-semibold">
                                        Numéro de téléphone <span className="text-red-500">*</span>
                                    </Label>
                                    <Input
                                        id="telephone"
                                        type="tel"
                                        value={data.telephone}
                                        onChange={(e) => setData('telephone', e.target.value)}
                                        placeholder="+226 XX XX XX XX"
                                        className="mt-2 h-14 rounded-2xl border-2"
                                        required
                                    />
                                    <p className="mt-2 text-sm italic text-gray-400">
                                        Utilisé pour la connexion à votre compte
                                    </p>
                                    <InputError message={errors.telephone} />
                                </div>

                                <div className="grid grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <Label htmlFor="pays" className="font-semibold">
                                            Pays <span className="text-red-500">*</span>
                                        </Label>
                                        <Select
                                            value={data.pays}
                                            onValueChange={(value) => setData('pays', value)}
                                        >
                                            <SelectTrigger className="mt-2 h-14 rounded-2xl border-2">
                                                <SelectValue placeholder="Sélectionnez" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem value="BF">🇧🇫 Burkina Faso</SelectItem>
                                                <SelectItem value="CI">🇨🇮 Côte d'Ivoire</SelectItem>
                                                <SelectItem value="ML">🇲🇱 Mali</SelectItem>
                                                <SelectItem value="SN">🇸🇳 Sénégal</SelectItem>
                                                <SelectItem value="NE">🇳🇪 Niger</SelectItem>
                                                <SelectItem value="TG">🇹🇬 Togo</SelectItem>
                                                <SelectItem value="BJ">🇧🇯 Bénin</SelectItem>
                                            </SelectContent>
                                        </Select>
                                        <InputError message={errors.pays} />
                                    </div>
                                    <div>
                                        <Label htmlFor="ville" className="font-semibold">
                                            Ville <span className="text-red-500">*</span>
                                        </Label>
                                        <Input
                                            id="ville"
                                            value={data.ville}
                                            onChange={(e) => setData('ville', e.target.value)}
                                            placeholder="Ouagadougou"
                                            className="mt-2 h-14 rounded-2xl border-2"
                                            required
                                        />
                                        <InputError message={errors.ville} />
                                    </div>
                                </div>

                                <div className="grid grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <Label htmlFor="quartier" className="font-semibold">
                                            Quartier/Secteur <span className="text-red-500">*</span>
                                        </Label>
                                        <Select
                                            value={data.quartier}
                                            onValueChange={(value) => setData('quartier', value)}
                                        >
                                            <SelectTrigger className="mt-2 h-14 rounded-2xl border-2">
                                                <SelectValue placeholder="Sélectionnez votre quartier" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem value="Gounghin">Gounghin</SelectItem>
                                                <SelectItem value="Wemtenga">Wemtenga</SelectItem>
                                                <SelectItem value="Cissin">Cissin</SelectItem>
                                                <SelectItem value="Dassasgho">Dassasgho</SelectItem>
                                                <SelectItem value="Kalgondin">Kalgondin</SelectItem>
                                                <SelectItem value="Tampouy">Tampouy</SelectItem>
                                                <SelectItem value="Paspanga">Paspanga</SelectItem>
                                                <SelectItem value="Zogona">Zogona</SelectItem>
                                                <SelectItem value="Somgandé">Somgandé</SelectItem>
                                                <SelectItem value="Ouaga 2000">Ouaga 2000</SelectItem>
                                                <SelectItem value="Zone du Bois">Zone du Bois</SelectItem>
                                                <SelectItem value="Kossodo">Kossodo</SelectItem>
                                                <SelectItem value="Boulmiougou">Boulmiougou</SelectItem>
                                                <SelectItem value="Bogodogo">Bogodogo</SelectItem>
                                                <SelectItem value="Nongr-Massom">Nongr-Massom</SelectItem>
                                                <SelectItem value="Sig-Nonghin">Sig-Nonghin</SelectItem>
                                                <SelectItem value="Autre">Autre</SelectItem>
                                            </SelectContent>
                                        </Select>
                                        <InputError message={errors.quartier} />
                                    </div>
                                    <div>
                                        <Label htmlFor="annee_naissance" className="font-semibold">
                                            Année de naissance <span className="text-red-500">*</span>
                                        </Label>
                                        <Input
                                            id="annee_naissance"
                                            type="number"
                                            min="1960"
                                            max="2006"
                                            value={data.annee_naissance}
                                            onChange={(e) => setData('annee_naissance', e.target.value)}
                                            placeholder="1995"
                                            className="mt-2 h-14 rounded-2xl border-2"
                                            required
                                        />
                                        <InputError message={errors.annee_naissance} />
                                    </div>
                                </div>

                                <div className="mb-6">
                                    <Label htmlFor="residence" className="font-semibold">
                                        Adresse de résidence complète <span className="text-red-500">*</span>
                                    </Label>
                                    <textarea
                                        id="residence"
                                        value={data.residence}
                                        onChange={(e) => setData('residence', e.target.value)}
                                        placeholder="Ex: Secteur 15, Rue 15.50, Porte 425, près de l'école primaire"
                                        className="mt-2 w-full rounded-2xl border-2 border-gray-200 p-4 text-base focus:border-[#217EFD] focus:shadow-[0_0_0_4px_rgba(33,126,253,0.1)] focus:outline-none"
                                        rows={3}
                                        required
                                    />
                                    <InputError message={errors.residence} />
                                </div>

                                <div className="grid grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <Label htmlFor="pseudonyme" className="font-semibold">
                                            Pseudonyme <span className="text-red-500">*</span>
                                        </Label>
                                        <Input
                                            id="pseudonyme"
                                            value={data.pseudonyme}
                                            onChange={(e) => setData('pseudonyme', e.target.value)}
                                            placeholder="@aminata_bf"
                                            className="mt-2 h-14 rounded-2xl border-2"
                                            required
                                        />
                                        <p className="mt-2 text-sm italic text-gray-400">
                                            Ce sera votre identifiant unique sur POPSPACE
                                        </p>
                                        <InputError message={errors.pseudonyme} />
                                    </div>
                                    <div>
                                        <Label htmlFor="password" className="font-semibold">
                                            Mot de passe <span className="text-red-500">*</span>
                                        </Label>
                                        <Input
                                            id="password"
                                            type="password"
                                            value={data.password}
                                            onChange={(e) => setData('password', e.target.value)}
                                            placeholder="••••••••••"
                                            className="mt-2 h-14 rounded-2xl border-2"
                                            required
                                        />
                                        <p className="mt-2 text-sm italic text-gray-400">
                                            Au moins 8 caractères avec chiffres et lettres
                                        </p>
                                        <InputError message={errors.password} />
                                    </div>
                                </div>

                                <div className="mb-6">
                                    <Label htmlFor="password_confirmation" className="font-semibold">
                                        Confirmez le mot de passe <span className="text-red-500">*</span>
                                    </Label>
                                    <Input
                                        id="password_confirmation"
                                        type="password"
                                        value={data.password_confirmation}
                                        onChange={(e) => setData('password_confirmation', e.target.value)}
                                        placeholder="••••••••••"
                                        className="mt-2 h-14 rounded-2xl border-2"
                                        required
                                    />
                                    <InputError message={errors.password_confirmation} />
                                </div>

                                <div className="mt-12 flex gap-6">
                                    <Button
                                        type="button"
                                        onClick={prevStep}
                                        className="flex-1 h-14 rounded-2xl bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-semibold"
                                    >
                                        ← Précédent
                                    </Button>
                                    <Button
                                        type="button"
                                        onClick={nextStep}
                                        disabled={!isStepValid(2)}
                                        className="flex-1 h-14 rounded-2xl bg-gradient-to-r from-[#217EFD] to-[#1a66d9] font-semibold"
                                    >
                                        Continuer →
                                    </Button>
                                </div>
                            </div>
                        )}

                        {/* Étape 3: Données professionnelles - À continuer... */}
                        {currentStep === 3 && (
                            <div className="animate-[slideIn_0.4s_ease-out]">
                                <div className="mb-4 flex items-center gap-4 text-4xl font-bold text-[#217EFD]">
                                    💼 Vos informations professionnelles
                                </div>
                                <p className="mb-10 text-lg leading-relaxed text-gray-600">
                                    Ces informations nous aident à mieux comprendre votre profil et à vous
                                    proposer des opportunités adaptées.
                                </p>

                                <div className="mb-8">
                                    <Label className="mb-4 block font-semibold">
                                        Statut professionnel <span className="text-red-500">*</span>
                                    </Label>

                                    <div className="space-y-4">
                                        <label
                                            className={`flex items-center gap-4 rounded-2xl border-2 bg-gradient-to-r from-gray-50 to-white p-5 cursor-pointer transition-all hover:border-[#217EFD] hover:shadow-lg ${
                                                data.statut_professionnel === 'eleve'
                                                    ? 'border-[#217EFD] bg-gradient-to-r from-blue-50 to-white'
                                                    : 'border-gray-200'
                                            }`}
                                        >
                                            <input
                                                type="radio"
                                                value="eleve"
                                                checked={data.statut_professionnel === 'eleve'}
                                                onChange={(e) =>
                                                    setData('statut_professionnel', e.target.value)
                                                }
                                                className="h-5 w-5"
                                            />
                                            <span className="text-lg font-medium">
                                                🎓 Élève / Étudiant
                                            </span>
                                        </label>

                                        <label
                                            className={`flex items-center gap-4 rounded-2xl border-2 bg-gradient-to-r from-gray-50 to-white p-5 cursor-pointer transition-all hover:border-[#217EFD] hover:shadow-lg ${
                                                data.statut_professionnel === 'entrepreneur'
                                                    ? 'border-[#217EFD] bg-gradient-to-r from-blue-50 to-white'
                                                    : 'border-gray-200'
                                            }`}
                                        >
                                            <input
                                                type="radio"
                                                value="entrepreneur"
                                                checked={data.statut_professionnel === 'entrepreneur'}
                                                onChange={(e) =>
                                                    setData('statut_professionnel', e.target.value)
                                                }
                                                className="h-5 w-5"
                                            />
                                            <span className="text-lg font-medium">
                                                🚀 Entrepreneur / Commerçant
                                            </span>
                                        </label>

                                        <label
                                            className={`flex items-center gap-4 rounded-2xl border-2 bg-gradient-to-r from-gray-50 to-white p-5 cursor-pointer transition-all hover:border-[#217EFD] hover:shadow-lg ${
                                                data.statut_professionnel === 'fonctionnaire'
                                                    ? 'border-[#217EFD] bg-gradient-to-r from-blue-50 to-white'
                                                    : 'border-gray-200'
                                            }`}
                                        >
                                            <input
                                                type="radio"
                                                value="fonctionnaire"
                                                checked={data.statut_professionnel === 'fonctionnaire'}
                                                onChange={(e) =>
                                                    setData('statut_professionnel', e.target.value)
                                                }
                                                className="h-5 w-5"
                                            />
                                            <span className="text-lg font-medium">
                                                🏛️ Fonctionnaire / Employé
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <div className="mb-8">
                                    <Label htmlFor="domaine" className="font-semibold">
                                        {getDomainLabel()} <span className="text-red-500">*</span>
                                    </Label>
                                    <Input
                                        id="domaine"
                                        value={data.domaine}
                                        onChange={(e) => setData('domaine', e.target.value)}
                                        placeholder={getDomainPlaceholder()}
                                        className="mt-2 h-14 rounded-2xl border-2"
                                        required
                                    />
                                    <p className="mt-2 text-sm italic text-gray-400">
                                        Ce champ s'adapte selon votre sélection ci-dessus
                                    </p>
                                    <InputError message={errors.domaine} />
                                </div>

                                <div className="mt-12 flex gap-6">
                                    <Button
                                        type="button"
                                        onClick={prevStep}
                                        className="flex-1 h-14 rounded-2xl bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-semibold"
                                    >
                                        ← Précédent
                                    </Button>
                                    <Button
                                        type="button"
                                        onClick={nextStep}
                                        disabled={!isStepValid(3)}
                                        className="flex-1 h-14 rounded-2xl bg-gradient-to-r from-[#217EFD] to-[#1a66d9] font-semibold"
                                    >
                                        Continuer →
                                    </Button>
                                </div>
                            </div>
                        )}

                        {/* Étape 4: Réseaux sociaux */}
                        {currentStep === 4 && (
                            <div className="animate-[slideIn_0.4s_ease-out]">
                                <div className="mb-4 flex items-center gap-4 text-4xl font-bold text-[#217EFD]">
                                    📱 Vos réseaux sociaux et influence
                                </div>
                                <p className="mb-10 text-lg leading-relaxed text-gray-600">
                                    Connectez vos comptes de réseaux sociaux et <strong>prouvez votre influence avec des captures d'écran de vos stories à la 23e heure</strong> (quand les vues sont stabilisées).
                                </p>

                                {/* Snapchat */}
                                <div className="mb-8 rounded-2xl border-2 border-gray-200 p-6 hover:border-[#FFFC00] transition-all">
                                    <div className="mb-4 flex items-center gap-3">
                                        <input
                                            type="checkbox"
                                            id="has_snapchat"
                                            checked={data.has_snapchat}
                                            onChange={(e) => setData('has_snapchat', e.target.checked)}
                                            className="h-5 w-5 rounded"
                                        />
                                        <SnapchatIcon className="h-8 w-8 text-[#FFFC00]" />
                                        <Label htmlFor="has_snapchat" className="text-lg font-semibold cursor-pointer">
                                            J'ai un compte Snapchat
                                        </Label>
                                    </div>
                                    {data.has_snapchat && (
                                        <div className="ml-8 space-y-4 mt-6">
                                            <div>
                                                <Label htmlFor="snapchat_username" className="font-semibold">Nom d'utilisateur Snapchat</Label>
                                                <Input
                                                    id="snapchat_username"
                                                    value={data.snapchat_username}
                                                    onChange={(e) => setData('snapchat_username', e.target.value)}
                                                    placeholder="@votre_snap"
                                                    className="mt-2 h-14 rounded-2xl border-2"
                                                />
                                            </div>
                                            <div>
                                                <Label htmlFor="snapchat_screenshot" className="font-semibold">Capture d'écran de votre story (23e heure)</Label>
                                                <div className="mt-3 cursor-pointer" onClick={() => document.getElementById('snapchat_screenshot')?.click()}>
                                                    <div className="rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 p-8 text-center hover:border-[#FFFC00] hover:bg-[#FFFC00]/5 transition-all">
                                                        <input
                                                            id="snapchat_screenshot"
                                                            type="file"
                                                            accept="image/*"
                                                            onChange={(e) => setData('snapchat_screenshot', e.target.files?.[0] || null)}
                                                            className="hidden"
                                                        />
                                                        <div className="text-4xl mb-3">📷</div>
                                                        <div className="text-base font-semibold text-gray-700">Cliquez pour télécharger votre capture</div>
                                                        <div className="text-sm text-gray-500 mt-2">Assurez-vous que le nombre de vues est visible</div>
                                                        {data.snapchat_screenshot && (
                                                            <div className="mt-3 text-sm font-medium text-[#FFFC00]">
                                                                ✓ Fichier sélectionné: {(data.snapchat_screenshot as File).name}
                                                            </div>
                                                        )}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    )}
                                </div>

                                {/* WhatsApp */}
                                <div className="mb-8 rounded-2xl border-2 border-gray-200 p-6 hover:border-[#25D366] transition-all">
                                    <div className="mb-4 flex items-center gap-3">
                                        <input
                                            type="checkbox"
                                            id="has_whatsapp"
                                            checked={data.has_whatsapp}
                                            onChange={(e) => setData('has_whatsapp', e.target.checked)}
                                            className="h-5 w-5 rounded"
                                        />
                                        <WhatsAppIcon className="h-8 w-8 text-[#25D366]" />
                                        <Label htmlFor="has_whatsapp" className="text-lg font-semibold cursor-pointer">
                                            J'ai un statut WhatsApp actif
                                        </Label>
                                    </div>
                                    {data.has_whatsapp && (
                                        <div className="ml-8 space-y-4 mt-6">
                                            <div>
                                                <Label htmlFor="whatsapp_number" className="font-semibold">Numéro WhatsApp</Label>
                                                <Input
                                                    id="whatsapp_number"
                                                    type="tel"
                                                    value={data.whatsapp_number}
                                                    onChange={(e) => setData('whatsapp_number', e.target.value)}
                                                    placeholder="+226 XX XX XX XX"
                                                    className="mt-2 h-14 rounded-2xl border-2"
                                                />
                                            </div>
                                            <div>
                                                <Label htmlFor="whatsapp_screenshot" className="font-semibold">Capture d'écran de votre statut (23e heure)</Label>
                                                <div className="mt-3 cursor-pointer" onClick={() => document.getElementById('whatsapp_screenshot')?.click()}>
                                                    <div className="rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 p-8 text-center hover:border-[#25D366] hover:bg-[#25D366]/5 transition-all">
                                                        <input
                                                            id="whatsapp_screenshot"
                                                            type="file"
                                                            accept="image/*"
                                                            onChange={(e) => setData('whatsapp_screenshot', e.target.files?.[0] || null)}
                                                            className="hidden"
                                                        />
                                                        <div className="text-4xl mb-3">📷</div>
                                                        <div className="text-base font-semibold text-gray-700">Cliquez pour télécharger votre capture</div>
                                                        <div className="text-sm text-gray-500 mt-2">Nombre de vues du statut requis</div>
                                                        {data.whatsapp_screenshot && (
                                                            <div className="mt-3 text-sm font-medium text-[#25D366]">
                                                                ✓ Fichier sélectionné: {(data.whatsapp_screenshot as File).name}
                                                            </div>
                                                        )}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    )}
                                </div>

                                {/* Instagram */}
                                <div className="mb-8 rounded-2xl border-2 border-gray-200 p-6 hover:border-[#E4405F] transition-all">
                                    <div className="mb-4 flex items-center gap-3">
                                        <input
                                            type="checkbox"
                                            id="has_instagram"
                                            checked={data.has_instagram}
                                            onChange={(e) => setData('has_instagram', e.target.checked)}
                                            className="h-5 w-5 rounded"
                                        />
                                        <InstagramIcon className="h-8 w-8 text-[#E4405F]" />
                                        <Label htmlFor="has_instagram" className="text-lg font-semibold cursor-pointer">
                                            J'ai un compte Instagram
                                        </Label>
                                    </div>
                                    {data.has_instagram && (
                                        <div className="ml-8 space-y-4 mt-6">
                                            <div>
                                                <Label htmlFor="instagram_username" className="font-semibold">Nom d'utilisateur Instagram</Label>
                                                <Input
                                                    id="instagram_username"
                                                    value={data.instagram_username}
                                                    onChange={(e) => setData('instagram_username', e.target.value)}
                                                    placeholder="@votre_insta"
                                                    className="mt-2 h-14 rounded-2xl border-2"
                                                />
                                            </div>
                                            <div>
                                                <Label htmlFor="instagram_screenshot" className="font-semibold">Capture d'écran de votre story (23e heure)</Label>
                                                <div className="mt-3 cursor-pointer" onClick={() => document.getElementById('instagram_screenshot')?.click()}>
                                                    <div className="rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 p-8 text-center hover:border-[#E4405F] hover:bg-[#E4405F]/5 transition-all">
                                                        <input
                                                            id="instagram_screenshot"
                                                            type="file"
                                                            accept="image/*"
                                                            onChange={(e) => setData('instagram_screenshot', e.target.files?.[0] || null)}
                                                            className="hidden"
                                                        />
                                                        <div className="text-4xl mb-3">📷</div>
                                                        <div className="text-base font-semibold text-gray-700">Cliquez pour télécharger votre capture</div>
                                                        <div className="text-sm text-gray-500 mt-2">Vues de la story clairement visibles</div>
                                                        {data.instagram_screenshot && (
                                                            <div className="mt-3 text-sm font-medium text-[#E4405F]">
                                                                ✓ Fichier sélectionné: {(data.instagram_screenshot as File).name}
                                                            </div>
                                                        )}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    )}
                                </div>

                                {/* Facebook */}
                                <div className="mb-8 rounded-2xl border-2 border-gray-200 p-6 hover:border-[#1877F2] transition-all">
                                    <div className="mb-4 flex items-center gap-3">
                                        <input
                                            type="checkbox"
                                            id="has_facebook"
                                            checked={data.has_facebook}
                                            onChange={(e) => setData('has_facebook', e.target.checked)}
                                            className="h-5 w-5 rounded"
                                        />
                                        <FacebookIcon className="h-8 w-8 text-[#1877F2]" />
                                        <Label htmlFor="has_facebook" className="text-lg font-semibold cursor-pointer">
                                            J'ai un compte Facebook
                                        </Label>
                                    </div>
                                    {data.has_facebook && (
                                        <div className="ml-8 space-y-4 mt-6">
                                            <div>
                                                <Label htmlFor="facebook_username" className="font-semibold">Profil Facebook</Label>
                                                <Input
                                                    id="facebook_username"
                                                    type="text"
                                                    value={data.facebook_username}
                                                    onChange={(e) => setData('facebook_username', e.target.value)}
                                                    placeholder="Lien de votre profil ou nom complet"
                                                    className="mt-2 h-14 rounded-2xl border-2"
                                                />
                                            </div>
                                            <div>
                                                <Label htmlFor="facebook_screenshot" className="font-semibold">Capture d'écran de votre story (23e heure)</Label>
                                                <div className="mt-3 cursor-pointer" onClick={() => document.getElementById('facebook_screenshot')?.click()}>
                                                    <div className="rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 p-8 text-center hover:border-[#1877F2] hover:bg-[#1877F2]/5 transition-all">
                                                        <input
                                                            id="facebook_screenshot"
                                                            type="file"
                                                            accept="image/*"
                                                            onChange={(e) => setData('facebook_screenshot', e.target.files?.[0] || null)}
                                                            className="hidden"
                                                        />
                                                        <div className="text-4xl mb-3">📷</div>
                                                        <div className="text-base font-semibold text-gray-700">Cliquez pour télécharger votre capture</div>
                                                        <div className="text-sm text-gray-500 mt-2">Statistiques de la story requises</div>
                                                        {data.facebook_screenshot && (
                                                            <div className="mt-3 text-sm font-medium text-[#1877F2]">
                                                                ✓ Fichier sélectionné: {(data.facebook_screenshot as File).name}
                                                            </div>
                                                        )}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    )}
                                </div>

                                <div className="mt-12 flex gap-6">
                                    <Button
                                        type="button"
                                        onClick={prevStep}
                                        className="flex-1 h-14 rounded-2xl bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-semibold"
                                    >
                                        ← Précédent
                                    </Button>
                                    <Button
                                        type="button"
                                        onClick={nextStep}
                                        className="flex-1 h-14 rounded-2xl bg-gradient-to-r from-[#217EFD] to-[#1a66d9] font-semibold"
                                    >
                                        Continuer →
                                    </Button>
                                </div>
                            </div>
                        )}

                        {/* Étape 5: Paiement et Finalisation */}
                        {currentStep === 5 && (
                            <div className="animate-[slideIn_0.4s_ease-out]">
                                <div className="mb-4 flex items-center gap-4 text-4xl font-bold text-[#217EFD]">
                                    💳 Paiement et Finalisation
                                </div>
                                <p className="mb-10 text-lg leading-relaxed text-gray-600">
                                    Dernière étape ! Renseignez votre numéro de paiement mobile pour recevoir vos gains.
                                </p>

                                <div className="mb-8">
                                    <Label htmlFor="numero_mobile_money" className="text-lg font-semibold">
                                        Numéro Mobile Money <span className="text-red-500">*</span>
                                    </Label>
                                    <Input
                                        id="numero_mobile_money"
                                        type="tel"
                                        value={data.numero_mobile_money}
                                        onChange={(e) => setData('numero_mobile_money', e.target.value)}
                                        placeholder="+226 XX XX XX XX"
                                        className="mt-2 h-14 rounded-2xl border-2"
                                        required
                                    />
                                    <p className="mt-2 text-sm italic text-gray-400">
                                        Orange Money, Moov Money, Coris Money ou Wave
                                    </p>
                                    <InputError message={errors.numero_mobile_money} />
                                </div>

                                <div className="mb-8 rounded-2xl border-2 border-gray-200 bg-gray-50 p-6">
                                    <div className="mb-4 flex items-start gap-3">
                                        <input
                                            type="checkbox"
                                            id="accept_terms"
                                            checked={data.accept_terms}
                                            onChange={(e) => setData('accept_terms', e.target.checked)}
                                            className="mt-1 h-5 w-5"
                                            required
                                        />
                                        <Label htmlFor="accept_terms" className="text-sm leading-relaxed">
                                            <span className="text-red-500">*</span> J'accepte les{' '}
                                            <TextLink href="/conditions" className="text-[#217EFD] underline">
                                                conditions générales d'utilisation
                                            </TextLink>{' '}
                                            et la{' '}
                                            <TextLink href="/confidentialite" className="text-[#217EFD] underline">
                                                politique de confidentialité
                                            </TextLink>{' '}
                                            de POPSPACE.
                                        </Label>
                                    </div>
                                    <InputError message={errors.accept_terms} />

                                    <div className="mt-4 flex items-start gap-3">
                                        <input
                                            type="checkbox"
                                            id="newsletter"
                                            checked={data.newsletter}
                                            onChange={(e) => setData('newsletter', e.target.checked)}
                                            className="mt-1 h-5 w-5"
                                        />
                                        <Label htmlFor="newsletter" className="text-sm leading-relaxed text-gray-600">
                                            Je souhaite recevoir les opportunités et actualités POPSPACE par email
                                        </Label>
                                    </div>
                                </div>

                                <div className="mb-8 rounded-2xl border-2 border-[#217EFD] bg-blue-50 p-6">
                                    <h3 className="mb-3 text-lg font-bold text-[#217EFD]">
                                        🎉 Vous y êtes presque !
                                    </h3>
                                    <p className="text-sm leading-relaxed text-gray-700">
                                        En cliquant sur "Finaliser l'inscription", votre compte sera créé et soumis
                                        à validation par notre équipe. Vous recevrez un email de confirmation sous
                                        48h maximum.
                                    </p>
                                </div>

                                {/* Message de feedback */}
                                {submitMessage && (
                                    <div className={`mb-6 rounded-2xl border-2 p-4 flex items-start gap-3 ${
                                        submitMessage.type === 'success'
                                            ? 'border-green-500 bg-green-50'
                                            : 'border-red-500 bg-red-50'
                                    }`}>
                                        {submitMessage.type === 'success' ? (
                                            <CheckCircle2 className="h-6 w-6 text-green-600 flex-shrink-0" />
                                        ) : (
                                            <XCircle className="h-6 w-6 text-red-600 flex-shrink-0" />
                                        )}
                                        <p className={`text-sm font-medium ${
                                            submitMessage.type === 'success' ? 'text-green-800' : 'text-red-800'
                                        }`}>
                                            {submitMessage.text}
                                        </p>
                                    </div>
                                )}

                                <div className="mt-12 flex gap-6">
                                    <Button
                                        type="button"
                                        onClick={prevStep}
                                        className="flex-1 h-14 rounded-2xl bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-semibold"
                                    >
                                        ← Précédent
                                    </Button>
                                    <Button
                                        type="submit"
                                        disabled={processing || !isStepValid(5)}
                                        className="flex-1 h-14 rounded-2xl bg-gradient-to-r from-green-500 to-green-600 font-semibold hover:shadow-[0_10px_30px_rgba(34,197,94,0.4)]"
                                    >
                                        {processing ? (
                                            <span className="flex items-center gap-2">
                                                <Spinner className="h-5 w-5" />
                                                Finalisation...
                                            </span>
                                        ) : (
                                            '✓ Finaliser l\'inscription'
                                        )}
                                    </Button>
                                </div>
                            </div>
                        )}
                    </form>

                    {/* Footer */}
                    <div className="bg-gradient-to-r from-gray-100 to-gray-50 py-6 text-center">
                        <p className="text-sm font-medium text-gray-500">
                            Tous droits réservés - POPSPACE 2025 - Plateforme certifiée pour
                            influenceurs africains
                        </p>
                    </div>
                </div>
            </div>
        </div>
    );
}
