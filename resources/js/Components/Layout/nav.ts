import { t } from '@/i18n';
import { localizePath } from '@/i18n/paths';

/** The OVNIPORTO game, a playable fiction hosted outside this site. */
export const GAME_URL = 'https://ovniporto.xiax.com.br/';

export interface NavItem {
    href: string;
    label: string;
    /** Opens outside the site, in a new tab. */
    external?: boolean;
}

export const primaryLinks: readonly NavItem[] = [
    {
        get href() {
            return localizePath('/regiao');
        },
        get label() {
            return t.nav.region;
        },
    },
    {
        get href() {
            return localizePath('/o-lugar');
        },
        get label() {
            return t.nav.place;
        },
    },
    {
        get href() {
            return localizePath('/origem');
        },
        get label() {
            return t.nav.origin;
        },
    },
    {
        get href() {
            return localizePath('/origem/atlas');
        },
        get label() {
            return t.nav.atlas;
        },
    },
    {
        get href() {
            return localizePath('/mapa');
        },
        get label() {
            return t.nav.logbook;
        },
    },
    {
        get href() {
            return localizePath('/loja');
        },
        get label() {
            return t.nav.store;
        },
    },
    {
        href: GAME_URL,
        get label() {
            return t.nav.game;
        },
        external: true,
    },
];

export const allLinks: readonly NavItem[] = [
    ...primaryLinks,
    {
        get href() {
            return localizePath('/relatar');
        },
        get label() {
            return t.nav.report;
        },
    },
    {
        get href() {
            return localizePath('/apoie');
        },
        get label() {
            return t.nav.support;
        },
    },
    {
        get href() {
            return localizePath('/obra');
        },
        get label() {
            return t.nav.diary;
        },
    },
    {
        get href() {
            return localizePath('/comunidade');
        },
        get label() {
            return t.nav.community;
        },
    },
    {
        get href() {
            return localizePath('/faq');
        },
        get label() {
            return t.nav.faq;
        },
    },
];

/** Full-page sign-in, for places where a modal would stack on another overlay (mobile menu). */
export const JOIN_HREF = '/entrar';
