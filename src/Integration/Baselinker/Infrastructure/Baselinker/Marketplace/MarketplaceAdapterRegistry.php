<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Infrastructure\Baselinker\Marketplace;

use App\Integration\Baselinker\Domain\Enum\MarketplaceType;
use App\Integration\Baselinker\Domain\Port\MarketplaceAdapterInterface;
use InvalidArgumentException;

final readonly class MarketplaceAdapterRegistry
{
    /**
     * @param iterable<MarketplaceAdapterInterface> $adapters
     */
    public function __construct(private iterable $adapters) {}

    public function get(MarketplaceType $marketplace): MarketplaceAdapterInterface
    {
        foreach ($this->adapters as $adapter) {
            if ($adapter->supports($marketplace)) {
                return $adapter;
            }
        }

        throw new InvalidArgumentException(sprintf('Unsupported marketplace: %s', $marketplace->value));
    }
}
