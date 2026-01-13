import AppLayoutTemplate from '@/layouts/app/app-sidebar-layout';
import { type BreadcrumbItem } from '@/types';
import { type ReactNode } from 'react';
import { LayoutProps } from '@/types/components';

interface AppLayoutProps extends LayoutProps {
    breadcrumbs?: BreadcrumbItem[];
}

export default ({ children, breadcrumbs, className, ...props }: AppLayoutProps) => (
    <AppLayoutTemplate breadcrumbs={breadcrumbs} className={className} {...props}>
        {children}
    </AppLayoutTemplate>
);
