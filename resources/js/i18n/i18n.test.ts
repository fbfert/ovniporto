import { afterEach, describe, expect, it } from 'vitest';
import { en } from './en';
import { es } from './es';
import { money, registerDictionary, setActiveLocale, t } from './index';
import { localeFromBrowser } from './locales';
import { isLocalizedPath, localizePath, switchLocale } from './paths';
import { ptBR } from './pt-BR';

registerDictionary('es', es);
registerDictionary('en', en);

afterEach(() => setActiveLocale('pt-BR'));

/** Every leaf path of a dictionary ("store.brazilOnly"), functions included as leaves. */
const leaves = (value: unknown, prefix = ''): string[] =>
    value !== null && typeof value === 'object' && !Array.isArray(value)
        ? Object.entries(value).flatMap(([key, child]) => leaves(child, prefix ? `${prefix}.${key}` : key))
        : [prefix];

describe('dictionaries', () => {
    it('gives Spanish and English every public text Portuguese has', () => {
        const expected = leaves(ptBR)
            .filter((path) => !path.startsWith('panel.'))
            .sort();

        expect(leaves(es).sort()).toEqual(expected);
        expect(leaves(en).sort()).toEqual(expected);
    });

    it('never calls the story a legend in the site voice', () => {
        expect(JSON.stringify(es)).not.toMatch(/leyenda/i);
        expect(JSON.stringify(en)).not.toMatch(/\blegends?\b/i);
    });

    it('switches the dictionary and the money format with the page language', () => {
        setActiveLocale('en');
        expect(t.store.brazilOnly).toBe(en.store.brazilOnly);
        expect(money(1990)).toMatch(/R\$\s?19\.90/);

        setActiveLocale('pt-BR');
        expect(t.store.brazilOnly).toBe(ptBR.store.brazilOnly);
        expect(money(1990)).toMatch(/R\$\s?19,90/);
    });
});

describe('localized paths', () => {
    it('translates public paths and keeps query and hash', () => {
        expect(localizePath('/origem', 'es')).toBe('/es/origen');
        expect(localizePath('/loja/adesivo?cor=verde#fotos', 'en')).toBe('/en/store/adesivo?cor=verde#fotos');
        expect(localizePath('/relatos/12', 'en')).toBe('/en/sightings/12');
        expect(localizePath('/origem', 'pt-BR')).toBe('/origem');
    });

    it('leaves Portuguese-only paths alone', () => {
        expect(localizePath('/checkout', 'es')).toBe('/checkout');
        expect(localizePath('/painel', 'en')).toBe('/painel');
        expect(isLocalizedPath('/checkout')).toBe(false);
        expect(isLocalizedPath('/es/tienda')).toBe(true);
    });

    it('finds the same page in another language', () => {
        expect(switchLocale('/es/origen/cachi', 'en')).toBe('/en/origin/cachi');
        expect(switchLocale('/en/store', 'pt-BR')).toBe('/loja');
        expect(switchLocale('/', 'es')).toBe('/es');
    });

    it('reads the browser language', () => {
        expect(localeFromBrowser('es-AR')).toBe('es');
        expect(localeFromBrowser('en-GB')).toBe('en');
        expect(localeFromBrowser('pt-PT')).toBe('pt-BR');
        expect(localeFromBrowser('de-DE')).toBeNull();
    });
});
