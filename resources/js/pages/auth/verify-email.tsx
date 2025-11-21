// Components
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import AuthLayout from '@/layouts/auth-layout';
import { Head, useForm, Link } from '@inertiajs/react';
import { FormEventHandler } from 'react';

export default function VerifyEmail({ status }: { status?: string }) {
    const { post, processing } = useForm({});

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('verification.send'));
    };

    return (
        <AuthLayout
            title="Verify email"
            description="Please verify your email address by clicking on the link we just emailed to you."
        >
            <Head title="Email verification" />

            {status === 'verification-link-sent' && (
                <div className="mb-4 text-center text-sm font-medium text-green-600">
                    A new verification link has been sent to the email address
                    you provided during registration.
                </div>
            )}

            <form onSubmit={submit} className="space-y-6 text-center">
                <Button
                    type="submit"
                    disabled={processing}
                    className="w-full h-14 rounded-2xl bg-gradient-to-r from-[#217EFD] to-[#1a66d9] font-semibold hover:shadow-[0_10px_30px_rgba(33,126,253,0.4)] transition-all"
                >
                    {processing && <Spinner />}
                    Resend verification email
                </Button>

                <Link
                    href={route('logout')}
                    method="post"
                    as="button"
                    className="mx-auto block text-sm text-[#666666] hover:text-[#217EFD] underline-offset-4 hover:underline transition-colors"
                >
                    Log out
                </Link>
            </form>
        </AuthLayout>
    );
}
