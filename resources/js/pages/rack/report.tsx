import LabeledSelect from '@/components/labeled-select';
import { router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import { Shell, type Section } from '@/components/rack';
type Filters = { grade: number; section_id: number | null; product: string };
type Props = {
    preview?: { mode: string };
    filters: Filters;
    sections: Section[];
    products: Record<string, string>;
    genders: string[];
    rows: { size: string; counts: Record<string, number>; total: number }[];
    total: number;
};
const quantity = new Intl.NumberFormat('en');

export default function Report(props: Props) {
    return <ReportView key={JSON.stringify(props.filters)} {...props} />;
}
function ReportView({
    filters,
    preview,
    sections,
    products,
    genders,
    rows,
    total,
}: Props) {
    const [grade, setGrade] = useState(String(filters.grade));
    const [section, setSection] = useState(String(filters.section_id ?? ''));
    const [product, setProduct] = useState(filters.product);
    const [busy, setBusy] = useState(false);
    const scope =
        'Grade ' +
        filters.grade +
        ' / ' +
        (sections.find((s) => s.id === filters.section_id)?.name ??
            'All sections');
    const sectionLabel =
        sections.find((s) => String(s.id) === section)?.name ?? 'All sections';
    const changed =
        grade !== String(filters.grade) ||
        section !== String(filters.section_id ?? '') ||
        product !== filters.product;
    const { errors } = usePage().props;
    return (
        <Shell
            title="Uniform quantity report"
            action={
                <button
                    className="primary noprint"
                    disabled={busy || changed}
                    onClick={() => window.print()}
                >
                    Print report
                </button>
            }
        >
            <form
                className="filters gridform noprint"
                onSubmit={(e) => {
                    e.preventDefault();
                    router.get(
                        import.meta.env.DEV && preview
                            ? '/dev/reports'
                            : '/reports',
                        {
                            ...(import.meta.env.DEV && preview
                                ? { data: preview.mode }
                                : {}),
                            grade,
                            ...(section ? { section_id: section } : {}),
                            product,
                        },
                        {
                            onStart: () => setBusy(true),
                            onFinish: () => setBusy(false),
                        },
                    );
                }}
            >
                <div className="field">
                    <label htmlFor="report-grade">Grade</label>
                    <select
                        id="report-grade"
                        value={grade}
                        onChange={(e) => {
                            setGrade(e.target.value);
                            setSection('');
                        }}
                    >
                        {[1, 2, 3, 4, 5, 6].map((n) => (
                            <option key={n}>{n}</option>
                        ))}
                    </select>
                </div>
                <div className="field">
                    <label htmlFor="report-section">Section</label>
                    <LabeledSelect
                        id="report-section"
                        value={section}
                        label={sectionLabel}
                        onChange={setSection}
                    >
                        <option value="">All sections</option>
                        {sections
                            .filter((s) => String(s.grade) === grade)
                            .map((s) => (
                                <option key={s.id} value={s.id}>
                                    {s.name}
                                </option>
                            ))}
                    </LabeledSelect>
                </div>
                <div className="field">
                    <label htmlFor="report-product">Product</label>
                    <LabeledSelect
                        id="report-product"
                        value={product}
                        label={products[product]}
                        onChange={setProduct}
                    >
                        {Object.entries(products).map(([k, v]) => (
                            <option key={k} value={k}>
                                {v}
                            </option>
                        ))}
                    </LabeledSelect>
                </div>
                <button className="secondary" disabled={busy}>
                    Apply filters
                </button>
                <p className="report-filter-status" role="status">
                    {busy
                        ? 'Applying filters…'
                        : changed
                          ? 'Apply filters to print this selection.'
                          : ''}
                </p>
            </form>
            {Object.values(errors).map((v, i) => (
                <p role="alert" key={i}>
                    {String(v)}
                </p>
            ))}
            <section>
                <p className="eyebrow report-scope">{scope}</p>
                <h2>{products[filters.product]}</h2>
                <p className="quantity">
                    Total quantity <strong>{quantity.format(total)}</strong>
                </p>
                {!total && <p>No students match these filters.</p>}
                <div className="scroll">
                    <table
                        className="report-table"
                        aria-label={
                            products[filters.product] + ' quantities by size'
                        }
                    >
                        <thead>
                            <tr className="report-print-scope">
                                <th colSpan={genders.length + 2}>
                                    {scope} · {products[filters.product]}
                                </th>
                            </tr>
                            <tr>
                                <th>Size</th>
                                {genders.map((g) => (
                                    <th scope="col" key={g}>
                                        {g}
                                    </th>
                                ))}
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            {rows.map((r) => (
                                <tr key={r.size}>
                                    <th scope="row">{r.size}</th>
                                    {genders.map((g) => (
                                        <td key={g}>
                                            {quantity.format(r.counts[g])}
                                        </td>
                                    ))}
                                    <td>{quantity.format(r.total)}</td>
                                </tr>
                            ))}
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Total</th>
                                {genders.map((g) => (
                                    <td key={g}>
                                        {quantity.format(
                                            rows.reduce(
                                                (n, r) => n + r.counts[g],
                                                0,
                                            ),
                                        )}
                                    </td>
                                ))}
                                <td>{quantity.format(total)}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
        </Shell>
    );
}
