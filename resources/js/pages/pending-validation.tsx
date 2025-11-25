import { Head, Link } from '@inertiajs/react';

interface PendingValidationProps {
    status: string;
    email: string;
    telephone: string;
}

export default function PendingValidation({ status, email, telephone }: PendingValidationProps) {
    return (
        <>
            <Head title="Validation en cours" />
            <div className="flex min-h-screen items-center justify-center bg-gradient-to-br from-[#217EFD] via-[#1a66d9] to-[#0f3f99] px-4 py-8 sm:py-12">
                <div className="w-full max-w-3xl overflow-hidden rounded-3xl bg-white shadow-2xl">
                    <div className="h-1.5 bg-gradient-to-r from-[#fbbf24] via-[#f97316] to-[#fb923c]" />
                    <div className="relative px-6 py-8 sm:px-10 sm:py-12">
                        <div className="pointer-events-none absolute -left-10 -top-10 h-24 w-24 rounded-full bg-orange-100 opacity-40 blur-3xl" />
                        <div className="pointer-events-none absolute -right-12 -bottom-12 h-32 w-32 rounded-full bg-blue-100 opacity-50 blur-3xl" />
                        <div className="relative z-10 space-y-4 text-center">
                            <div className="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-100 text-2xl sm:h-16 sm:w-16 sm:text-3xl">
                                ⏳
                            </div>
                            <h1 className="text-2xl font-bold text-gray-900 sm:text-3xl">
                                Votre compte est en cours de validation
                            </h1>
                            <p className="text-sm font-semibold uppercase tracking-wide text-orange-600">
                                Statut actuel : {status || 'pending'}
                            </p>
                            <p className="text-sm text-gray-600 sm:text-base">
                                Merci pour votre inscription en tant qu&apos;influenceur. Notre équipe vérifie vos
                                informations et validera votre compte sous 48h. Vous recevrez une notification dès
                                l&apos;activation.
                            </p>
                            <div className="rounded-2xl bg-gray-50 p-4 text-left text-sm text-gray-700">
                                <p className="font-semibold text-gray-900">Rappel :</p>
                                <ul className="mt-2 list-disc space-y-1 pl-5">
                                    <li>Vous pourrez créer et rejoindre des campagnes dès l&apos;activation.</li>
                                    <li>Nous vous contacterons via <strong>{email}</strong> ou <strong>{telephone}</strong>.</li>
                                    <li>Gardez vos preuves réseaux sociaux à jour pour accélérer la validation.</li>
                                </ul>
                            </div>
                            <div className="flex flex-col gap-3 pt-2 sm:flex-row sm:justify-center">
                                <Link
                                    href="/logout"
                                    method="post"
                                    as="button"
                                    className="w-full rounded-xl bg-gray-100 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-200 sm:w-auto"
                                >
                                    Se déconnecter
                                </Link>
                                <Link
                                    href="/"
                                    className="w-full rounded-xl bg-gradient-to-r from-[#217EFD] to-[#1a66d9] px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:shadow-xl sm:w-auto"
                                >
                                    Retour à l&apos;accueil
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
