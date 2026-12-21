import { Head, Link } from '@inertiajs/react';
import { ArrowRight } from 'lucide-react';
import { useState } from 'react';
import BrandHeader from '@/components/brand-header';

const landingCopy = {
    lang: 'en',
    title: 'School records',
    navLabel: 'Staff access',
    apply: 'Apply for access',
    login: 'Sign in',
    headline: 'Say goodbye to long lines and manual errors.',
    description:
        'Manage class rosters, record student sizes and prepare school uniform orders in one place.',
    start: 'Get Started',
    art: '/images/landingPage.png',
    alt: 'A staff member organizing student record folders',
};

function Illustration({ src, alt }: { src: string; alt: string }) {
    const [failed, setFailed] = useState(false);

    return failed ? null : (
        <img
            className="hero-art"
            src={src}
            width="817"
            height="758"
            alt={alt}
            ref={(image) => {
                if (image?.complete && !image.naturalWidth) setFailed(true);
            }}
            onError={() => setFailed(true)}
        />
    );
}

export default function Landing() {
    const copy = landingCopy;

    return (
        <div className="rack home" lang={copy.lang}>
            <Head title={copy.title} />
            <BrandHeader>
                <nav aria-label={copy.navLabel}>
                    <Link href="/register">{copy.apply}</Link>
                    <Link href="/login">{copy.login}</Link>
                </nav>
            </BrandHeader>
            <main className="landing">
                <div className="hero-copy">
                    <h1>
                        RECORD
                        <wbr />
                        RACK
                    </h1>
                    <h2>{copy.headline}</h2>
                    <p>{copy.description}</p>
                    <Link className="primary start" href="/register">
                        <span>{copy.start}</span>{' '}
                        <ArrowRight size={19} aria-hidden="true" />
                    </Link>
                </div>
                <Illustration src={copy.art} alt={copy.alt} />
            </main>
        </div>
    );
}
