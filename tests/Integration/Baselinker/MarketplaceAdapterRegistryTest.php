<?php

declare(strict_types=1);

namespace App\Tests\Integration\Baselinker;

use App\Integration\Baselinker\Domain\Enum\MarketplaceType;
use App\Integration\Baselinker\Domain\Port\MarketplaceAdapterInterface;
use App\Integration\Baselinker\Infrastructure\Baselinker\Marketplace\MarketplaceAdapterRegistry;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class MarketplaceAdapterRegistryTest extends TestCase
{
    public function testReturnsSupportingAdapter(): void
    {
        $adapter = new class implements MarketplaceAdapterInterface {
            public function supports(MarketplaceType $marketplace): bool
            {
                return $marketplace === MarketplaceType::ALLEGRO;
            }

            public function fetchOrders(DateTimeImmutable $from, DateTimeImmutable $to, int $page): array
            {
                return [];
            }
        };

        $registry = new MarketplaceAdapterRegistry([$adapter]);

        $result = $registry->get(MarketplaceType::ALLEGRO);

        self::assertSame($adapter, $result);
    }

    public function testThrowsExceptionWhenNotSupported(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $adapter = new class implements MarketplaceAdapterInterface {
            public function supports(MarketplaceType $marketplace): bool
            {
                return false;
            }

            public function fetchOrders(DateTimeImmutable $from, DateTimeImmutable $to, int $page): array
            {
                return [];
            }
        };

        $registry = new MarketplaceAdapterRegistry([$adapter]);
        $registry->get(MarketplaceType::AMAZON);
    }
}
