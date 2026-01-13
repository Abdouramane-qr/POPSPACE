import * as React from "react"

import { cn } from "@/lib/utils"
import { BaseComponentProps } from "@/types"

/**
 * Propriétés du composant Input
 */
export interface InputProps extends React.InputHTMLAttributes<HTMLInputElement> {
  /**
   * Indique si le champ est en erreur
   */
  error?: boolean;
  /**
   * Texte d'aide affiché sous le champ
   */
  helperText?: string;
}

/**
 * Composant Input - Champ de formulaire stylisé
 * 
 * @param {string} type - Type du champ (text, email, password, etc.)
 * @param {string} className - Classes CSS additionnelles
 * @param {boolean} error - Indique si le champ est en erreur
 * @param {string} helperText - Texte d'aide affiché sous le champ
 * @param {boolean} disabled - Indique si le champ est désactivé
 * 
 * @example
 * ```tsx
 * <Input 
 *   type="email" 
 *   placeholder="Votre email" 
 *   error={hasError} 
 *   helperText={errorText} 
 * />
 * ```
 */
const Input = React.forwardRef<HTMLInputElement, InputProps>(
  ({ className, type, error, helperText, ...props }, ref) => {
    return (
      <>
        <input
          type={type}
          ref={ref}
          data-slot="input"
          className={cn(
            "border-input file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm",
            "focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]",
            error 
              ? "aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive" 
              : "aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive",
            className
          )}
          aria-invalid={error}
          {...props}
        />
        {helperText && (
          <p className="mt-1 text-sm text-muted-foreground">{helperText}</p>
        )}
      </>
    )
  }
)
Input.displayName = "Input"

export { Input }
