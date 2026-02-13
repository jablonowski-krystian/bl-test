<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Domain\Port;

use App\Integration\Baselinker\Domain\Model\HelpdeskOrderDto;

interface OrderStoreInterface
{
    public function upsert(HelpdeskOrderDto $order): void;

    /**
     * @return list<HelpdeskOrderDto>
     */
    public function all(): array;
}
