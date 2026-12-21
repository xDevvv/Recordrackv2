import LabeledSelect from '@/components/labeled-select';
import { Form, Link } from '@inertiajs/react';
import { useLayoutEffect, useRef, useState } from 'react';
import {
    Shell,
    Field,
    options,
    classNameOf,
    type Section,
    type Products,
} from '@/components/rack';
function StudentName({
    name,
    label,
    initial,
    error,
}: {
    name: string;
    label: string;
    initial?: string;
    error?: string;
}) {
    const [value, setValue] = useState(initial ?? '');
    const input = useRef<HTMLInputElement>(null);
    const message =
        Array.from(value.trim()).length > 120
            ? 'Enter 120 characters or fewer.'
            : '';
    useLayoutEffect(() => {
        input.current?.setCustomValidity(message);
    }, [message]);

    return (
        <Field
            name={name}
            label={label}
            required={name !== 'middle_name'}
            error={message || error}
            inputProps={{
                ref: input,
                value,
                onChange: (e) => setValue(e.target.value),
            }}
        />
    );
}

export default function Student({
    section,
    genders,
    products,
    preview,
}: {
    section: Section;
    genders: string[];
    products: Products;
    preview?: { mode: string; draft: Record<string, string> };
}) {
    const fixture = import.meta.env.DEV ? preview : undefined;
    const path = '/dev/classroom/students/create';
    const [studentNumber, setStudentNumber] = useState(
        fixture?.draft.student_number ?? '',
    );
    const [gender, setGender] = useState(fixture?.draft.gender ?? '');
    return (
        <Shell title="Add student">
            <p className="wrap-anywhere">{classNameOf(section)}</p>
            <Form
                action={
                    fixture
                        ? path + '?data=' + fixture.mode
                        : '/classroom/students'
                }
                method="post"
                disableWhileProcessing
            >
                {({ errors, processing }) => (
                    <>
                        <fieldset>
                            <legend>Student identity</legend>
                            <p>Each name can contain up to 120 characters.</p>
                            <div className="gridform">
                                <Field
                                    name="student_number"
                                    label="Student number"
                                    error={errors.student_number}
                                    inputProps={{
                                        inputMode: 'numeric',
                                        pattern: '[0-9]+',
                                        maxLength: 64,
                                        value: studentNumber,
                                        onChange: (event) => {
                                            const value =
                                                event.currentTarget.value;
                                            if (/^[0-9]*$/.test(value))
                                                setStudentNumber(value);
                                        },
                                    }}
                                />
                                {Object.entries({
                                    first_name: 'First name',
                                    middle_name: 'Middle name (optional)',
                                    last_name: 'Last name',
                                }).map(([k, v]) => (
                                    <StudentName
                                        key={k}
                                        name={k}
                                        label={v}
                                        initial={fixture?.draft[k]}
                                        error={errors[k]}
                                    />
                                ))}
                                <div className="field">
                                    <label htmlFor="gender">
                                        Recorded gender
                                    </label>
                                    <LabeledSelect
                                        id="gender"
                                        name="gender"
                                        required
                                        value={gender}
                                        label={gender || 'Choose…'}
                                        onChange={setGender}
                                        aria-invalid={!!errors.gender}
                                        aria-describedby={
                                            errors.gender
                                                ? 'gender-error'
                                                : undefined
                                        }
                                    >
                                        <option value="">Choose…</option>
                                        {genders.map((item) => (
                                            <option key={item}>{item}</option>
                                        ))}
                                    </LabeledSelect>
                                    {errors.gender && (
                                        <span role="alert" id="gender-error">
                                            {errors.gender}
                                        </span>
                                    )}
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend>Uniform sizes</legend>
                            <div className="gridform">
                                {Object.entries(products).map(([k, p]) => (
                                    <Field
                                        key={k}
                                        name={k}
                                        label={p.label}
                                        options={options(p.sizes)}
                                        defaultValue={fixture?.draft[k]}
                                        error={errors[k]}
                                    />
                                ))}
                            </div>
                        </fieldset>
                        <div className="actions">
                            <button className="primary" disabled={processing}>
                                {processing ? 'Saving…' : 'Save student'}
                            </button>
                            <Link
                                href={fixture ? '/dev/classroom' : '/classroom'}
                            >
                                Cancel
                            </Link>
                        </div>
                    </>
                )}
            </Form>
        </Shell>
    );
}
