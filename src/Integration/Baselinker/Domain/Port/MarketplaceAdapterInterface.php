<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Domain\Port;

use App\Integration\Baselinker\Domain\Enum\MarketplaceType;
use App\Integration\Baselinker\Domain\Model\HelpdeskOrderDto;
use DateTimeImmutable;

interface MarketplaceAdapterInterface
{
    public function supports(MarketplaceType $marketplace): bool;

    /**
     * @return list<HelpdeskOrderDto>
     */
    public function fetchOrders(DateTimeImmutable $from, DateTimeImmutable $to, int $page): array;
}
