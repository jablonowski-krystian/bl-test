<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Infrastructure\Observability;

use Random\RandomException;

final class CorrelationIdProvider
{
    /**
     * @throws RandomException
     */
    public function newId(): string
    {
        return bin2hex(random_bytes(8));
    }
}
