/**
 * POPSPACE - Configuration du Branding
 *
 * Centralise toutes les valeurs de design pour maintenir une cohérence visuelle
 * sur toute la plateforme.
 *
 * @see ../../../BRANDING.md pour la documentation complète
 */

export const POPSPACE_COLORS = {
    // Couleurs principales
    primary: '#217EFD',
    primaryDark: '#1a66d9',
    primaryLight: 'rgba(33, 126, 253, 0.1)',

    // Couleurs de support
    success: '#27ae60',
    error: '#e74c3c',
    warning: '#f39c12',

    // Couleurs neutres
    textPrimary: '#333333',
    textSecondary: '#666666',
    textMuted: '#B3B3B3',
    bgLight: '#F1F5F7',
    bgWhite: '#FFFFFF',

    // Réseaux sociaux
    snapchat: {
        start: '#FFFC00',
        end: '#f1c40f',
    },
    whatsapp: {
        start: '#25D366',
        end: '#20b358',
    },
    instagram: {
        colors: ['#f09433', '#e6683c', '#dc2743', '#cc2366', '#bc1888'],
    },
    facebook: {
        start: '#1877F2',
        end: '#166fe5',
    },
} as const;

export const POPSPACE_GRADIENTS = {
    primary: 'linear-gradient(135deg, #217EFD 0%, #1a66d9 100%)',
    primaryHover: 'linear-gradient(135deg, #1a66d9 0%, #217EFD 100%)',
    secondary: 'linear-gradient(135deg, #F1F5F7, #e2e8f0)',
    shimmer: 'linear-gradient(90deg, #217EFD, #1a66d9, #217EFD)',
    light: 'linear-gradient(135deg, rgba(33, 126, 253, 0.1), rgba(26, 102, 217, 0.05))',
} as const;

export const POPSPACE_SHADOWS = {
    light: '0 4px 15px rgba(0, 0, 0, 0.08)',
    medium: '0 10px 30px rgba(0, 0, 0, 0.12)',
    strong: '0 20px 60px rgba(0, 0, 0, 0.16)',
    primary: '0 10px 30px rgba(33, 126, 253, 0.3)',
    primaryLight: '0 4px 15px rgba(33, 126, 253, 0.2)',
    primaryHover: '0 15px 35px rgba(33, 126, 253, 0.4)',
} as const;

export const POPSPACE_RADIUS = {
    small: '12px',
    medium: '15px',
    large: '20px',
    xlarge: '25px',
    circle: '50%',
} as const;

export const POPSPACE_SPACING = {
    xs: '10px',
    sm: '15px',
    md: '20px',
    lg: '25px',
    xl: '40px',
    xxl: '50px',
} as const;

export const POPSPACE_TRANSITIONS = {
    standard: 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)',
    fast: 'all 0.2s cubic-bezier(0.4, 0, 0.2, 1)',
    slow: 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)',
} as const;

export const POPSPACE_TYPOGRAPHY = {
    fontFamily: "'Instrument Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
    sizes: {
        h1: '3rem',      // 48px
        h2: '2.2rem',    // 35px
        h3: '1.5rem',    // 24px
        body: '1rem',    // 16px
        small: '0.875rem', // 14px
        tiny: '0.75rem',   // 12px
    },
    weights: {
        regular: 400,
        medium: 500,
        semibold: 600,
        bold: 700,
    },
} as const;

export const POPSPACE_BREAKPOINTS = {
    mobile: '768px',
    tablet: '1024px',
    desktop: '1025px',
} as const;

/**
 * Classes Tailwind pré-configurées pour une utilisation rapide
 */
export const POPSPACE_CLASSES = {
    // Boutons
    btnPrimary: 'h-14 rounded-2xl bg-gradient-to-r from-[#217EFD] to-[#1a66d9] font-semibold text-white hover:shadow-[0_10px_30px_rgba(33,126,253,0.4)] transition-all',
    btnSecondary: 'h-14 rounded-2xl bg-gradient-to-r from-gray-100 to-gray-200 font-semibold text-gray-700 hover:from-gray-200 hover:to-gray-300 transition-all',
    btnGhost: 'rounded-2xl border-2 border-[#217EFD] text-[#217EFD] hover:bg-[rgba(33,126,253,0.1)] transition-all',

    // Inputs
    input: 'h-14 rounded-2xl border-2 border-gray-200 text-base transition-all focus:border-[#217EFD] focus:shadow-[0_0_0_4px_rgba(33,126,253,0.1)]',

    // Cards
    card: 'rounded-2xl border-2 border-gray-200 bg-white p-6 transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:-translate-y-1',

    // Containers
    container: 'mx-auto max-w-4xl p-5',
    containerLarge: 'mx-auto max-w-6xl p-5',

    // Headers
    header: 'relative overflow-hidden bg-gradient-to-br from-[#217EFD] to-[#1a66d9] px-10 py-12 text-center text-white',

    // Badges
    badge: 'inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[rgba(33,126,253,0.1)] to-[rgba(26,102,217,0.05)] px-4 py-2 text-xs font-semibold text-[#217EFD]',

    // Animations
    shimmer: 'h-1.5 bg-gradient-to-r from-[#217EFD] via-[#1a66d9] to-[#217EFD] bg-[length:200%_100%] animate-[shimmer_3s_ease-in-out_infinite]',
    slideIn: 'animate-[slideIn_0.4s_ease-out]',

    // Text
    textPrimary: 'text-[#333333]',
    textSecondary: 'text-[#666666]',
    textMuted: 'text-[#B3B3B3]',
    textGradient: 'bg-gradient-to-r from-[#217EFD] to-[#1a66d9] bg-clip-text text-transparent',

    // Backgrounds
    bgGradient: 'bg-gradient-to-br from-[#217EFD] to-[#1a66d9]',
    bgLight: 'bg-[#F1F5F7]',
} as const;

/**
 * Pays africains supportés
 */
export const PAYS_AFRIQUE = [
    { code: 'BF', nom: 'Burkina Faso', emoji: '🇧🇫' },
    { code: 'CI', nom: "Côte d'Ivoire", emoji: '🇨🇮' },
    { code: 'ML', nom: 'Mali', emoji: '🇲🇱' },
    { code: 'SN', nom: 'Sénégal', emoji: '🇸🇳' },
    { code: 'NE', nom: 'Niger', emoji: '🇳🇪' },
    { code: 'TG', nom: 'Togo', emoji: '🇹🇬' },
    { code: 'BJ', nom: 'Bénin', emoji: '🇧🇯' },
] as const;

/**
 * Statuts professionnels
 */
export const STATUTS_PROFESSIONNELS = [
    { value: 'eleve', label: '🎓 Élève / Étudiant' },
    { value: 'entrepreneur', label: '🚀 Entrepreneur / Commerçant' },
    { value: 'fonctionnaire', label: '🏛️ Fonctionnaire / Employé' },
] as const;

/**
 * Réseaux sociaux
 */
export const RESEAUX_SOCIAUX = [
    { platform: 'snapchat', label: 'Snapchat', emoji: '📱', color: POPSPACE_COLORS.snapchat },
    { platform: 'whatsapp', label: 'WhatsApp', emoji: '💬', color: POPSPACE_COLORS.whatsapp },
    { platform: 'instagram', label: 'Instagram', emoji: '📸', color: POPSPACE_COLORS.instagram },
    { platform: 'facebook', label: 'Facebook', emoji: '👥', color: POPSPACE_COLORS.facebook },
] as const;

/**
 * Helper function pour obtenir le nom complet d'un pays
 */
export const getNomPays = (code: string): string => {
    const pays = PAYS_AFRIQUE.find(p => p.code === code);
    return pays ? `${pays.emoji} ${pays.nom}` : code;
};

/**
 * Helper function pour obtenir le label d'un statut professionnel
 */
export const getLabelStatut = (value: string): string => {
    const statut = STATUTS_PROFESSIONNELS.find(s => s.value === value);
    return statut?.label || value;
};
