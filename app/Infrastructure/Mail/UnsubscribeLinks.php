<?php

namespace App\Infrastructure\Mail;

use App\Domain\Localization\SiteLocale;
use App\Domain\Privacy\Contracts\UnsubscribeLinkGenerator;
use App\Domain\Privacy\MailingList;
use App\Http\Localization\LocalizedRoutes;
use Illuminate\Support\Facades\URL;

/** The link at the bottom of every list e-mail: signed with the app key, never expires, no sign-in. */
final class UnsubscribeLinks implements UnsubscribeLinkGenerator
{
    public static function to(MailingList $list, int $id, ?SiteLocale $locale = null): string
    {
        return URL::signedRoute(LocalizedRoutes::name('unsubscribe.show', $locale), ['list' => $list->value, 'id' => $id]);
    }

    public function for(MailingList $list, int $id): string
    {
        return self::to($list, $id);
    }
}
