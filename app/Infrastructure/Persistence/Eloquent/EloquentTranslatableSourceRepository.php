<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Localization\Contracts\TranslatableSourceRepository;
use App\Domain\Localization\TranslatableSubject;
use Illuminate\Support\Facades\DB;

final class EloquentTranslatableSourceRepository implements TranslatableSourceRepository
{
    /** Table, the column that names a record in the panel, and the order of each kind of content. */
    private const TABLES = [
        'content_block' => ['content_blocks', 'key', 'id'],
        'faq' => ['faqs', 'question', 'sort_order'],
        'community_rule' => ['community_rules', 'title', 'sort_order'],
        'place_space' => ['place_spaces', 'name', 'sort_order'],
        'site_photo' => ['site_photos', 'alt', 'sort_order'],
        'construction_post' => ['construction_posts', 'title', 'id'],
        'region_partner' => ['region_partners', 'name', 'sort_order'],
        'product' => ['products', 'name', 'sort_order'],
        'product_variant' => ['product_variants', 'sku', 'id'],
        'product_image' => ['product_images', 'path', 'id'],
    ];

    public function records(): array
    {
        $records = [];
        foreach (TranslatableSubject::cases() as $subject) {
            [$table, $labelColumn, $order] = self::TABLES[$subject->value];
            $query = DB::table($table)->orderBy($order)->orderBy('id');
            if ($subject === TranslatableSubject::ContentBlock) {
                $query->whereIn('key', TranslatableSubject::BLOCK_KEYS);
            }
            foreach ($query->get(array_values(array_unique(['id', $labelColumn, ...$subject->fields()]))) as $row) {
                $fields = [];
                foreach ($subject->fields() as $field) {
                    $value = $row->{$field} ?? null;
                    if (is_string($value) && trim($value) !== '') {
                        $fields[$field] = $value;
                    }
                }
                if ($fields !== []) {
                    $records[] = ['subject' => $subject, 'id' => (int) $row->id, 'label' => (string) $row->{$labelColumn}, 'fields' => $fields];
                }
            }
        }

        return $records;
    }

    public function source(TranslatableSubject $subject, int $id, string $field): ?string
    {
        if (! in_array($field, $subject->fields(), true)) {
            return null;
        }
        [$table] = self::TABLES[$subject->value];
        $query = DB::table($table)->where('id', $id);
        if ($subject === TranslatableSubject::ContentBlock) {
            $query->whereIn('key', TranslatableSubject::BLOCK_KEYS);
        }
        $value = $query->value($field);

        return is_string($value) ? $value : null;
    }
}
