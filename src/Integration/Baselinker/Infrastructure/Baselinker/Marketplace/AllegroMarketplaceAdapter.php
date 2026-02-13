<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Infrastructure\Baselinker\Marketplace;

use App\Integration\Baselinker\Domain\Enum\MarketplaceType;
use App\Integration\Baselinker\Domain\Port\MarketplaceAdapterInterface;
use App\Integration\Baselinker\Infrastructure\Baselinker\Client\BaselinkerOrderFetcherInterface;

final class AllegroMarketplaceAdapter extends AbstractMarketplaceAdapter implements MarketplaceAdapterInterface
{
    /**
     * @param list<int> $sourceIds
     */
    public function __construct(
        protected BaselinkerOrderFetcherInterface $orderFetcher,
        protected array $sourceIds
    ) {
        parent::__construct($orderFetcher, $sourceIds, MarketplaceType::ALLEGRO);
    }
}
