import { en } from './en';
import { es } from './es';
import { registerDictionary } from './index';

/** Server rendering keeps every language in memory: each request renders in its own. */
export function registerAllLocales(): void {
    registerDictionary('es', es);
    registerDictionary('en', en);
}
