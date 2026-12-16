<?php

namespace App\Infrastructure\Localization;

use App\Domain\Localization\Contracts\TranslationRepository;
use App\Domain\Localization\SiteLocale;
use App\Domain\Localization\TranslatableSubject;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Public read paths put the page's language over the Portuguese fields of the models they read,
 * in memory only (one query per kind of content). A field without translation keeps Portuguese.
 * Write paths never call it, and the panel always works in Portuguese.
 */
final readonly class TranslationOverlay
{
    public function __construct(private TranslationRepository $translations) {}

    /**
     * @template T of Model
     *
     * @param  iterable<T>  $models
     * @return iterable<T>
     */
    public function apply(TranslatableSubject $subject, iterable $models): iterable
    {
        $locale = SiteLocale::current();
        if ($locale->isDefault()) {
            return $models;
        }

        $list = is_array($models) ? $models : iterator_to_array($models, false);
        $ids = array_values(array_map(fn (Model $model) => (int) $model->getKey(), $list));
        $texts = $this->translations->texts($subject, $ids, $locale);
        foreach ($list as $model) {
            foreach ($texts[(int) $model->getKey()] ?? [] as $field => $text) {
                $model->setAttribute($field, $text);
            }
            // Nothing written in memory must ever reach the database.
            $model->syncOriginal();
        }

        return $models;
    }

    /**
     * @template T of Model
     *
     * @param  Collection<int, T>  $models
     * @return Collection<int, T>
     */
    public function collection(TranslatableSubject $subject, Collection $models): Collection
    {
        $this->apply($subject, $models->all());

        return $models;
    }

    /**
     * @template T of Model
     *
     * @param  T|null  $model
     * @return T|null
     */
    public function one(TranslatableSubject $subject, ?Model $model): ?Model
    {
        if ($model !== null) {
            $this->apply($subject, [$model]);
        }

        return $model;
    }
}
