import { Link } from '@inertiajs/react';
import BrandHeader from '@/components/brand-header';
import type { AuthLayoutProps } from '@/types';

export default function AuthSimpleLayout({
    children,
    title,
    description,
}: AuthLayoutProps) {
    return (
        <div className="rr-auth">
            <BrandHeader />
            <main className="auth-card">
                <Link href="/" aria-label="RecordRack home">
                    <img
                        className="auth-logo"
                        src="/images/logo.png"
                        alt=""
                        width="209"
                        height="209"
                    />
                </Link>
                <h1>{title}</h1>
                <p className="auth-description">{description}</p>
                {children}
            </main>
        </div>
    );
}
