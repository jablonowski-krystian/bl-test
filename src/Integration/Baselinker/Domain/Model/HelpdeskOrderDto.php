<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Domain\Model;

use App\Integration\Baselinker\Domain\Enum\MarketplaceType;
use DateTimeImmutable;

final readonly class HelpdeskOrderDto
{
    /**
     * @param list<HelpdeskOrderItemDto> $items
     */
    public function __construct(
        public string $externalId,
        public MarketplaceType $marketplace,
        public string $status,
        public DateTimeImmutable $createdAt,
        public int $totalAmountCents,
        public string $currency,
        public string $customerEmail,
        public array $items,
    ) {}
}
