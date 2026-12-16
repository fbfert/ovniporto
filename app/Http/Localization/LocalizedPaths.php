<?php

namespace App\Http\Localization;

use App\Domain\Localization\SiteLocale;

/**
 * The public pages in every language, read from resources/js/i18n/paths.json (the same table the
 * browser uses): "/origem/atlas/{slug}" is "/es/origen/atlas/{slug}" and "/en/origin/atlas/{slug}".
 * Paths outside the table exist only in Portuguese.
 */
final class LocalizedPaths
{
    /** @var array<string, array<string, string>>|null */
    private static ?array $table = null;

    /** @return array<string, array<string, string>> */
    public static function table(): array
    {
        if (self::$table === null) {
            /** @var array<string, array<string, string>> $decoded */
            $decoded = json_decode((string) file_get_contents(resource_path('js/i18n/paths.json')), true, flags: JSON_THROW_ON_ERROR);
            self::$table = $decoded;
        }

        return self::$table;
    }

    /** A Portuguese route template in a language, without the language prefix: "/origem" → "/origen". */
    public static function template(string $template, SiteLocale $locale): string
    {
        if ($locale->isDefault()) {
            return $template;
        }

        return self::table()[$template][$locale->value] ?? $template;
    }

    /** A Portuguese path ("/origem/atlas/cachi?x=1") in a language, prefix included; unknown paths come back unchanged. */
    public static function localize(string $url, SiteLocale $locale): string
    {
        [$path, $rest] = self::split($url);
        $source = self::sourceOf($path, SiteLocale::default());
        if ($source === null) {
            return $url;
        }

        return self::prefixed(self::fill(self::template($source[0], $locale), $source[1]), $locale).$rest;
    }

    /**
     * A Portuguese path in every language, Portuguese first; only Portuguese when the page has no
     * translated versions.
     *
     * @return array<string, string> locale => path
     */
    public static function versions(string $path): array
    {
        $versions = [SiteLocale::default()->value => $path];
        foreach (SiteLocale::cases() as $locale) {
            if (! $locale->isDefault() && ($localized = self::localize($path, $locale)) !== $path) {
                $versions[$locale->value] = $localized;
            }
        }

        return $versions;
    }

    /** The same page in another language, from a path that may already carry a language prefix. */
    public static function switch(string $url, SiteLocale $to): ?string
    {
        [$path, $rest] = self::split($url);
        [$from, $bare] = self::detach($path);
        $source = self::sourceOf($bare, $from);

        return $source === null ? null : self::prefixed(self::fill(self::template($source[0], $to), $source[1]), $to).$rest;
    }

    /** @return array{0: SiteLocale, 1: string} the language of a path and the path without its prefix */
    public static function detach(string $path): array
    {
        $first = explode('/', trim($path, '/'))[0];
        foreach (SiteLocale::cases() as $locale) {
            if ($locale->prefix() !== null && $locale->prefix() === $first) {
                $bare = substr(trim($path, '/'), strlen($first));

                return [$locale, $bare === '' ? '/' : $bare];
            }
        }

        return [SiteLocale::default(), $path === '' ? '/' : $path];
    }

    /** @return array{0: string, 1: array<string, string>}|null the Portuguese template and its parameters */
    private static function sourceOf(string $path, SiteLocale $locale): ?array
    {
        $have = self::segments($path);
        foreach (array_keys(self::table()) as $template) {
            $want = self::segments(self::template($template, $locale));
            if (count($want) !== count($have)) {
                continue;
            }
            $params = [];
            foreach ($want as $i => $part) {
                if (str_starts_with($part, '{')) {
                    $params[$part] = $have[$i];
                } elseif ($part !== $have[$i]) {
                    continue 2;
                }
            }

            return [$template, $params];
        }

        return null;
    }

    /** @param array<string, string> $params */
    private static function fill(string $template, array $params): string
    {
        return strtr($template, $params);
    }

    private static function prefixed(string $path, SiteLocale $locale): string
    {
        $prefix = $locale->prefix();
        if ($prefix === null) {
            return $path;
        }

        return $path === '/' ? "/{$prefix}" : "/{$prefix}{$path}";
    }

    /** @return list<string> */
    private static function segments(string $path): array
    {
        return array_values(array_filter(explode('/', $path), fn (string $part) => $part !== ''));
    }

    /** @return array{0: string, 1: string} */
    private static function split(string $url): array
    {
        $cut = strcspn($url, '?#');

        return [substr($url, 0, $cut) ?: '/', substr($url, $cut)];
    }
}
