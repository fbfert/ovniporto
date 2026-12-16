<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Content\Contracts\ContentBlockRepository;
use App\Domain\Localization\TranslatableSubject;
use App\Infrastructure\Localization\TranslationOverlay;
use App\Models\ContentBlock;

final class EloquentContentBlockRepository implements ContentBlockRepository
{
    public function __construct(private readonly TranslationOverlay $overlay) {}

    public function values(array $keys): array
    {
        $blocks = ContentBlock::query()->whereIn('key', $keys)->get();
        $this->overlay->collection(TranslatableSubject::ContentBlock, $blocks->filter(fn (ContentBlock $block) => in_array($block->key, TranslatableSubject::BLOCK_KEYS, true)));
        /** @var array<string, string|null> $found */
        $found = $blocks->pluck('value', 'key')->all();

        $values = [];
        foreach ($keys as $key) {
            $values[$key] = $found[$key] ?? null;
        }

        return $values;
    }
}
