/**
 * Types et interfaces pour les composants React
 */

// Types de base pour les variantes de boutons
export type ButtonVariant = 
  | 'default'
  | 'destructive'
  | 'outline'
  | 'secondary'
  | 'ghost'
  | 'link';

export type ButtonSize = 
  | 'default'
  | 'sm'
  | 'lg'
  | 'icon';

// Types pour les cartes
export type CardVariant = 
  | 'default'
  | 'elevated'
  | 'outlined';

// Types pour les badges
export type BadgeVariant = 
  | 'default'
  | 'secondary'
  | 'destructive'
  | 'outline'
  | 'ghost';

// Types pour les alertes
export type AlertVariant = 
  | 'default'
  | 'destructive';

// Props de base pour les composants UI
export interface BaseComponentProps extends React.HTMLAttributes<HTMLElement> {
  className?: string;
  children?: React.ReactNode;
}

// Props pour les composants avec variantes
export interface VariantComponentProps<T = ButtonVariant, S = ButtonSize> extends BaseComponentProps {
  variant?: T;
  size?: S;
}

// Types pour les formulaires
export interface FormFieldProps extends BaseComponentProps {
  label?: string;
  description?: string;
  error?: string | string[];
  required?: boolean;
}

// Types pour les composants de navigation
export interface NavigationItem {
  title: string;
  href: string;
  icon?: React.ComponentType<any>;
  badge?: number | string;
  disabled?: boolean;
  external?: boolean;
}

// Types pour les tableaux de données
export interface DataTableColumn<T = any> {
  accessorKey: string;
  header: string | ((info: any) => React.ReactNode);
  cell?: (info: { row: { original: T }; getValue: () => any }) => React.ReactNode;
  enableSorting?: boolean;
  size?: number;
}

// Types pour les composants d'en-tête
export interface HeaderProps extends BaseComponentProps {
  title: string;
  description?: string;
  actions?: React.ReactNode;
}

// Types pour les composants de mise en page
export interface LayoutProps extends BaseComponentProps {
  sidebar?: React.ReactNode;
  header?: React.ReactNode;
  children: React.ReactNode;
}

// Types pour les composants de formulaire
export interface FormComponentProps extends BaseComponentProps {
  name: string;
  value?: any;
  onChange?: (value: any) => void;
  label?: string;
  placeholder?: string;
  required?: boolean;
}

// Types pour les composants de chargement
export interface LoadingProps extends BaseComponentProps {
  loading?: boolean;
  size?: 'sm' | 'md' | 'lg';
}

// Types pour les composants d'icônes
export interface IconProps extends BaseComponentProps {
  icon: React.ComponentType<any> | string;
  size?: number;
  color?: string;
}