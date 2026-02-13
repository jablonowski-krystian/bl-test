<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Infrastructure\Baselinker\Client;

interface BaselinkerClientInterface
{
    /**
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function request(string $methodName, array $params): array;
}
