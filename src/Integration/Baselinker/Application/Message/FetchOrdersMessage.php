<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Application\Message;

use App\Integration\Baselinker\Domain\Enum\MarketplaceType;
use DateTimeImmutable;

final readonly class FetchOrdersMessage
{
    public function __construct(
        public MarketplaceType $marketplace,
        public DateTimeImmutable $from,
        public DateTimeImmutable $to,
        public int $page = 1,
    ) {}
}
