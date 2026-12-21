import { usePage } from '@inertiajs/react';
import { Shell } from '@/components/rack';
export default function Status() {
    const { auth } = usePage().props;
    return (
        <Shell
            title={
                auth.user?.approval_status === 'pending'
                    ? 'Awaiting approval'
                    : 'Application declined'
            }
        >
            <section>
                <p>
                    {auth.user?.approval_status === 'pending'
                        ? 'An administrator will review your application.'
                        : 'Contact the school administrator for details about this decision.'}
                </p>
            </section>
        </Shell>
    );
}
