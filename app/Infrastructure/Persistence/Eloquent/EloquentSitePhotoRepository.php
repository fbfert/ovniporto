<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Localization\TranslatableSubject;
use App\Domain\Place\Contracts\SitePhotoRepository;
use App\Infrastructure\Localization\TranslationOverlay;
use App\Models\SitePhoto;
use Illuminate\Support\Facades\Storage;

final class EloquentSitePhotoRepository implements SitePhotoRepository
{
    public function __construct(private readonly TranslationOverlay $overlay) {}

    public function all(): array
    {
        return SitePhoto::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->pipe(fn ($models) => $this->overlay->collection(TranslatableSubject::SitePhoto, $models))
            ->map(fn (SitePhoto $photo) => [
                'url' => Storage::disk('public')->url((string) $photo->path),
                'alt' => (string) $photo->alt,
                'caption' => $photo->caption,
                'takenAt' => $photo->taken_at?->toDateString(),
            ])
            ->values()
            ->all();
    }
}
