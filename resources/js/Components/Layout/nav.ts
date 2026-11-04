import { t } from '@/i18n/pt-BR';

/** The OVNIPORTO game, a playable fiction hosted outside this site. */
export const GAME_URL = 'https://ovniporto.xiax.com.br/';

export interface NavItem {
    href: string;
    label: string;
    /** Opens outside the site, in a new tab. */
    external?: boolean;
}

export const primaryLinks: readonly NavItem[] = [
    { href: '/regiao', label: t.nav.region },
    { href: '/o-lugar', label: t.nav.place },
    { href: '/origem', label: t.nav.origin },
    { href: '/origem/atlas', label: t.nav.atlas },
    { href: '/mapa', label: t.nav.logbook },
    { href: '/loja', label: t.nav.store },
    { href: GAME_URL, label: t.nav.game, external: true },
];

export const allLinks: readonly NavItem[] = [
    ...primaryLinks,
    { href: '/relatar', label: t.nav.report },
    { href: '/apoie', label: t.nav.support },
    { href: '/obra', label: t.nav.diary },
    { href: '/comunidade', label: t.nav.community },
    { href: '/faq', label: t.nav.faq },
];

/** Full-page sign-in, for places where a modal would stack on another overlay (mobile menu). */
export const JOIN_HREF = '/entrar';
