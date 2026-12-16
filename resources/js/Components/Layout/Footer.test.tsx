import { cleanup, render, screen } from '@testing-library/react';
import type { ReactNode } from 'react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { t } from '@/i18n';
import { Footer } from './Footer';

vi.mock('@inertiajs/react', () => ({
    Link: ({ href, children, ...rest }: { href: string; children: ReactNode }) => (
        <a href={href} {...rest}>
            {children}
        </a>
    ),
    usePage: () => ({
        url: '/origem',
        props: {
            locale: 'pt-BR',
            community: { whatsapp: null, instagram: null, email: 'contato@ovniporto.tars.art.br' },
        },
    }),
}));

afterEach(cleanup);

describe('Footer', () => {
    it('places the future runway in the Pedras Brancas locality', () => {
        render(<Footer />);

        expect(screen.getByText(/Localidade Pedras Brancas · Lages, SC/)).toBeTruthy();
        expect(document.body.textContent).not.toMatch(/Vila das Pedras/);
    });

    it('uses the same locality on the cover of /o-lugar', () => {
        expect(t.placePage.eyebrow).toBe('Na Localidade Pedras Brancas');
        expect(JSON.stringify(t)).not.toMatch(/Vila das Pedras/);
    });
});

describe('Footer game link', () => {
    it('opens the game outside the site, in a new tab', () => {
        render(<Footer />);

        const link = screen.getByRole('link', { name: new RegExp(`^${t.nav.game}`) });
        expect(link.getAttribute('href')).toBe('https://ovniporto.xiax.com.br/');
        expect(link.getAttribute('target')).toBe('_blank');
        expect(link.getAttribute('rel')).toBe('noopener noreferrer');
    });
});
