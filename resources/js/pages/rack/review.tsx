import { Form } from '@inertiajs/react';
import { useState } from 'react';
import LabeledSelect from '@/components/labeled-select';
import {
    Shell,
    ReviewTime,
    classNameOf,
    type Section,
    type Applicant,
} from '@/components/rack';
export default function Review({
    applicant: a,
    sections,
}: {
    applicant: Applicant;
    sections: Section[];
}) {
    const [sectionId, setSectionId] = useState('');
    const selected = sections.find(
        (section) => String(section.id) === sectionId,
    );

    return (
        <Shell title="Review application">
            <section className="wrap-anywhere">
                <h2>{a.name}</h2>
                <p>{a.email}</p>
                <p>Requested role: {a.role}</p>
                <p>Status: {a.approval_status}</p>
                {a.reviewed_at && (
                    <p>
                        {a.reviewer && <>{a.reviewer} · </>}
                        <ReviewTime value={a.reviewed_at} />
                    </p>
                )}
                {a.approval_status === 'pending' && (
                    <Form
                        action={'/applications/' + a.id}
                        method="patch"
                        disableWhileProcessing
                    >
                        {({ errors, processing }) => (
                            <>
                                {a.role === 'teacher' && (
                                    <div className="field">
                                        <label htmlFor="section_id">
                                            Section for approval
                                        </label>
                                        <LabeledSelect
                                            id="section_id"
                                            name="section_id"
                                            value={sectionId}
                                            label={
                                                selected
                                                    ? classNameOf(selected)
                                                    : 'Choose…'
                                            }
                                            onChange={setSectionId}
                                            aria-invalid={!!errors.section_id}
                                            aria-describedby={
                                                errors.section_id
                                                    ? 'section-error'
                                                    : undefined
                                            }
                                        >
                                            <option value="">Choose…</option>
                                            {sections.map((section) => (
                                                <option
                                                    key={section.id}
                                                    value={section.id}
                                                >
                                                    {classNameOf(section)}
                                                </option>
                                            ))}
                                        </LabeledSelect>
                                        {errors.section_id && (
                                            <span
                                                role="alert"
                                                id="section-error"
                                            >
                                                {errors.section_id}
                                            </span>
                                        )}
                                    </div>
                                )}
                                <p role="alert">{errors.decision}</p>
                                <div className="actions">
                                    <button
                                        className="primary max-w-full text-center"
                                        disabled={
                                            processing ||
                                            (a.role === 'teacher' &&
                                                !sections.length)
                                        }
                                        name="decision"
                                        value="approved"
                                    >
                                        Approve application
                                    </button>
                                    <button
                                        className="secondary max-w-full text-center"
                                        disabled={processing}
                                        name="decision"
                                        value="declined"
                                    >
                                        Decline
                                    </button>
                                </div>
                                {a.role === 'teacher' && !sections.length && (
                                    <p>
                                        Create an available section to approve
                                        this teacher.
                                    </p>
                                )}
                            </>
                        )}
                    </Form>
                )}
            </section>
        </Shell>
    );
}
