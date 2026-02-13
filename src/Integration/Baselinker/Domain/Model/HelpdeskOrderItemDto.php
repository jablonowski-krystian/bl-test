<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Domain\Model;

final readonly class HelpdeskOrderItemDto
{
    public function __construct(
        public string $sku,
        public string $name,
        public int $quantity,
        public int $unitPriceCents,
    ) {}
}
