import { usePage } from '@inertiajs/react';
import { useState, useSyncExternalStore } from 'react';
import { INTL_LOCALE, LOCALE_CHOICE_KEY, LOCALE_SUGGESTION, localeFromBrowser, type Locale } from '@/i18n/locales';
import { isLocalizedPath, switchLocale } from '@/i18n/paths';
import type { SharedProps } from '@/types';
import { rememberLocaleChoice } from './LanguageSwitcher';

const noSubscription = () => () => {};

/** The browser's language among the site's, unless a language was already picked or turned down. */
const browserChoice = (): Locale | null => {
    try {
        if (window.localStorage.getItem(LOCALE_CHOICE_KEY)) return null;
    } catch {
        return null;
    }
    return localeFromBrowser(navigator.languages?.[0] ?? navigator.language ?? '');
};

/**
 * First visit from a browser in another of the site's languages: a small card offers the same page
 * in that language, written in it. Never redirects; once answered (or a language is picked in the
 * switcher) it does not come back. Browser-only, so the server's HTML never carries it.
 */
export function LanguageSuggestion() {
    const { url, props } = usePage<SharedProps>();
    const [dismissed, setDismissed] = useState(false);
    // Read on the client only (the server snapshot is null), with nothing to subscribe to.
    const browser = useSyncExternalStore(noSubscription, browserChoice, () => null);
    const suggested = !dismissed && browser && browser !== props.locale && isLocalizedPath(url) ? browser : null;

    if (!suggested) return null;
    const text = LOCALE_SUGGESTION[suggested];

    return (
        <aside
            lang={INTL_LOCALE[suggested]}
            aria-label={text.question}
            className="fixed bottom-4 left-4 z-[60] max-w-[calc(100vw-2rem)] rounded-[22px] border border-moonlight/12 bg-night p-4 text-moonlight shadow-[0_18px_40px_-18px_rgb(6_17_33/0.6)] motion-safe:animate-[rise_320ms_var(--ease-snap)] sm:max-w-sm"
        >
            <p className="font-script text-2xl text-beam-glow">{text.question}</p>
            <div className="mt-3 flex flex-wrap gap-2">
                <a
                    href={switchLocale(url, suggested)}
                    hrefLang={INTL_LOCALE[suggested]}
                    onClick={() => rememberLocaleChoice(suggested)}
                    className="inline-flex min-h-11 items-center rounded-full bg-beam px-5 font-semibold text-night outline-none focus-visible:ring-2 focus-visible:ring-beam-glow"
                >
                    {text.go}
                </a>
                <button
                    type="button"
                    onClick={() => {
                        rememberLocaleChoice(props.locale);
                        setDismissed(true);
                    }}
                    className="inline-flex min-h-11 items-center rounded-full px-4 font-semibold outline-none hover:text-beam-glow focus-visible:ring-2 focus-visible:ring-beam"
                >
                    {text.dismiss}
                </button>
            </div>
        </aside>
    );
}
