import { Link } from '@inertiajs/react';
import { type PropsWithChildren } from 'react';
import { Sparkles } from 'lucide-react';

interface AuthLayoutProps {
    name?: string;
    title?: string;
    description?: string;
}

export default function AuthSimpleLayout({
    children,
    title,
    description,
}: PropsWithChildren<AuthLayoutProps>) {
    return (
        <div className="flex min-h-svh flex-col items-center justify-center gap-6 bg-gradient-to-br from-[#217EFD] to-[#1a66d9] p-6 md:p-10">
            {/* Background animation */}
            <div className="absolute inset-0 opacity-10">
                <div className="absolute left-1/2 top-1/2 h-96 w-96 -translate-x-1/2 -translate-y-1/2 rounded-full bg-white blur-3xl animate-[float_6s_ease-in-out_infinite]" />
            </div>

            <div className="relative z-10 w-full max-w-md">
                <div className="rounded-2xl border-2 border-white/20 bg-white p-8 shadow-[0_20px_60px_rgba(0,0,0,0.2)] backdrop-blur-sm">
                    <div className="flex flex-col gap-8">
                        {/* Logo POPSPACE */}
                        <div className="flex flex-col items-center gap-4">
                            <Link
                                href={route('home')}
                                className="flex flex-col items-center gap-3 font-medium"
                            >
                                <div className="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-[#217EFD] to-[#1a66d9] shadow-[0_10px_30px_rgba(33,126,253,0.4)]">
                                    <Sparkles className="h-8 w-8 text-white" />
                                </div>
                                <span className="text-2xl font-bold bg-gradient-to-r from-[#217EFD] to-[#1a66d9] bg-clip-text text-transparent">
                                    POPSPACE
                                </span>
                            </Link>

                            <div className="space-y-2 text-center">
                                <h1 className="text-2xl font-bold text-[#333333]">{title}</h1>
                                <p className="text-center text-sm text-[#666666]">
                                    {description}
                                </p>
                            </div>
                        </div>
                        {children}
                    </div>
                </div>
            </div>
        </div>
    );
}
