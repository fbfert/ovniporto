import type { ReactNode } from 'react';
import { PageCover } from '@/Components/Content/PageCover';
import { Prose } from '@/Components/Content/Prose';
import { BeamIcon, StampIcon } from '@/Components/Icons';
import { SeoHead } from '@/Components/Layout/SeoHead';
import { Section } from '@/Components/Ui/Section';
import { usePage } from '@inertiajs/react';
import { activeLocale, lazySection, longDate, t } from '@/i18n';
import { DEFAULT_LOCALE } from '@/i18n/locales';
import { switchLocale } from '@/i18n/paths';
import { PublicLayout } from '@/Layouts/PublicLayout';

const copy = lazySection(() => t.legalPage);

interface Props {
    kind: 'privacy' | 'terms';
    html: string;
    toc: { id: string; title: string }[];
    updatedAt: string | null;
    draft: boolean;
    practices: { title: string; items: string[] } | null;
}

/** "O que fazemos na prática": guarantees built from the code, so they hold even while the legal text is a draft. */
function Practices({ title, items, draft }: { title: string; items: string[]; draft: boolean }) {
    return (
        <section
            id="o-que-fazemos-na-pratica"
            aria-labelledby="o-que-fazemos-na-pratica-titulo"
            className="mb-16 scroll-mt-28"
        >
            <h2
                id="o-que-fazemos-na-pratica-titulo"
                className="font-display text-[clamp(1.3rem,1rem+1.2vw,1.8rem)] leading-tight font-bold tracking-[0.04em] uppercase"
            >
                {title}
            </h2>
            {draft && <p className="mt-2 font-script text-xl text-horizon">{copy.practicesNote}</p>}
            <ul className="mt-6 max-w-[38rem] divide-y divide-night/10 border-y border-night/10">
                {items.map((item) => (
                    <li key={item} className="flex gap-4 py-4 leading-relaxed text-night/85">
                        <BeamIcon size="1.25rem" className="mt-0.5 shrink-0 text-beam" />
                        <span>{item}</span>
                    </li>
                ))}
            </ul>
        </section>
    );
}

/** Long reading page with a fixed index on desktop. The draft notice stays until the text is final. */
export default function Legal({ kind, html, toc, updatedAt, draft, practices }: Props) {
    const page = copy[kind];

    return (
        <>
            <SeoHead />
            <PageCover eyebrow={page.eyebrow} title={page.title}>
                {updatedAt && <p className="mt-6 text-sm text-moonlight/70">{copy.updated(longDate(updatedAt))}</p>}
                <TranslationNote />
            </PageCover>

            <Section tone="light">
                {draft && (
                    <div
                        role="note"
                        className={`mb-14 flex max-w-[38rem] items-start gap-4 rounded-[22px] ${toc.length > 0 ? 'lg:ml-[20rem]' : ''} border-2 border-dashed border-car bg-car/15 p-5 sm:p-6`}
                    >
                        <StampIcon size="1.75rem" className="mt-0.5 text-night" />
                        <div>
                            <p className="font-display text-sm leading-snug font-bold tracking-[0.04em] uppercase">
                                {copy.draft}
                            </p>
                            <p className="mt-1.5 text-night/75">{copy.draftLead}</p>
                        </div>
                    </div>
                )}

                <div className="grid gap-12 lg:grid-cols-[15rem_minmax(0,1fr)] lg:gap-20">
                    {toc.length > 0 && (
                        <nav aria-label={copy.toc} className="self-start lg:sticky lg:top-28">
                            <p className="text-[0.7rem] font-semibold tracking-[0.12em] text-night/60 uppercase">
                                {copy.toc}
                            </p>
                            <ol className="mt-4 border-l-2 border-dashed border-night/15 sm:columns-2 sm:gap-8 lg:columns-1">
                                {toc.map((item) => (
                                    <li key={item.id}>
                                        <a
                                            href={`#${item.id}`}
                                            className="-ml-0.5 flex min-h-11 break-inside-avoid items-center border-l-2 border-transparent py-1 pl-4 text-[0.95rem] text-night/75 transition-colors duration-150 hover:border-horizon hover:text-night"
                                        >
                                            {item.title}
                                        </a>
                                    </li>
                                ))}
                            </ol>
                        </nav>
                    )}
                    <div>
                        {practices && <Practices title={practices.title} items={practices.items} draft={draft} />}
                        <Prose html={html} className="text-night/85 [&_h2]:text-night [&_h3]:text-night" />
                    </div>
                </div>
            </Section>
        </>
    );
}

/** Spanish and English versions are courtesy translations: the Portuguese text is the one that counts. */
function TranslationNote() {
    const { url } = usePage();
    if (activeLocale() === DEFAULT_LOCALE) return null;
    return (
        <p className="mt-4 max-w-[46ch] text-sm text-moonlight/75">
            {copy.translationNote}{' '}
            <a
                href={switchLocale(url, DEFAULT_LOCALE)}
                hrefLang="pt-BR"
                className="font-semibold underline underline-offset-4 hover:text-beam-glow"
            >
                {copy.translationLink}
            </a>
        </p>
    );
}

Legal.layout = (page: ReactNode) => <PublicLayout>{page}</PublicLayout>;
