import * as React from "react"

import { cn } from "@/lib/utils"
import { BaseComponentProps, CardVariant } from "@/types"

/**
 * Variants disponibles pour le composant Card
 */
const cardVariants = {
  default: "bg-card text-card-foreground flex flex-col gap-6 rounded-xl border py-6 shadow-sm",
  elevated: "bg-card text-card-foreground flex flex-col gap-6 rounded-xl border py-6 shadow-lg",
  outlined: "bg-card text-card-foreground flex flex-col gap-6 rounded-xl border-2 py-6 shadow-none"
};

/**
 * Propriétés du composant Card
 */
export interface CardProps extends React.HTMLAttributes<HTMLDivElement> {
  variant?: CardVariant;
}

/**
 * Composant Card - Une carte de contenu stylisée
 * 
 * @param {CardVariant} variant - Variante de la carte (default, elevated, outlined)
 * @param {string} className - Classes CSS additionnelles
 * @param {React.ReactNode} children - Contenu de la carte
 * 
 * @example
 * ```tsx
 * <Card variant="default">
 *   <CardHeader>
 *     <CardTitle>Titre de la carte</CardTitle>
 *     <CardDescription>Description</CardDescription>
 *   </CardHeader>
 *   <CardContent>Contenu de la carte</CardContent>
 * </Card>
 * ```
 */
function Card({ className, variant = 'default', ...props }: CardProps) {
  return (
    <div
      data-slot="card"
      className={cn(
        cardVariants[variant],
        className
      )}
      {...props}
    />
  )
}

/**
 * En-tête de la carte
 */
function CardHeader({ className, ...props }: BaseComponentProps) {
  return (
    <div
      data-slot="card-header"
      className={cn("flex flex-col gap-1.5 px-6", className)}
      {...props}
    />
  )
}

/**
 * Titre de la carte
 */
function CardTitle({ className, ...props }: BaseComponentProps) {
  return (
    <div
      data-slot="card-title"
      className={cn("leading-none font-semibold", className)}
      {...props}
    />
  )
}

/**
 * Description de la carte
 */
function CardDescription({ className, ...props }: BaseComponentProps) {
  return (
    <div
      data-slot="card-description"
      className={cn("text-muted-foreground text-sm", className)}
      {...props}
    />
  )
}

/**
 * Contenu principal de la carte
 */
function CardContent({ className, ...props }: BaseComponentProps) {
  return (
    <div
      data-slot="card-content"
      className={cn("px-6", className)}
      {...props}
    />
  )
}

/**
 * Pied de page de la carte
 */
function CardFooter({ className, ...props }: BaseComponentProps) {
  return (
    <div
      data-slot="card-footer"
      className={cn("flex items-center px-6", className)}
      {...props}
    />
  )
}

export { Card, CardHeader, CardFooter, CardTitle, CardDescription, CardContent }
