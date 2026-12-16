import type { CSSProperties } from 'react';
import { Button } from '@/Components/Ui/Button';
import { Reveal } from '@/Components/Ui/Reveal';
import { Section } from '@/Components/Ui/Section';
import { Display, Eyebrow } from '@/Components/Ui/Typography';
import { GAME_URL } from '@/Components/Layout/nav';
import { lazySection, t } from '@/i18n';

const copy = lazySection(() => t.gameSection);
const BEACON_COUNT = 16;

/** The sixteen runway beacons Bento lights in the game's story, switching on one after another. */
function BeaconRow() {
    return (
        <div role="img" aria-label={copy.ticket.beacons} className="grid grid-cols-8 gap-x-3 gap-y-3 sm:gap-x-4">
            {Array.from({ length: BEACON_COUNT }, (_, index) => (
                <span
                    key={index}
                    className="game-beacon mx-auto"
                    style={{ '--beacon-delay': `${index * 120}ms` } as CSSProperties}
                />
            ))}
        </div>
    );
}

/** Admission ticket to one match: stub with the venue and time, a tear line, then the beacons and the numbers. */
function GameTicket() {
    return (
        <article className="relative rotate-[-1.5deg] rounded-[22px] bg-night-blue text-moonlight shadow-[0_24px_60px_-28px_rgb(6_17_33/0.55)] transition-transform duration-500 ease-snap ticket-punch [--punch-y:38%] [@media(hover:hover)]:hover:rotate-0">
            <div className="flex items-start justify-between gap-4 px-6 pt-6 pb-5 sm:px-8">
                <div>
                    <p className="font-display text-[0.65rem] font-bold tracking-[0.18em] text-beam-glow uppercase">
                        {copy.ticket.label}
                    </p>
                    <p className="mt-2 font-display text-2xl font-extrabold tracking-[0.04em] uppercase sm:text-3xl">
                        {copy.ticket.admits}
                    </p>
                </div>
                <span className="mt-1 shrink-0 rotate-6 rounded-md border-2 border-car px-2 py-1 font-display text-[0.6rem] font-bold tracking-[0.14em] text-car uppercase">
                    {copy.fiction}
                </span>
            </div>
            <div className="px-6 pb-6 text-sm text-moonlight/70 sm:px-8">
                <p>{copy.ticket.venue}</p>
                <p>{copy.ticket.time}</p>
            </div>
            <div aria-hidden className="mx-6 border-t-2 border-dashed border-moonlight/25" />
            <div className="px-6 pt-6 pb-7 sm:px-8">
                <BeaconRow />
                <dl className="mt-7 grid grid-cols-3 gap-3 text-center">
                    {copy.ticket.stats.map((stat) => (
                        <div key={stat.label}>
                            <dt className="sr-only">{stat.label}</dt>
                            <dd>
                                <span className="block font-display text-3xl font-extrabold text-car">
                                    {stat.value}
                                </span>
                                <span className="text-sm text-moonlight/70">{stat.label}</span>
                            </dd>
                        </div>
                    ))}
                </dl>
            </div>
        </article>
    );
}

/**
 * Section 09. The OVNIPORTO game, a playable fiction hosted elsewhere: the premise, an admission
 * ticket for one match, and a way out to play. Says plainly that the real runway is still to be built.
 */
export function GameSection() {
    return (
        <Section tone="light" wave labelledBy="jogo">
            <div className="grid items-center gap-14 md:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)] lg:gap-24">
                <Reveal>
                    <Eyebrow>{copy.eyebrow}</Eyebrow>
                    <Display as="h2" id="jogo" className="mt-3 max-w-[13ch]">
                        {copy.title}
                    </Display>
                    <p className="mt-8 max-w-[48ch] text-lg leading-relaxed text-night/85">{copy.lead}</p>
                    <p className="mt-5 max-w-[48ch] leading-relaxed text-night/70">{copy.story}</p>
                    <p className="mt-6 max-w-[30ch] font-script text-[clamp(1.5rem,1.2rem+1.1vw,2.1rem)] leading-tight text-horizon">
                        {copy.real}
                    </p>
                    <div className="mt-10 flex">
                        <Button href={GAME_URL} external size="lg" iconRight={<span aria-hidden>↗</span>}>
                            {copy.cta}
                            <span className="sr-only"> {t.nav.newTab}</span>
                        </Button>
                    </div>
                </Reveal>
                <Reveal className="mx-auto w-full max-w-md md:mx-0 md:justify-self-end">
                    <GameTicket />
                </Reveal>
            </div>
        </Section>
    );
}
