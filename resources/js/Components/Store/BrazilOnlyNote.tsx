import { activeLocale, t } from '@/i18n';
import { DEFAULT_LOCALE } from '@/i18n/locales';

/**
 * Spanish and English store pages only: the store ships within Brazil, and the cart and checkout
 * continue in Portuguese. Portuguese pages need no such note.
 */
export function BrazilOnlyNote({ tone = 'light', className = '' }: { tone?: 'light' | 'dark'; className?: string }) {
    if (activeLocale() === DEFAULT_LOCALE) return null;
    const colors = tone === 'dark' ? 'border-car/60 text-moonlight' : 'border-car bg-car/10 text-night';
    return (
        <p
            role="note"
            className={`rounded-[18px] border-2 border-dashed px-4 py-3 text-sm leading-relaxed ${colors} ${className}`}
        >
            <strong className="font-semibold">{t.store.brazilOnly}</strong> {t.store.brazilOnlyLead}
        </p>
    );
}
