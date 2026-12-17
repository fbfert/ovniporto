<?php

namespace App\Domain\Localization;

/**
 * Editable content that has Spanish and English versions, and the fields translated in each.
 * The Portuguese text stays in the content's own table; translations live in `translations`.
 */
enum TranslatableSubject: string
{
    case ContentBlock = 'content_block';
    case Faq = 'faq';
    case CommunityRule = 'community_rule';
    case PlaceSpace = 'place_space';
    case SitePhoto = 'site_photo';
    case ConstructionPost = 'construction_post';
    case RegionPartner = 'region_partner';
    case Product = 'product';
    case ProductVariant = 'product_variant';
    case ProductImage = 'product_image';

    /** @return list<string> */
    public function fields(): array
    {
        return match ($this) {
            self::ContentBlock => ['value'],
            self::Faq => ['question', 'answer'],
            self::CommunityRule => ['title', 'body'],
            self::PlaceSpace => ['name', 'role', 'description'],
            self::SitePhoto => ['alt', 'caption'],
            self::ConstructionPost => ['title', 'excerpt', 'body', 'cover_alt'],
            self::RegionPartner => ['short_description'],
            self::Product => ['name', 'short_description', 'description', 'label'],
            self::ProductVariant => ['name'],
            self::ProductImage => ['alt'],
        };
    }

    /** Content blocks that are prose; links, goals and dates are the same in every language. */
    public const BLOCK_KEYS = ['home_intro', 'home_place', 'home_store', 'home_legend', 'legend_body', 'privacy_body', 'terms_body'];
}
