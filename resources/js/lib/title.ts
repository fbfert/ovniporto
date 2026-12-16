import { t } from '@/i18n';

/** "<page> · OVNIPORTO Lages", or the site's own title on the home page. */
export const pageTitle = (title: string): string =>
    title ? `${title} · OVNIPORTO Lages` : `OVNIPORTO Lages · ${t.brand.tagline}`;
