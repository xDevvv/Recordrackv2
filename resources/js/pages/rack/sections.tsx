import PageLinks, { type PageInfo } from '@/components/page-links';
import { Form, Link } from '@inertiajs/react';
import {
    Shell,
    Field,
    options,
    classNameOf,
    type Section,
} from '@/components/rack';
export default function Sections({
    sections,
    preview,
    page,
}: {
    sections: Section[];
    preview?: { mode: string };
    page: PageInfo;
}) {
    return (
        <Shell title="School sections">
            <section>
                <h2>Create section</h2>
                <Form
                    action={
                        import.meta.env.DEV && preview
                            ? `/dev/sections?data=${preview.mode}`
                            : '/sections'
                    }
                    method="post"
                    resetOnSuccess
                    disableWhileProcessing
                >
                    {({ errors, processing }) => (
                        <div className="gridform">
                            <Field
                                name="grade"
                                label="Grade"
                                options={options([
                                    '1',
                                    '2',
                                    '3',
                                    '4',
                                    '5',
                                    '6',
                                ])}
                                error={errors.grade}
                            />
                            <Field
                                name="name"
                                label="Section name (100 characters maximum)"
                                inputProps={{
                                    onChange: ({ currentTarget }) => {
                                        const length = Array.from(
                                            currentTarget.value.trim(),
                                        ).length;
                                        currentTarget.setCustomValidity(
                                            length > 100
                                                ? 'Enter a section name of 100 characters or fewer.'
                                                : '',
                                        );
                                    },
                                }}
                                error={errors.name}
                            />
                            <button className="primary" disabled={processing}>
                                Create section
                            </button>
                        </div>
                    )}
                </Form>
            </section>
            <section>
                <h2>Section directory</h2>
                {sections.length ? (
                    sections.map((s) => (
                        <div className="directory" key={s.id}>
                            <Link href={'/sections/' + s.id}>
                                {classNameOf(s)}
                            </Link>
                            <span>{s.teacher || 'Unassigned'}</span>
                        </div>
                    ))
                ) : (
                    <p>No sections yet.</p>
                )}
                <PageLinks page={page} label="Section directory pages" />
            </section>
        </Shell>
    );
}
