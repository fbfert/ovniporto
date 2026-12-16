import { DEFAULT_LOCALE, INTL_LOCALE, isLocale, type Locale } from './locales';
import { ptBR } from './pt-BR';
import type { LocalizedDictionary } from './types';

type SourceDictionary = typeof ptBR;

const dictionaries: Partial<Record<Locale, SourceDictionary>> = { [DEFAULT_LOCALE]: ptBR };
let active: Locale = DEFAULT_LOCALE;

/** Makes a language available; sections it does not carry (the panel) come from Portuguese. */
export const registerDictionary = (locale: Locale, dictionary: LocalizedDictionary): void => {
    dictionaries[locale] = { ...ptBR, ...dictionary } as unknown as SourceDictionary;
};

/**
 * Chooses the language of the render. One page renders in one language: the server sets it
 * before each synchronous render and the browser before hydrating.
 */
export const setActiveLocale = (locale: unknown): void => {
    active = isLocale(locale) && dictionaries[locale] ? locale : DEFAULT_LOCALE;
};

export const activeLocale = (): Locale => active;

export const intlLocale = (): string => INTL_LOCALE[active];

/** The interface strings of the active language. Read them at render time, never at import time. */
export const t: SourceDictionary = new Proxy({} as SourceDictionary, {
    get: (_target, key) => (dictionaries[active] ?? ptBR)[key as keyof SourceDictionary],
    has: (_target, key) => key in ptBR,
    ownKeys: () => Reflect.ownKeys(ptBR),
    getOwnPropertyDescriptor: (_target, key) => ({
        configurable: true,
        enumerable: true,
        value: (dictionaries[active] ?? ptBR)[key as keyof SourceDictionary],
    }),
});

export const money = (cents: number): string =>
    (cents / 100).toLocaleString(intlLocale(), { style: 'currency', currency: 'BRL' });

const utcDate = (iso: string): Date => {
    const [y, m, d] = iso.split('-').map(Number);
    return new Date(Date.UTC(y ?? 1970, (m ?? 1) - 1, d ?? 1));
};

/** "2026-10-01" → "01 out" (pt-BR), "01 oct" (es), "Oct 01" (en). */
export const shortDate = (iso: string): string =>
    utcDate(iso).toLocaleDateString(intlLocale(), { day: '2-digit', month: 'short', timeZone: 'UTC' }).replace('.', '');

/** "2026-10-01" → "1 de outubro de 2026", "1 de octubre de 2026", "October 1, 2026". */
export const longDate = (iso: string): string =>
    utcDate(iso).toLocaleDateString(intlLocale(), { day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' });

export type { Locale } from './locales';

/**
 * A section of the dictionary that resolves on every read, for module-level shortcuts such as
 * `const copy = lazySection(() => t.storePage)`: the module loads once, the language changes per page.
 */
export const lazySection = <T extends object>(read: () => T): T =>
    new Proxy({} as T, {
        get: (_target, key) => Reflect.get(read(), key),
        has: (_target, key) => Reflect.has(read(), key),
        ownKeys: () => Reflect.ownKeys(read()),
        getOwnPropertyDescriptor: (_target, key) => {
            const descriptor = Reflect.getOwnPropertyDescriptor(read(), key);
            return descriptor ? { ...descriptor, configurable: true } : undefined;
        },
    });
