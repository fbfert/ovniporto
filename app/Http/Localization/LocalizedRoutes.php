<?php

namespace App\Http\Localization;

use App\Domain\Localization\SiteLocale;
use Closure;
use Illuminate\Support\Facades\Route;

/**
 * Registers the public pages once per language. The closure receives a function that turns a
 * Portuguese path into the path of the language being registered; route names get the language
 * as a prefix ("es.origin"), Portuguese keeps the plain name ("origin").
 */
final class LocalizedRoutes
{
    /** @param Closure(Closure(string): string): void $routes */
    public static function group(Closure $routes): void
    {
        foreach (SiteLocale::cases() as $locale) {
            $path = fn (string $template): string => LocalizedPaths::template($template, $locale);
            $group = Route::middleware("locale:{$locale->value}");
            if ($locale->prefix() !== null) {
                $group = $group->prefix($locale->prefix())->name("{$locale->prefix()}.");
            }
            $group->group(fn () => $routes($path));
        }
    }

    /** "es.origin" → "origin". */
    public static function baseName(?string $name): ?string
    {
        if ($name === null) {
            return null;
        }
        foreach (SiteLocale::cases() as $locale) {
            $prefix = $locale->prefix();
            if ($prefix !== null && str_starts_with($name, "{$prefix}.")) {
                return substr($name, strlen($prefix) + 1);
            }
        }

        return $name;
    }

    /** The route name of a page in the current language: "origin" → "es.origin" on Spanish pages. */
    public static function name(string $name, ?SiteLocale $locale = null): string
    {
        $prefix = ($locale ?? SiteLocale::current())->prefix();

        return $prefix === null ? $name : "{$prefix}.{$name}";
    }
}
