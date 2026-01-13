import { HeaderProps } from '@/types/components';

export default function Heading({ 
    title, 
    description,
    className,
    ...props
}: HeaderProps) {
    return (
        <div className={`mb-8 space-y-0.5 ${className}`} {...props}>
            <h2 className="text-xl font-semibold tracking-tight">{title}</h2>
            {description && (
                <p className="text-sm text-muted-foreground">{description}</p>
            )}
        </div>
    );
}
