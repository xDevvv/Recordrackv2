import PageLinks, { type PageInfo } from '@/components/page-links';
import { Link, usePage } from '@inertiajs/react';
import {
    Shell,
    classNameOf,
    type Products,
    type Section,
} from '@/components/rack';
export default function Roster({
    section,
    students,
    total,
    counts,
    products,
    page,
}: {
    section: Section;
    students: Record<string, string>[];
    total: number;
    counts: Record<string, number>;
    products: Products;
    page: PageInfo;
}) {
    const {
        props: { auth },
    } = usePage();
    const format = new Intl.NumberFormat('en');
    return (
        <Shell
            title={classNameOf(section)}
            action={
                auth.user?.role === 'teacher' && (
                    <Link className="primary" href="/classroom/students/create">
                        Add student
                    </Link>
                )
            }
        >
            <div className="metrics roster-metrics">
                {Object.entries({ 'Class total': total, ...counts }).map(
                    ([k, v]) => (
                        <div key={k}>
                            <strong>{format.format(v)}</strong>
                            {k}
                        </div>
                    ),
                )}
            </div>
            <section>
                <h2>Class roster</h2>
                {students.length ? (
                    <div className="scroll">
                        <table>
                            <thead>
                                <tr>
                                    {[
                                        'Student',
                                        'Student number',
                                        'Gender',
                                        ...Object.values(products).map(
                                            (p) => p.label,
                                        ),
                                    ].map((h) => (
                                        <th key={h}>{h}</th>
                                    ))}
                                </tr>
                            </thead>
                            <tbody>
                                {students.map((s) => (
                                    <tr key={s.student_number}>
                                        <td>
                                            <details className="roster-name">
                                                <summary>
                                                    {[
                                                        s.first_name,
                                                        s.middle_name,
                                                        s.last_name,
                                                    ]
                                                        .filter(Boolean)
                                                        .join(' ')}
                                                </summary>
                                            </details>
                                        </td>
                                        <td>
                                            <span className="roster-number">
                                                {s.student_number}
                                            </span>
                                        </td>
                                        <td>{s.gender}</td>
                                        {Object.keys(products).map((k) => (
                                            <td key={k}>{s[k]}</td>
                                        ))}
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                ) : (
                    <p>No students in this section yet.</p>
                )}
                <PageLinks page={page} label="Roster pages" />
            </section>
        </Shell>
    );
}
