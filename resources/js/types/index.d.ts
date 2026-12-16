import type { Locale } from '@/i18n/locales';
import type { PhotoSources } from '@/Components/Ui/Picture';
import type { ImageCredit } from '@/types/origin';

export type SightingTypeValue = 'light' | 'object' | 'trail' | 'other';

export interface SightingCard {
    id: number;
    type: SightingTypeValue;
    place: string | null;
    date: string;
    nickname: string;
    photo: string | null;
    photoSources: PhotoSources | null;
}

export interface ProductCard {
    id: number;
    name: string;
    slug: string;
    priceCents: number;
    comparePriceCents: number | null;
    label: string | null;
    madeToOrder: boolean;
    productionDays: number;
    shippingIncluded: boolean;
    image: string | null;
    imageAlt: string | null;
}

export interface PlaceSpace {
    slug: string;
    name: string;
    role: string;
    phase: number;
    status: 'planning' | 'building' | 'open';
    concept: string | null;
    description: string | null;
    /** Concept art uploaded in the panel (not a bundled illustration). */
    conceptUrl: string | null;
}

export interface PartnerCard {
    name: string;
    slug: string;
    type: string;
    city: string;
    cover: string | null;
    isExample: boolean;
}

export interface HomeContent {
    home_intro: string;
    home_place: string;
    home_store: string;
    home_legend: string;
    legend_body: string | null;
}

export interface HomeProps {
    counters: { members: number; sightings: number };
    content: HomeContent;
    sightings: SightingCard[];
    products: ProductCard[];
    spaces: PlaceSpace[];
    partners: PartnerCard[];
    /** First paragraphs of the yellow car relato; null while it is not written. */
    relatoOpening: string[] | null;
    cachiCover: ImageCredit | null;
}

export interface CommunityLinks {
    whatsapp: string | null;
    instagram: string | null;
    email: string;
}

/** Sharing metadata built by the server (AppHttpSeoSeo); app.blade.php prints the tags. */
export interface PageSeo {
    title: string | null;
    fullTitle: string;
    description: string;
    canonical: string;
    image: string;
    type: string;
    robots: string;
    jsonLd: Record<string, unknown>[];
    /** The same page in each language (hreflang); empty on pages that exist only in Portuguese. */
    alternates: { locale: Locale; href: string }[];
}

export interface SharedProps {
    appUrl: string;
    /** The page's language; Portuguese on pages that exist only in Portuguese (checkout, panel). */
    locale: Locale;
    seo: PageSeo;
    community: CommunityLinks;
    currentUrl: string;
    flash: { toast: string | null; cartOpen?: boolean };
    /** Panel areas the signed-in role may open; only on /painel pages. */
    panelAreas: string[] | null;
    /** "Como funciona" on panel screens: the manual section about this page. */
    manualLink?: string | null;
    cart: Cart;
    errors: Record<string, string>;
    [key: string]: unknown;
}

export interface CartItem {
    variantId: number;
    productName: string;
    productSlug: string;
    variantName: string;
    unitPriceCents: number;
    lineCents: number;
    quantity: number;
    max: number;
    madeToOrder: boolean;
    productionDays: number;
    image: string | null;
    imageAlt: string | null;
}

/** Priced by the server on every visit (shared prop). */
export interface Cart {
    items: CartItem[];
    count: number;
    subtotalCents: number;
    weightGrams: number;
}
