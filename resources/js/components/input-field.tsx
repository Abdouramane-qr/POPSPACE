import { FormComponentProps } from '@/types/components';

export default function InputField({ 
    name, 
    value, 
    onChange, 
    label, 
    placeholder, 
    required, 
    className,
    error,
    ...props
}: FormComponentProps & { error?: string | string[] }) {
    return (
        <div className={`space-y-2 ${className}`} {...props}>
            {label && (
                <label htmlFor={name} className="block text-sm font-medium">
                    {label} {required && <span className="text-destructive">*</span>}
                </label>
            )}
            <input
                id={name}
                name={name}
                value={value}
                onChange={(e) => onChange?.(e.target.value)}
                placeholder={placeholder}
                required={required}
                className="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50"
            />
            {error && (
                <p className="text-sm font-medium text-destructive">
                    {Array.isArray(error) ? error[0] : error}
                </p>
            )}
        </div>
    );
}