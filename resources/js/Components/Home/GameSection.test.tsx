import { cleanup, render, screen } from '@testing-library/react';
import type { ReactNode } from 'react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { t } from '@/i18n/pt-BR';
import { GAME_URL } from '@/Components/Layout/nav';
import { GameSection } from './GameSection';

vi.mock('@inertiajs/react', () => ({
    Link: ({ href, children }: { href: string; children: ReactNode }) => <a href={href}>{children}</a>,
}));

// jsdom has no IntersectionObserver, which the scroll reveal needs; render the content as-is.
vi.mock('@/Components/Ui/Reveal', () => ({
    Reveal: ({ children }: { children: ReactNode }) => <div>{children}</div>,
}));

afterEach(cleanup);

describe('GameSection', () => {
    it('links to the game in a new tab', () => {
        render(<GameSection />);

        const link = screen.getByRole('link', { name: new RegExp(t.gameSection.cta) });
        expect(link.getAttribute('href')).toBe(GAME_URL);
        expect(link.getAttribute('target')).toBe('_blank');
        expect(link.getAttribute('rel')).toBe('noopener noreferrer');
    });

    it('marks the game as fiction and the real runway as still to be built', () => {
        render(<GameSection />);

        expect(screen.getByText(t.gameSection.fiction)).toBeTruthy();
        expect(screen.getByText(t.gameSection.real)).toBeTruthy();
        expect(screen.getByRole('heading', { name: t.gameSection.title })).toBeTruthy();
    });
});
