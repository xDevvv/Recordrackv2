import { useState, type ComponentProps } from 'react';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

const profileLimit = 255;

export default function ProfileInput({
    name,
    label,
    error,
    className,
    ...props
}: Pick<ComponentProps<'input'>, 'autoFocus' | 'defaultValue' | 'className'> & {
    name: 'name' | 'email';
    label: string;
    error?: string;
}) {
    const [lengthError, setLengthError] = useState('');
    const message = lengthError || error;
    const hintId = name + '-limit';
    const errorId = name + '-error';

    return (
        <div className="grid min-w-0 gap-2">
            <Label htmlFor={name}>{label}</Label>
            <Input
                {...props}
                className={className}
                id={name}
                name={name}
                type={name === 'email' ? 'email' : 'text'}
                autoComplete={name === 'email' ? 'username' : 'name'}
                placeholder={
                    name === 'email' ? 'email@example.com' : 'Full name'
                }
                required
                aria-invalid={!!message}
                aria-describedby={message ? hintId + ' ' + errorId : hintId}
                onChange={({ currentTarget }) => {
                    const tooLong =
                        Array.from(currentTarget.value.trim()).length >
                        profileLimit;
                    const feedback = tooLong
                        ? 'Enter 255 characters or fewer.'
                        : '';
                    currentTarget.setCustomValidity(feedback);
                    setLengthError(feedback);
                }}
            />
            <p id={hintId} className="text-sm text-muted-foreground">
                Up to {profileLimit} characters.
            </p>
            <InputError id={errorId} role="alert" message={message} />
        </div>
    );
}
