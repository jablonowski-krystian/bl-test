<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Application\Service;

use App\Integration\Baselinker\Domain\Enum\MarketplaceType;
use App\Integration\Baselinker\Domain\Port\OrderStoreInterface;
use App\Integration\Baselinker\Infrastructure\Baselinker\Marketplace\MarketplaceAdapterRegistry;
use App\Integration\Baselinker\Infrastructure\Observability\CorrelationIdProvider;
use App\Integration\Baselinker\Infrastructure\Observability\ImportProfiler;
use DateTimeImmutable;
use Psr\Log\LoggerInterface;
use Random\RandomException;
use Throwable;

final readonly class OrderImportService
{
    public function __construct(
        private MarketplaceAdapterRegistry $adapterRegistry,
        private OrderStoreInterface $orderStore,
        private LoggerInterface $integrationLogger,
        private CorrelationIdProvider $correlationIdProvider,
        private ImportProfiler $importProfiler,
    ) {}

    /**
     * @throws Throwable
     * @throws RandomException
     */
    public function import(MarketplaceType $marketplace, DateTimeImmutable $from, DateTimeImmutable $to, int $page): void
    {
        $correlationId = $this->correlationIdProvider->newId();

        $context = [
            'correlation_id' => $correlationId,
            'marketplace' => $marketplace->value,
            'from' => $from->format(DATE_ATOM),
            'to' => $to->format(DATE_ATOM),
            'page' => $page,
        ];

        $this->integrationLogger->info('Order import started', $context);
        $this->importProfiler->start('order_import', $context);

        try {
            $adapter = $this->adapterRegistry->get($marketplace);
            $orders = $adapter->fetchOrders($from, $to, $page);

            foreach ($orders as $order) {
                $this->orderStore->upsert($order);
            }

            $this->integrationLogger->info('Order import finished', $context + [
                    'orders_count' => count($orders),
                ]);
        } catch (Throwable $e) {
            $this->integrationLogger->error('Order import failed', $context + [
                    'exception' => $e::class,
                    'message' => $e->getMessage(),
                ]);

            throw $e;
        } finally {
            $this->importProfiler->stop('order_import', $context);
        }
    }
}
