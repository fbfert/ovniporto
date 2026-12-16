<?php

namespace App\Application\Localization;

/**
 * A Portuguese sentence shown to visitors, in the page's language (lang/es.json, lang/en.json).
 * Outside a running application (plain unit tests) it stays in Portuguese.
 */
final class UserText
{
    public static function of(string $portuguese): string
    {
        if (! function_exists('app') || ! app()->bound('translator')) {
            return $portuguese;
        }
        $translated = __($portuguese);

        return is_string($translated) ? $translated : $portuguese;
    }
}
