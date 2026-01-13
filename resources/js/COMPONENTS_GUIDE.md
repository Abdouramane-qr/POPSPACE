# Système de Composants React Uniformisés

Ce projet utilise un système de composants React uniformisés basé sur des types TypeScript centralisés. Cette approche assure une cohérence dans l'ensemble de l'application React.

## Structure des Types

Tous les types sont définis dans `/resources/js/types/` :
- `index.d.ts` : Types partagés entre le backend et le frontend
- `components.d.ts` : Types spécifiques aux composants React

## Conventions pour les Composants

Chaque composant suit ces conventions :
1. Importation des types depuis `@/types/components`
2. Utilisation de `BaseComponentProps` pour les propriétés communes
3. Extension des types existants si nécessaire
4. Support de `className` et des propriétés additionnelles via `...props`

## Types Disponibles

- `BaseComponentProps` : Propriétés de base (className, children)
- `VariantComponentProps` : Propriétés avec variantes et tailles
- `FormFieldProps` : Propriétés pour les champs de formulaire
- `HeaderProps` : Propriétés pour les composants d'en-tête
- `LayoutProps` : Propriétés pour les composants de mise en page
- `LoadingProps` : Propriétés pour les indicateurs de chargement
- `IconProps` : Propriétés pour les composants d'icônes

## Exemple de Composant Standardisé

```tsx
import { HeaderProps } from '@/types/components';

export default function MyComponent({ 
    title, 
    description,
    className,
    ...props
}: HeaderProps) {
    return (
        <div className={`my-component-class ${className}`} {...props}>
            <h2>{title}</h2>
            {description && <p>{description}</p>}
        </div>
    );
}
```

## Composants Réutilisables

Des composants réutilisables ont été créés :
- `InputField` : Champ de formulaire standardisé
- `LoadingSpinner` : Indicateur de chargement avec différentes tailles
- `Heading` : Titre avec description optionnelle (mis à jour)
- `AlertError` : Message d'erreur stylisé (mis à jour)

Cette architecture permet une maintenabilité et une extensibilité optimales tout en assurant une cohérence visuelle et comportementale à travers l'application.