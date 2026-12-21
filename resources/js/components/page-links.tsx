import { Link, usePage } from '@inertiajs/react';

export type PageInfo = { current: number; last: number };

export default function PageLinks({
    page,
    label,
    parameter = 'page',
    preserveScroll = false,
    fullReload = false,
}: {
    page: PageInfo;
    label: string;
    parameter?: string;
    preserveScroll?: boolean;
    fullReload?: boolean;
}) {
    const { url } = usePage();
    if (page.last <= 1) return null;
    const format = new Intl.NumberFormat('en');
    function pageUrl(number: number) {
        const target = new URL(url, 'http://localhost');
        target.searchParams.set(parameter, String(number));
        return target.pathname + target.search;
    }
    function pageLink(number: number, text: string) {
        const href = pageUrl(number);
        return fullReload ? (
            <a href={href}>{text}</a>
        ) : (
            <Link preserveScroll={preserveScroll} href={href}>
                {text}
            </Link>
        );
    }
    return (
        <nav aria-label={label} className="actions">
            {page.current > 1 && pageLink(page.current - 1, 'Previous')}
            <span>
                Page {format.format(page.current)} of {format.format(page.last)}
            </span>
            {page.current < page.last && pageLink(page.current + 1, 'Next')}
        </nav>
    );
}
