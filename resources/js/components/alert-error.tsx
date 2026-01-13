import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { AlertCircleIcon } from 'lucide-react';
import { BaseComponentProps } from '@/types/components';

interface AlertErrorProps extends BaseComponentProps {
    errors: string[];
    title?: string;
}

export default function AlertError({ 
    errors, 
    title,
    className,
    ...props
}: AlertErrorProps) {
    return (
        <Alert variant="destructive" className={className} {...props}>
            <AlertCircleIcon />
            <AlertTitle>{title || 'Something went wrong.'}</AlertTitle>
            <AlertDescription>
                <ul className="list-inside list-disc text-sm">
                    {Array.from(new Set(errors)).map((error, index) => (
                        <li key={index}>{error}</li>
                    ))}
                </ul>
            </AlertDescription>
        </Alert>
    );
}
