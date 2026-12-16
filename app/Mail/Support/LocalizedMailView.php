<?php

namespace App\Mail\Support;

use App\Domain\Localization\SiteLocale;
use Illuminate\Support\Facades\View;

/**
 * E-mails to members and list subscribers go out in the language they read the site in: the
 * mailable is sent with ->locale(...), and its view comes from mail/es or mail/en when that
 * translation exists ("mail.sighting-approved" → "mail.es.sighting-approved").
 */
final class LocalizedMailView
{
    public static function for(string $view): string
    {
        $locale = SiteLocale::current();
        if ($locale->isDefault()) {
            return $view;
        }
        $translated = preg_replace('/^mail\./', "mail.{$locale->value}.", $view);

        return is_string($translated) && View::exists($translated) ? $translated : $view;
    }
}
