<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Infrastructure\Persistence;

use App\Integration\Baselinker\Domain\Model\HelpdeskOrderDto;
use App\Integration\Baselinker\Domain\Port\OrderStoreInterface;

final class InMemoryOrderStore implements OrderStoreInterface
{
    /** @var array<string, HelpdeskOrderDto> */
    private array $ordersByExternalId = [];

    public function upsert(HelpdeskOrderDto $order): void
    {
        $this->ordersByExternalId[$order->externalId] = $order;
    }

    public function all(): array
    {
        return array_values($this->ordersByExternalId);
    }
}
