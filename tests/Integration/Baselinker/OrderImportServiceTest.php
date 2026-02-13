<?php

declare(strict_types=1);

namespace App\Tests\Integration\Baselinker;

use App\Integration\Baselinker\Application\Service\OrderImportService;
use App\Integration\Baselinker\Domain\Enum\MarketplaceType;
use App\Integration\Baselinker\Domain\Model\HelpdeskOrderDto;
use App\Integration\Baselinker\Domain\Model\HelpdeskOrderItemDto;
use App\Integration\Baselinker\Domain\Port\OrderStoreInterface;
use App\Integration\Baselinker\Domain\Port\MarketplaceAdapterInterface;
use App\Integration\Baselinker\Infrastructure\Baselinker\Marketplace\MarketplaceAdapterRegistry;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class OrderImportServiceTest extends TestCase
{
    public function testImportStoresOrders(): void
    {
        $order = new HelpdeskOrderDto(
            externalId: '123',
            marketplace: MarketplaceType::ALLEGRO,
            status: 'new',
            createdAt: new DateTimeImmutable(),
            totalAmountCents: 1000,
            currency: 'PLN',
            customerEmail: 'test@example.com',
            items: [
                new HelpdeskOrderItemDto('SKU1', 'Test product', 1, 1000)
            ]
        );

        $adapter = new class($order) implements MarketplaceAdapterInterface {
            public function __construct(private readonly HelpdeskOrderDto $order) {}

            public function supports(MarketplaceType $marketplace): bool
            {
                return $marketplace === MarketplaceType::ALLEGRO;
            }

            public function fetchOrders(DateTimeImmutable $from, DateTimeImmutable $to, int $page): array
            {
                return [$this->order];
            }
        };

        $registry = new MarketplaceAdapterRegistry([$adapter]);

        $store = new class implements OrderStoreInterface {
            public array $saved = [];

            public function upsert(HelpdeskOrderDto $order): void
            {
                $this->saved[] = $order;
            }

            public function all(): array
            {
                return $this->saved;
            }
        };

        $service = new OrderImportService(
            $registry,
            $store,
            new NullLogger()
        );

        $service->import(
            MarketplaceType::ALLEGRO,
            new DateTimeImmutable('-1 day'),
            new DateTimeImmutable(),
            1
        );

        self::assertCount(1, $store->saved);
        self::assertSame('123', $store->saved[0]->externalId);
    }
}
