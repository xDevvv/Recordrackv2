import { Link } from '@inertiajs/react';
import type { ReactNode } from 'react';

export default function BrandHeader({
    children,
    href = '/',
}: {
    children?: ReactNode;
    href?: string;
}) {
    return (
        <header className="brand-header">
            <div className="brand-inner">
                <Link className="wordmark" href={href}>
                    RECORD
                    <wbr />
                    RACK
                </Link>
                {children}
            </div>
        </header>
    );
}
