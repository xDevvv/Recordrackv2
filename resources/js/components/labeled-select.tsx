import {
    useEffect,
    useRef,
    useState,
    type ComponentProps,
    type ReactNode,
} from 'react';

export default function LabeledSelect({
    id,
    value,
    label,
    onChange,
    children,
    ...attributes
}: {
    id: string;
    value: string;
    label: string;
    onChange: (value: string) => void;
    children: ReactNode;
} & Pick<
    ComponentProps<'select'>,
    'name' | 'required' | 'aria-invalid' | 'aria-describedby'
>) {
    const select = useRef<HTMLSelectElement>(null);
    const measure = useRef<HTMLSpanElement>(null);
    const [clipped, setClipped] = useState(false);

    useEffect(() => {
        const field = select.current;
        const text = measure.current;
        if (!field || !text) return;
        function checkWidth() {
            if (!field || !text) return;
            const style = getComputedStyle(field);
            const padding =
                parseFloat(style.paddingLeft) + parseFloat(style.paddingRight);
            const arrow = parseFloat(style.fontSize);
            setClipped(
                text.getBoundingClientRect().width >
                    field.clientWidth - padding - arrow,
            );
        }
        const observer = new ResizeObserver(checkWidth);
        observer.observe(field);
        observer.observe(text);
        return () => observer.disconnect();
    }, []);

    return (
        <div className="report-select">
            <select
                {...attributes}
                ref={select}
                id={id}
                value={value}
                onChange={(e) => onChange(e.target.value)}
            >
                {children}
            </select>
            <span className="select-measure" aria-hidden="true">
                <span ref={measure}>{label}</span>
            </span>
            {clipped && (
                <small aria-hidden="true" className="report-selection">
                    {label}
                </small>
            )}
        </div>
    );
}
