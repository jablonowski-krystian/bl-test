<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Infrastructure\Baselinker\Client;

use DateTimeImmutable;

interface BaselinkerOrderFetcherInterface
{
    /**
     * Fetch orders for one sourceId.
     *
     * @return list<array<string, mixed>>
     */
    public function fetchOrdersForSource(
        int $sourceId,
        DateTimeImmutable $from,
        DateTimeImmutable $to,
        int $page
    ): array;
}
