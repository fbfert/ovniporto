<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Campaign\Contracts\WaitlistRepository;
use App\Domain\Localization\SiteLocale;
use App\Models\NewsletterSubscriber;

final class EloquentWaitlistRepository implements WaitlistRepository
{
    public function addIfAbsent(string $email, string $source, string $consentText): ?int
    {
        $subscriber = NewsletterSubscriber::query()->firstOrCreate(
            ['email' => $email],
            ['source' => $source, 'consent_text' => $consentText, 'consented_at' => now(), 'locale' => SiteLocale::current()->value],
        );

        return $subscriber->wasRecentlyCreated ? $subscriber->id : null;
    }

    public function confirm(int $id): bool
    {
        $subscriber = NewsletterSubscriber::query()->find($id);
        if ($subscriber === null) {
            return false;
        }

        $subscriber->confirmed_at ??= now();
        $subscriber->save();

        return true;
    }

    public function subscribers(): array
    {
        return NewsletterSubscriber::query()
            ->latest('id')
            ->get()
            ->map(fn (NewsletterSubscriber $s) => [
                'id' => $s->id,
                'email' => $s->email,
                'source' => $s->source,
                'consentedAt' => $s->consented_at->toIso8601String(),
                'confirmedAt' => $s->confirmed_at?->toIso8601String(),
            ])
            ->values()
            ->all();
    }

    public function emailOf(int $id): ?string
    {
        return NewsletterSubscriber::query()->whereKey($id)->value('email');
    }

    public function remove(int $id): ?string
    {
        $subscriber = NewsletterSubscriber::query()->find($id);
        $subscriber?->delete();

        return $subscriber?->email;
    }
}
