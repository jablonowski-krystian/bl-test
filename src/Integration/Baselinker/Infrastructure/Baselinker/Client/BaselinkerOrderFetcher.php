<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Infrastructure\Baselinker\Client;

use DateTimeImmutable;

final readonly class BaselinkerOrderFetcher implements BaselinkerOrderFetcherInterface
{
    public function __construct(
        private BaselinkerClientInterface $client,
    ) {}

    public function fetchOrdersForSource(
        int $sourceId,
        DateTimeImmutable $from,
        DateTimeImmutable $to,
        int $page
    ): array {
        $params = [
            'order_source_id' => $sourceId,
            'date_from' => $from->getTimestamp(),
            'date_to' => $to->getTimestamp(),
            'page' => $page,
        ];

        $data = $this->client->request('getOrders', $params);

        $status = $data['status'] ?? null;
        if (is_string($status) && strtoupper($status) !== 'SUCCESS') {
            throw new BaselinkerApiException(
                methodName: 'getOrders',
                response: $data,
                message: sprintf('Baselinker API returned status=%s', $status),
            );
        }

        $orders = $data['orders'] ?? [];

        if (!is_array($orders)) {
            return [];
        }

        /** @var list<array<string, mixed>> $orders */
        return array_values(array_filter($orders, static fn ($o) => is_array($o)));
    }
}
