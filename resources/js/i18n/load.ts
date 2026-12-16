import { registerDictionary, setActiveLocale } from './index';
import { DEFAULT_LOCALE, isLocale } from './locales';

/**
 * Browser start: fetches only the dictionary of the page's language (Portuguese is already in the
 * main bundle) and makes it active before React hydrates the server's HTML.
 */
export async function loadLocale(locale: unknown): Promise<void> {
    if (isLocale(locale) && locale !== DEFAULT_LOCALE) {
        const dictionary = locale === 'es' ? (await import('./es')).es : (await import('./en')).en;
        registerDictionary(locale, dictionary);
    }
    setActiveLocale(locale);
}
