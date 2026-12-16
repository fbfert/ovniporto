<?php

namespace App\Infrastructure\Origin;

use App\Domain\Localization\SiteLocale;
use App\Domain\Origin\ConfidenceGrade;
use App\Domain\Origin\Contracts\OriginLibrary;
use App\Domain\Origin\InvalidOriginData;
use App\Infrastructure\Cache\FragmentCache;
use JsonException;

/**
 * Reads resources/content/origin/{cachi,atlas,images}.json, or their translation
 * ({name}.es.json, {name}.en.json) when the page is in Spanish or English. Each file is checked once for the shape
 * the pages rely on and cached under its modification time, so an edited file is picked up at once
 * (arrays only: the cache store never unserializes objects).
 */
final class JsonOriginLibrary implements OriginLibrary
{
    private const TTL = 86400;

    /** Why a candidate is still outside the Atlas: never built, needs an on-site check, or existence unverified. */
    private const CANDIDATE_STATUSES = ['unbuilt', 'inspection', 'verification'];

    /** @var array<string, array<mixed>> */
    private array $loaded = [];

    public function __construct(private readonly string $directory) {}

    public function cachi(): array
    {
        return $this->load('cachi', function (array $data): void {
            $this->requireKeys($data, ['title', 'chapters', 'reference', 'summary'], 'cachi');
            $this->requireKeys($data['reference'], ['name', 'headline', 'publishedAt', 'updatedAt', 'keywords', 'place', 'person'], 'cachi.reference');
            foreach ($data['summary']['items'] ?? [] as $i => $item) {
                $this->requireKeys($item, ['question', 'answer'], "cachi.summary.items[{$i}]");
            }
            foreach ($data['chapters'] as $i => $chapter) {
                $this->requireKeys($chapter, ['id', 'eyebrow', 'title', 'body'], "cachi.chapters[{$i}]");
            }
        });
    }

    public function atlas(): array
    {
        return $this->withFactKeys($this->load('atlas', $this->validateAtlas(...)), $this->load('atlas', $this->validateAtlas(...), SiteLocale::default()));
    }

    /**
     * Each fact gets the Portuguese label as its key ("Categoria provisória"), so code can find a
     * fact whatever the language of its label.
     *
     * @param  array<mixed>  $atlas
     * @param  array<mixed>  $source
     * @return array<mixed>
     */
    private function withFactKeys(array $atlas, array $source): array
    {
        foreach ($atlas['cases'] as $i => $case) {
            foreach ($case['facts'] as $j => $fact) {
                $atlas['cases'][$i]['facts'][$j]['key'] = $source['cases'][$i]['facts'][$j]['label'] ?? $fact['label'];
            }
        }

        return $atlas;
    }

    /** @param array<mixed> $data */
    private function validateAtlas(array $data): void
    {
        (function (array $data): void {
            $this->requireKeys($data, ['title', 'grades', 'cases', 'sources', 'comparativeTimeline', 'candidates'], 'atlas');
            foreach ($data['cases'] as $i => $case) {
                $this->requireKeys($case, ['slug', 'number', 'name', 'country', 'seal', 'facts', 'sources', 'openQuestions'], "atlas.cases[{$i}]");
                ConfidenceGrade::parseSeal((string) $case['seal']);
            }
            foreach ($data['candidates'] as $i => $candidate) {
                $this->requireKeys($candidate, ['name', 'status', 'pending'], "atlas.candidates[{$i}]");
                if (! in_array($candidate['status'], self::CANDIDATE_STATUSES, true)) {
                    throw new InvalidOriginData("atlas.candidates[{$i}].status inválido: {$candidate['status']}");
                }
            }
        })($data);
    }

    public function credits(): array
    {
        $credits = $this->load('images', function (array $data): void {
            foreach ($data as $i => $image) {
                $this->requireKeys($image, ['slug', 'alt', 'author', 'license', 'sourceUrl', 'kind'], "images[{$i}]");
            }
        });

        return array_column($credits, null, 'slug');
    }

    public function caseSlugs(): array
    {
        return array_column($this->atlas()['cases'], 'slug');
    }

    /**
     * @param  callable(array<mixed>): void  $validate
     * @return array<mixed>
     */
    private function load(string $name, callable $validate, ?SiteLocale $locale = null): array
    {
        $locale ??= SiteLocale::current();
        $file = $this->fileFor($name, $locale);
        if (isset($this->loaded[$file])) {
            return $this->loaded[$file];
        }
        $path = "{$this->directory}/{$file}";
        if (! is_file($path)) {
            throw new InvalidOriginData("Arquivo de origem ausente: {$file}");
        }

        return $this->loaded[$file] = FragmentCache::remember(
            'origin',
            $file.':'.filemtime($path),
            self::TTL,
            function () use ($path, $name, $validate): array {
                try {
                    $data = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
                } catch (JsonException $e) {
                    throw new InvalidOriginData("{$name}.json não é um JSON válido: {$e->getMessage()}", previous: $e);
                }
                if (! is_array($data)) {
                    throw new InvalidOriginData("{$name}.json deve conter um objeto ou uma lista");
                }
                $validate($data);

                return $data;
            },
        );
    }

    /** "atlas.es.json" when it exists, else the Portuguese "atlas.json". */
    private function fileFor(string $name, SiteLocale $locale): string
    {
        if (! $locale->isDefault() && is_file("{$this->directory}/{$name}.{$locale->value}.json")) {
            return "{$name}.{$locale->value}.json";
        }

        return "{$name}.json";
    }

    /**
     * @param  mixed  $data  any decoded JSON value; only an object with every key passes
     * @param  list<string>  $keys
     */
    private function requireKeys(mixed $data, array $keys, string $where): void
    {
        if (! is_array($data)) {
            throw new InvalidOriginData("{$where} deve ser um objeto");
        }
        $missing = array_values(array_diff($keys, array_keys($data)));
        if ($missing !== []) {
            throw new InvalidOriginData("{$where} sem o campo: ".implode(', ', $missing));
        }
    }
}
