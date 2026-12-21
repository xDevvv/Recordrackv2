import { Head, Link, usePage } from '@inertiajs/react';
import BrandHeader from '@/components/brand-header';
import type { ComponentProps, ReactNode } from 'react';
export type Section = {
    id: number;
    grade: string;
    name: string;
    teacher?: string | null;
};
export type Applicant = {
    id: number;
    name: string;
    email: string;
    role: string;
    approval_status: string;
    reviewed_at: string | null;
    reviewer: string | null;
};
export type Products = Record<string, { label: string; sizes: string[] }>;
export function classNameOf(s: Section) {
    return 'Grade ' + s.grade + ' · ' + s.name;
}
export function Shell({
    title,
    action,
    children,
}: {
    title: string;
    action?: ReactNode;
    children: ReactNode;
}) {
    const { auth, notice } = usePage().props as unknown as {
        auth: { user: { name: string; role: string; approval_status: string } };
        notice?: string;
    };
    const u = auth.user;
    return (
        <div className="rack">
            <Head title={title} />
            <BrandHeader href="/dashboard">
                <nav aria-label="Workspace">
                    {u.approval_status === 'approved' &&
                        (u.role === 'admin' ? (
                            <>
                                <Link href="/applications">Applications</Link>
                                <Link href="/sections">Sections</Link>
                            </>
                        ) : (
                            <Link href="/dashboard">
                                {u.role === 'teacher'
                                    ? 'My classroom'
                                    : 'Reports'}
                            </Link>
                        ))}
                    <Link href="/logout" method="post" as="button">
                        Sign out
                    </Link>
                </nav>
            </BrandHeader>
            <main>
                <div className="mast">
                    <div>
                        <p className="eyebrow">
                            {u.role === 'admin'
                                ? 'Administration'
                                : u.role === 'teacher'
                                  ? 'Teacher workspace'
                                  : 'LGU workspace'}{' '}
                            / {u.name}
                        </p>
                        <h1>{title}</h1>
                    </div>
                    {action}
                </div>
                {notice && (
                    <p role="status" className="notice">
                        {notice}
                    </p>
                )}
                {children}
            </main>
        </div>
    );
}
export function Field({
    name,
    label,
    options,
    error,
    required = true,
    inputProps,
    defaultValue,
}: {
    name: string;
    label: string;
    options?: { value: string; label: string }[];
    error?: string;
    required?: boolean;
    defaultValue?: string;
    inputProps?: Pick<
        ComponentProps<'input'>,
        'ref' | 'inputMode' | 'pattern' | 'value' | 'onChange' | 'maxLength'
    >;
}) {
    const attrs = {
        name,
        id: name,
        required,
        'aria-invalid': !!error,
        'aria-describedby': error ? name + '-error' : undefined,
    };
    return (
        <div className="field">
            <label htmlFor={name}>{label}</label>
            {options ? (
                <select {...attrs} defaultValue={defaultValue ?? ''}>
                    <option value="">Choose…</option>
                    {options.map((o) => (
                        <option key={o.value} value={o.value}>
                            {o.label}
                        </option>
                    ))}
                </select>
            ) : (
                <input {...attrs} defaultValue={defaultValue} {...inputProps} />
            )}{' '}
            {error && (
                <span role="alert" id={name + '-error'}>
                    {error}
                </span>
            )}
        </div>
    );
}
export const options = (items: string[]) =>
    items.map((value) => ({ value, label: value }));
const reviewDate = new Intl.DateTimeFormat('en', {
    dateStyle: 'medium',
    timeZone: 'UTC',
});
const reviewTime = new Intl.DateTimeFormat('en', {
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    hourCycle: 'h23',
    timeZone: 'UTC',
});

export function ReviewTime({ value }: { value: string | null }) {
    if (!value) return <>—</>;
    const iso = value.replace(' ', 'T');
    const date = new Date(/[Zz]|[+-]\d\d:\d\d$/.test(iso) ? iso : iso + 'Z');
    if (Number.isNaN(date.getTime())) return <>{value}</>;
    return (
        <time dateTime={date.toISOString()}>
            <span className="whitespace-nowrap">{reviewDate.format(date)}</span>{' '}
            <span className="whitespace-nowrap">
                {reviewTime.format(date)} UTC
            </span>
        </time>
    );
}

export function ApplicantTable({ items }: { items: Applicant[] }) {
    return (
        <div className="scroll">
            <table>
                <thead>
                    <tr>
                        {[
                            'Applicant',
                            'Role',
                            'Decision',
                            'Reviewed by',
                            'Review time',
                        ].map((h) => (
                            <th key={h}>{h}</th>
                        ))}
                    </tr>
                </thead>
                <tbody>
                    {items.map((a) => (
                        <tr key={a.id}>
                            <td>
                                <Link
                                    className="applicant-link"
                                    href={'/applications/' + a.id}
                                >
                                    {a.name}
                                    <small>{a.email}</small>
                                </Link>
                            </td>
                            <td>{a.role}</td>
                            <td>{a.approval_status}</td>
                            <td>{a.reviewer || '—'}</td>
                            <td>
                                <ReviewTime value={a.reviewed_at} />
                            </td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}
