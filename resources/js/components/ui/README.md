# Système de Composants UI

Ce dossier contient tous les composants UI réutilisables pour l'application. Tous les composants suivent les principes de conception suivants :

## Principes de Conception

1. **Accessibilité** : Tous les composants respectent les normes WCAG
2. **Réutilisabilité** : Chaque composant est conçu pour être réutilisable dans différentes parties de l'application
3. **Theming** : Les composants utilisent les classes Tailwind CSS configurées dans `tailwind.config.js`
4. **Typage** : Chaque composant est entièrement typé avec TypeScript

## Convention de Nommage

Les composants UI suivent la convention `NomComposant` avec une majuscule initiale et sont exportés de manière nommée et par défaut.

## Structure

Chaque composant UI suit cette structure :

```tsx
import * as React from "react"
import { cva, type VariantProps } from "class-variance-authority"

import { cn } from "@/lib/utils"

// Définition des variantes avec class-variance-authority
const nomVariante = cva(
  // Classes de base
  "classes de base",
  {
    variants: {
      // Variantes (primary, secondary, etc.)
      variant: {
        primary: "classes pour la variante primary",
        secondary: "classes pour la variante secondary",
      },
      size: {
        sm: "classes pour la taille sm",
        lg: "classes pour la taille lg",
      }
    },
    defaultVariants: {
      variant: "primary",
      size: "sm",
    },
  }
)

// Interface des props
export interface NomComposantProps extends React.HTMLAttributes<HTMLDivElement>, VariantProps<typeof nomVariante> {
  // Propriétés spécifiques
}

// Composant
const NomComposant = React.forwardRef<HTMLDivElement, NomComposantProps>(
  ({ className, variant, size, ...props }, ref) => {
    return (
      <div
        ref={ref}
        className={cn(nomVariante({ variant, size, className }))}
        {...props}
      />
    )
  }
)
NomComposant.displayName = "NomComposant"

export { NomComposant, nomVariante }
```

## Utilisation

Pour utiliser un composant UI :

```tsx
import { Button } from "@/components/ui/button"

function MaPage() {
  return (
    <Button variant="primary" size="lg">
      Mon Bouton
    </Button>
  )
}
```

## Composants Standards

La base de ces composants repose sur Radix UI et ARIA pour assurer l'accessibilité.