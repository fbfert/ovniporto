import { Link } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { t } from '@/i18n/pt-BR';
import type { NavItem } from './nav';

/** A menu entry: an Inertia link inside the site, a new tab (with a spoken hint) for sites outside it. */
export function NavLink({
    link,
    className,
    onClick,
    prefetch = false,
    children,
}: {
    link: NavItem;
    className: string;
    onClick?: () => void;
    prefetch?: boolean;
    children?: ReactNode;
}) {
    if (link.external) {
        return (
            <a href={link.href} target="_blank" rel="noopener noreferrer" className={className} onClick={onClick}>
                {link.label}
                <span aria-hidden className="ml-1 text-[0.8em]">
                    ↗
                </span>
                <span className="sr-only"> {t.nav.newTab}</span>
                {children}
            </a>
        );
    }
    return (
        <Link href={link.href} prefetch={prefetch} className={className} onClick={onClick}>
            {link.label}
            {children}
        </Link>
    );
}
