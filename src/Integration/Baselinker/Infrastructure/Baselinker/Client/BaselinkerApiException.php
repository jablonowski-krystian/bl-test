<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Infrastructure\Baselinker\Client;

use RuntimeException;

final class BaselinkerApiException extends RuntimeException
{
    /**
     * @param array<string, mixed> $response
     */
    public function __construct(
        public readonly string $methodName,
        public readonly array $response,
        string $message = 'Baselinker API error',
    ) {
        parent::__construct($message);
    }
}
