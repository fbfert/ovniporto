<?php

namespace App\Infrastructure\Mail;

use App\Domain\Campaign\Contracts\WaitlistNotifier;
use App\Domain\Localization\SiteLocale;
use App\Domain\Privacy\MailingList;
use App\Http\Localization\LocalizedRoutes;
use App\Mail\ConfirmWaitlistMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

final class MailWaitlistNotifier implements WaitlistNotifier
{
    public function sendConfirmation(int $subscriptionId, string $email): void
    {
        $locale = SiteLocale::current();
        $url = URL::temporarySignedRoute(
            LocalizedRoutes::name('waitlist.confirm', $locale),
            now()->addDays(7),
            ['subscriber' => $subscriptionId],
        );

        Mail::to($email)->locale($locale->laravel())->queue(new ConfirmWaitlistMail($url, UnsubscribeLinks::to(MailingList::Waitlist, $subscriptionId, $locale)));
    }
}
