/**
 * Configuration du thème de l'application
 * Ce fichier centralise toutes les couleurs, tailles et styles globaux
 */

// Couleurs de base du thème POPSPACE
export const themeColors = {
  primary: {
    DEFAULT: '#217EFD',
    light: '#4A90FF',
    dark: '#1a66d9',
  },
  secondary: {
    DEFAULT: '#6c757d',
    light: '#828a92',
    dark: '#565d65',
  },
  success: {
    DEFAULT: '#27ae60',
    light: '#2ecc71',
    dark: '#219653',
  },
  warning: {
    DEFAULT: '#f39c12',
    light: '#f1c40f',
    dark: '#e67e22',
  },
  danger: {
    DEFAULT: '#e74c3c',
    light: '#ff6b6b',
    dark: '#c0392b',
  },
  info: {
    DEFAULT: '#3498db',
    light: '#5dade2',
    dark: '#2980b9',
  },
  gray: {
    50: '#f9fafb',
    100: '#f3f4f6',
    200: '#e5e7eb',
    300: '#d1d5db',
    400: '#9ca3af',
    500: '#6b7280',
    600: '#4b5563',
    700: '#374151',
    800: '#1f2937',
    900: '#111827',
  }
};

// Espacements standardisés
export const spacing = {
  xs: '0.25rem',  // 4px
  sm: '0.5rem',  // 8px
  md: '1rem',    // 16px
  lg: '1.5rem',  // 24px
  xl: '2rem',    // 32px
  '2xl': '3rem', // 48px
  '3xl': '4rem', // 64px
};

// Typographie
export const typography = {
  sizes: {
    xs: '0.75rem',  // 12px
    sm: '0.875rem', // 14px
    base: '1rem',   // 16px
    lg: '1.125rem', // 18px
    xl: '1.25rem',  // 20px
    '2xl': '1.5rem',// 24px
    '3xl': '1.875rem', // 30px
    '4xl': '2.25rem',  // 36px
  },
  weights: {
    thin: '100',
    extralight: '200',
    light: '300',
    normal: '400',
    medium: '500',
    semibold: '600',
    bold: '700',
    extrabold: '800',
    black: '900',
  }
};

// Bordures
export const borders = {
  radius: {
    sm: '0.125rem',  // 2px
    md: '0.25rem',   // 4px
    lg: '0.5rem',    // 8px
    xl: '0.75rem',   // 12px
    '2xl': '1rem',   // 16px
    full: '9999px',  // Full circle
  },
  width: {
    sm: '1px',
    md: '2px',
    lg: '3px',
  }
};

// Ombres
export const shadows = {
  sm: '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
  md: '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
  lg: '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
  xl: '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
  '2xl': '0 25px 50px -12px rgba(0, 0, 0, 0.25)',
  inner: 'inset 0 2px 4px 0 rgba(0, 0, 0, 0.06)',
};

// Animations
export const animations = {
  ease: 'ease-in-out',
  duration: {
    fast: '150ms',
    normal: '300ms',
    slow: '500ms',
  }
};