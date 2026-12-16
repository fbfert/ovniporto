import { activeLocale } from './index';
import { DEFAULT_LOCALE, LOCALES, type Locale } from './locales';
import table from './paths.json';

/**
 * Public pages exist in every language: pt-BR at the root (/origem), the others under a prefix with
 * translated segments (/es/origen, /en/origin). The same table registers the Laravel routes
 * (App\Http\Localization\LocalizedPaths). Paths outside it (checkout, panel) exist only in Portuguese.
 */
type Translated = Record<Exclude<Locale, typeof DEFAULT_LOCALE>, string>;
const PATHS = table as Record<string, Translated>;

const segments = (path: string): string[] => path.split('/').filter(Boolean);

const templateIn = (template: string, locale: Locale): string =>
    locale === DEFAULT_LOCALE ? template : (PATHS[template]?.[locale] ?? template);

/** Fills a template with the parameters read from a path, or null when they do not fit. */
const matchTemplate = (template: string, path: string): Record<string, string> | null => {
    const want = segments(template);
    const have = segments(path);
    if (want.length !== have.length) return null;
    const params: Record<string, string> = {};
    for (let i = 0; i < want.length; i++) {
        const part = want[i]!;
        if (part.startsWith('{')) params[part] = have[i]!;
        else if (part !== have[i]) return null;
    }
    return params;
};

const fill = (template: string, params: Record<string, string>): string =>
    template.replace(/\{\w+\}/g, (name) => params[name] ?? name);

const prefixed = (path: string, locale: Locale): string =>
    locale === DEFAULT_LOCALE ? path : path === '/' ? `/${locale}` : `/${locale}${path}`;

/** Splits "/es/origen?x=1#y" into the language, the bare path and the rest. */
const parse = (url: string): { locale: Locale; path: string; rest: string } => {
    const cut = url.search(/[?#]/);
    const path = cut === -1 ? url : url.slice(0, cut);
    const rest = cut === -1 ? '' : url.slice(cut);
    const [first] = segments(path);
    const locale = LOCALES.find((l) => l !== DEFAULT_LOCALE && l === first);
    if (!locale) return { locale: DEFAULT_LOCALE, path: path || '/', rest };
    const bare = path.slice(locale.length + 1) || '/';
    return { locale, path: bare, rest };
};

/** The Portuguese template a localized path comes from, with its parameters. */
const sourceOf = (path: string, locale: Locale): { template: string; params: Record<string, string> } | null => {
    for (const template of Object.keys(PATHS)) {
        const params = matchTemplate(templateIn(template, locale), path);
        if (params) return { template, params };
    }
    return null;
};

/** "/origem/atlas" in the given language: "/es/origen/atlas". Unknown paths come back unchanged. */
export const localizePath = (url: string, locale: Locale = activeLocale()): string => {
    if (!url.startsWith('/') || url.startsWith('//')) return url;
    const { path, rest } = parse(url);
    const source = sourceOf(path, DEFAULT_LOCALE);
    if (!source) return url;
    return prefixed(fill(templateIn(source.template, locale), source.params), locale) + rest;
};

/** The same page in another language, from a localized URL ("/es/origen" → "/en/origin"). */
export const switchLocale = (url: string, locale: Locale): string => {
    const parsed = parse(url);
    const source = sourceOf(parsed.path, parsed.locale);
    if (!source) return prefixed('/', locale);
    return prefixed(fill(templateIn(source.template, locale), source.params), locale) + parsed.rest;
};

/** Whether a path has versions in every language. */
export const isLocalizedPath = (url: string): boolean => {
    const parsed = parse(url);
    return sourceOf(parsed.path, parsed.locale) !== null;
};
