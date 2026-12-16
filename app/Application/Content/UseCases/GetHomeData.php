<?php

namespace App\Application\Content\UseCases;

use App\Application\Content\Data\HomeData;
use App\Domain\Catalog\Contracts\ProductReadRepository;
use App\Domain\Localization\SiteLocale;
use App\Domain\Members\Contracts\MemberRepository;
use App\Domain\Place\Contracts\PlaceSpaceRepository;
use App\Domain\Region\Contracts\RegionPartnerRepository;
use App\Domain\Sightings\Contracts\SightingReadRepository;
use App\Infrastructure\Cache\FragmentCache;

final readonly class GetHomeData
{
    public const SIGHTINGS_ON_HOME = 4;

    public const PRODUCTS_ON_HOME = 3;

    public const PARTNERS_ON_HOME = 3;

    public function __construct(
        private GetHomeContent $content,
        private MemberRepository $members,
        private SightingReadRepository $sightings,
        private ProductReadRepository $products,
        private PlaceSpaceRepository $spaces,
        private RegionPartnerRepository $partners,
    ) {}

    public const FRAGMENT = 'home';

    /** Up to 10 minutes; any change to what the home shows bumps the fragment (HomeFragmentObserver). */
    public const TTL_SECONDS = 600;

    /**
     * The page props of the home. Cached as plain arrays: the cache refuses to unserialize
     * objects (config/cache.php, serializable_classes = false), so a cached HomeData would
     * come back broken from the database or Redis stores.
     *
     * @return array<string, mixed>
     */
    public function execute(): array
    {
        return FragmentCache::remember(self::FRAGMENT, 'data:'.SiteLocale::current()->value, self::TTL_SECONDS, fn () => $this->build()->toArray());
    }

    private function build(): HomeData
    {
        return new HomeData(
            membersCount: $this->members->countActive(),
            sightingsCount: $this->sightings->countApproved(),
            content: $this->content->execute(),
            sightings: $this->sightings->latestApproved(self::SIGHTINGS_ON_HOME),
            products: $this->products->featured(self::PRODUCTS_ON_HOME),
            spaces: $this->spaces->all(),
            partners: $this->partners->featuredPublished(self::PARTNERS_ON_HOME),
        );
    }
}
