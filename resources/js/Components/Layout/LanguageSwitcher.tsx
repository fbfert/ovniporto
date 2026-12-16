import { usePage } from '@inertiajs/react';
import { useEffect, useRef } from 'react';
import { t } from '@/i18n';
import { INTL_LOCALE, LOCALE_CHOICE_KEY, LOCALE_ENDONYM, LOCALE_SHORT, LOCALES, type Locale } from '@/i18n/locales';
import { switchLocale } from '@/i18n/paths';
import type { SharedProps } from '@/types';

const remember = (locale: Locale) => {
    try {
        window.localStorage.setItem(LOCALE_CHOICE_KEY, locale);
    } catch {
        // Private mode without storage: the suggestion may come back, nothing else changes.
    }
};

/** The links to this page in each language. Plain links: a new language loads its own dictionary. */
function useLanguageLinks() {
    const { url, props } = usePage<SharedProps>();
    return LOCALES.map((locale) => ({
        locale,
        href: switchLocale(url, locale),
        current: locale === props.locale,
    }));
}

/** PT · ES · EN, for the footer and the mobile menu (both on night). */
export function LanguageRow({ className = '' }: { className?: string }) {
    const links = useLanguageLinks();
    return (
        <nav aria-label={t.language.switcher} className={className}>
            <ul className="flex flex-wrap items-center gap-1">
                {links.map((link) => (
                    <li key={link.locale}>
                        <a
                            href={link.href}
                            hrefLang={INTL_LOCALE[link.locale]}
                            lang={INTL_LOCALE[link.locale]}
                            aria-current={link.current ? 'true' : undefined}
                            aria-label={LOCALE_ENDONYM[link.locale]}
                            onClick={() => remember(link.locale)}
                            className="inline-flex min-h-11 min-w-11 items-center justify-center rounded-full px-3 font-display text-sm font-bold tracking-[0.04em] outline-none hover:text-beam-glow focus-visible:ring-2 focus-visible:ring-beam aria-[current]:bg-moonlight/10 aria-[current]:text-beam-glow"
                        >
                            {LOCALE_SHORT[link.locale]}
                        </a>
                    </li>
                ))}
            </ul>
        </nav>
    );
}

/** The pill's language button: the current code, opening the three languages by name. */
export function LanguagePill() {
    const links = useLanguageLinks();
    const details = useRef<HTMLDetailsElement>(null);
    const current = links.find((link) => link.current) ?? links[0]!;

    // Closes like a menu: a click outside or Escape.
    useEffect(() => {
        const close = (event: MouseEvent | KeyboardEvent) => {
            const el = details.current;
            if (!el?.open) return;
            if (event instanceof KeyboardEvent ? event.key === 'Escape' : !el.contains(event.target as Node)) {
                el.open = false;
                if (event instanceof KeyboardEvent) el.querySelector('summary')?.focus();
            }
        };
        document.addEventListener('click', close);
        document.addEventListener('keydown', close);
        return () => {
            document.removeEventListener('click', close);
            document.removeEventListener('keydown', close);
        };
    }, []);

    return (
        <details ref={details} className="relative">
            <summary
                aria-label={`${t.language.switcher}: ${LOCALE_ENDONYM[current.locale]}`}
                className="inline-flex size-11 cursor-pointer list-none items-center justify-center rounded-full font-display text-[0.8rem] font-bold tracking-[0.04em] outline-none select-none focus-visible:ring-2 focus-visible:ring-beam [&::-webkit-details-marker]:hidden"
            >
                {LOCALE_SHORT[current.locale]}
            </summary>
            <ul className="absolute top-[calc(100%+0.75rem)] right-0 z-10 w-44 rounded-[22px] border border-moonlight/12 bg-night p-2 text-moonlight shadow-[0_18px_40px_-18px_rgb(6_17_33/0.6)]">
                {links.map((link) => (
                    <li key={link.locale}>
                        <a
                            href={link.href}
                            hrefLang={INTL_LOCALE[link.locale]}
                            lang={INTL_LOCALE[link.locale]}
                            aria-current={link.current ? 'true' : undefined}
                            onClick={() => remember(link.locale)}
                            className="flex min-h-11 items-center justify-between gap-3 rounded-full px-4 font-medium outline-none hover:bg-moonlight/8 focus-visible:ring-2 focus-visible:ring-beam aria-[current]:text-beam-glow"
                        >
                            {LOCALE_ENDONYM[link.locale]}
                            <span aria-hidden className="font-display text-xs font-bold tracking-[0.04em] opacity-60">
                                {LOCALE_SHORT[link.locale]}
                            </span>
                        </a>
                    </li>
                ))}
            </ul>
        </details>
    );
}

export { remember as rememberLocaleChoice };
