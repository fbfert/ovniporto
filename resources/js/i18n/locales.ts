/** The languages of the public site. pt-BR is the source and lives at the root of every path. */
export const LOCALES = ['pt-BR', 'es', 'en'] as const;

export type Locale = (typeof LOCALES)[number];

export const DEFAULT_LOCALE = 'pt-BR' satisfies Locale;

/** Short labels of the PT · ES · EN switcher, the same in every language. */
export const LOCALE_SHORT: Record<Locale, string> = { 'pt-BR': 'PT', es: 'ES', en: 'EN' };

/** Each language named in itself, for the switcher's accessible names. */
export const LOCALE_ENDONYM: Record<Locale, string> = { 'pt-BR': 'Português', es: 'Español', en: 'English' };

/** BCP 47 tag used by Intl and by the lang attribute. */
export const INTL_LOCALE: Record<Locale, string> = { 'pt-BR': 'pt-BR', es: 'es', en: 'en-US' };

export const isLocale = (value: unknown): value is Locale =>
    typeof value === 'string' && (LOCALES as readonly string[]).includes(value);

/** The site language that fits a browser language such as "es-AR" or "en-GB", if any. */
export const localeFromBrowser = (language: string): Locale | null => {
    const base = language.toLowerCase().split('-')[0];
    if (base === 'pt') return 'pt-BR';
    if (base === 'es') return 'es';
    if (base === 'en') return 'en';
    return null;
};

/**
 * The first-visit suggestion, written in the language it suggests (a Spanish browser on a
 * Portuguese page reads it in Spanish), so it does not belong to any page dictionary.
 */
export const LOCALE_SUGGESTION: Record<Locale, { question: string; go: string; dismiss: string }> = {
    'pt-BR': { question: 'Prefere ler em português?', go: 'Ver em português', dismiss: 'Não, obrigado' },
    es: { question: '¿Prefieres leer en español?', go: 'Ver en español', dismiss: 'No, gracias' },
    en: { question: 'Would you rather read in English?', go: 'Read in English', dismiss: 'No, thanks' },
};

/** localStorage key: set once the visitor picks a language or turns the suggestion down. */
export const LOCALE_CHOICE_KEY = 'ovniporto:idioma';
