<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Infrastructure\Baselinker\Marketplace;

use App\Integration\Baselinker\Domain\Enum\MarketplaceType;
use App\Integration\Baselinker\Domain\Model\HelpdeskOrderDto;
use App\Integration\Baselinker\Domain\Model\HelpdeskOrderItemDto;
use App\Integration\Baselinker\Domain\Port\MarketplaceAdapterInterface;
use App\Integration\Baselinker\Infrastructure\Baselinker\Client\BaselinkerOrderFetcherInterface;
use DateTimeImmutable;

abstract class AbstractMarketplaceAdapter implements MarketplaceAdapterInterface
{
    /**
     * @param list<int> $sourceIds
     */
    public function __construct(
        protected BaselinkerOrderFetcherInterface $orderFetcher,
        protected array $sourceIds,
        protected ?MarketplaceType $marketplaceType,
    ) {}

    /**
     * @return ?MarketplaceType
     */
    public function getMarketplaceType(): ?MarketplaceType
    {
        return $this->marketplaceType;
    }

    public function supports(MarketplaceType $marketplace): bool
    {
        return $marketplace === $this->getMarketplaceType();
    }

    public function fetchOrders(DateTimeImmutable $from, DateTimeImmutable $to, int $page): array
    {
        $result = [];

        foreach ($this->sourceIds as $sourceId) {
            $rawOrders = $this->orderFetcher->fetchOrdersForSource($sourceId, $from, $to, $page);

            foreach ($rawOrders as $rawOrder) {
                $result[] = $this->mapRawOrderToHelpdeskDto($rawOrder, $this->getMarketplaceType());
            }
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $rawOrder
     */
    protected function mapRawOrderToHelpdeskDto(array $rawOrder, MarketplaceType $marketplace): HelpdeskOrderDto
    {
        $externalId = (string)($rawOrder['order_id'] ?? $rawOrder['id'] ?? uniqid('order_', true));
        $status = (string)($rawOrder['order_status'] ?? $rawOrder['status'] ?? 'unknown');
        $createdAtTs = (int)($rawOrder['date_add'] ?? time());
        $createdAt = (new DateTimeImmutable())->setTimestamp($createdAtTs);

        $currency = (string)($rawOrder['currency'] ?? 'PLN');
        $total = $rawOrder['total_price'] ?? $rawOrder['sum'] ?? 0;
        $totalCents = (int)round(((float)$total) * 100);

        $customerEmail = (string)($rawOrder['email'] ?? $rawOrder['buyer_email'] ?? 'unknown@example.test');

        $items = [];
        $rawProducts = $rawOrder['products'] ?? $rawOrder['items'] ?? [];

        if (is_array($rawProducts)) {
            foreach ($rawProducts as $rawItem) {
                if (!is_array($rawItem)) {
                    continue;
                }

                $sku = (string)($rawItem['sku'] ?? $rawItem['product_id'] ?? 'unknown');
                $name = (string)($rawItem['name'] ?? 'unknown');
                $qty = (int)($rawItem['quantity'] ?? 1);

                $unit = $rawItem['price'] ?? $rawItem['unit_price'] ?? 0;
                $unitCents = (int)round(((float)$unit) * 100);

                $items[] = new HelpdeskOrderItemDto($sku, $name, $qty, $unitCents);
            }
        }

        return new HelpdeskOrderDto(
            externalId: $externalId,
            marketplace: $marketplace,
            status: $status,
            createdAt: $createdAt,
            totalAmountCents: $totalCents,
            currency: $currency,
            customerEmail: $customerEmail,
            items: $items,
        );
    }
}
