import { Head, useForm } from '@inertiajs/react';
import { FormEventHandler } from 'react';
import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { Sparkles } from 'lucide-react';

interface LoginProps {
    status?: string;
    canResetPassword?: boolean;
}

export default function Login({ status, canResetPassword = true }: LoginProps) {
    const { data, setData, post, processing, errors, reset } = useForm({
        telephone: '',
        password: '',
        remember: false,
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('login'), {
            onFinish: () => reset('password'),
        });
    };

    return (
        <div className="min-h-screen bg-gradient-to-br from-[#217EFD] to-[#1a66d9] flex items-center justify-center p-5">
            <Head title="Connexion" />

            <div className="w-full max-w-md">
                {/* Container principal */}
                <div className="overflow-hidden rounded-[25px] bg-white shadow-2xl">
                    {/* Barre de gradient animée en haut */}
                    <div className="h-1.5 bg-gradient-to-r from-[#217EFD] via-[#1a66d9] to-[#217EFD] bg-[length:200%_100%] animate-[shimmer_3s_ease-in-out_infinite]" />

                    {/* Header */}
                    <div className="relative overflow-hidden bg-gradient-to-br from-[#217EFD] to-[#1a66d9] px-10 py-12 text-center text-white">
                        <div className="absolute inset-0 opacity-10">
                            <div className="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(255,255,255,0.3),transparent_70%)] animate-[float_6s_ease-in-out_infinite]" />
                        </div>
                        <div className="relative z-10 flex items-center justify-center gap-3">
                            <Sparkles className="h-8 w-8" />
                            <h1 className="text-5xl font-bold">POPSPACE</h1>
                        </div>
                        <p className="relative z-10 mt-2 text-lg opacity-90">
                            Connexion à votre compte
                        </p>
                    </div>

                    {/* Contenu du formulaire */}
                    <div className="p-10">
                        {status && (
                            <div className="mb-6 rounded-2xl bg-green-50 p-4 text-center text-sm font-medium text-green-600">
                                {status}
                            </div>
                        )}

                        <form onSubmit={submit} className="flex flex-col gap-6">
                            {/* Téléphone */}
                            <div className="grid gap-2">
                                <Label htmlFor="telephone" className="font-semibold text-base">
                                    Numéro de téléphone
                                </Label>
                                <Input
                                    id="telephone"
                                    type="tel"
                                    required
                                    autoFocus
                                    value={data.telephone}
                                    onChange={(e) => setData('telephone', e.target.value)}
                                    placeholder="+226 XX XX XX XX"
                                    autoComplete="tel"
                                    className="h-14 rounded-2xl border-2 border-gray-200 text-base transition-all focus:border-[#217EFD] focus:shadow-[0_0_0_4px_rgba(33,126,253,0.1)]"
                                />
                                <InputError message={errors.telephone} />
                            </div>

                            {/* Password */}
                            <div className="grid gap-2">
                                <div className="flex items-center">
                                    <Label htmlFor="password" className="font-semibold text-base">
                                        Mot de passe
                                    </Label>
                                    {canResetPassword && (
                                        <TextLink
                                            href={route('password.request')}
                                            className="ml-auto text-sm text-[#217EFD] hover:text-[#1a66d9]"
                                        >
                                            Mot de passe oublié ?
                                        </TextLink>
                                    )}
                                </div>
                                <Input
                                    id="password"
                                    type="password"
                                    required
                                    value={data.password}
                                    onChange={(e) => setData('password', e.target.value)}
                                    placeholder="Votre mot de passe"
                                    autoComplete="current-password"
                                    className="h-14 rounded-2xl border-2 border-gray-200 text-base transition-all focus:border-[#217EFD] focus:shadow-[0_0_0_4px_rgba(33,126,253,0.1)]"
                                />
                                <InputError message={errors.password} />
                            </div>

                            {/* Remember Me */}
                            <div className="flex items-center space-x-3">
                                <Checkbox
                                    id="remember"
                                    checked={data.remember}
                                    onCheckedChange={(checked) =>
                                        setData('remember', checked as boolean)
                                    }
                                    className="h-5 w-5"
                                />
                                <Label htmlFor="remember" className="cursor-pointer font-medium text-sm">
                                    Se souvenir de moi
                                </Label>
                            </div>

                            {/* Submit Button */}
                            <Button
                                type="submit"
                                className="mt-4 h-14 w-full rounded-2xl bg-gradient-to-r from-[#217EFD] to-[#1a66d9] text-base font-semibold hover:shadow-[0_10px_30px_rgba(33,126,253,0.4)] transition-all"
                                disabled={processing}
                            >
                                {processing && <Spinner />}
                                Se connecter
                            </Button>

                            {/* Register Link */}
                            <div className="text-center text-sm text-gray-600">
                                Pas encore de compte ?{' '}
                                <TextLink
                                    href={route('register')}
                                    className="font-semibold text-[#217EFD] hover:text-[#1a66d9]"
                                >
                                    Inscrivez-vous avec un code POPP
                                </TextLink>
                            </div>
                        </form>
                    </div>

                    {/* Footer */}
                    <div className="bg-gradient-to-r from-gray-100 to-gray-50 py-4 text-center">
                        <p className="text-xs font-medium text-gray-500">
                            © 2025 POPSPACE - Plateforme certifiée pour influenceurs africains
                        </p>
                    </div>
                </div>
            </div>
        </div>
    );
}
