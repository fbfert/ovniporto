<?php

namespace App\Domain\Localization;

/**
 * The languages of the public site. Portuguese is the source and lives at the root of every path;
 * Spanish and English live under /es and /en. The panel and the purchase flow stay in Portuguese.
 */
enum SiteLocale: string
{
    case PtBr = 'pt-BR';
    case Es = 'es';
    case En = 'en';

    public static function default(): self
    {
        return self::PtBr;
    }

    /** The locale Laravel's translator and lang/ folder use. */
    public function laravel(): string
    {
        return match ($this) {
            self::PtBr => 'pt_BR',
            self::Es => 'es',
            self::En => 'en',
        };
    }

    public static function fromLaravel(string $locale): self
    {
        foreach (self::cases() as $case) {
            if ($case->laravel() === $locale) {
                return $case;
            }
        }

        return self::default();
    }

    /** First path segment of the language, or null for Portuguese at the root. */
    public function prefix(): ?string
    {
        return $this === self::PtBr ? null : $this->value;
    }

    /** og:locale value. */
    public function openGraph(): string
    {
        return match ($this) {
            self::PtBr => 'pt_BR',
            self::Es => 'es_LA',
            self::En => 'en_US',
        };
    }

    public function isDefault(): bool
    {
        return $this === self::PtBr;
    }

    public static function current(): self
    {
        return self::fromLaravel(app()->getLocale());
    }
}
