<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Infrastructure\Observability;

use App\Integration\Baselinker\Infrastructure\Baselinker\Client\BaselinkerClientInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Stopwatch\Stopwatch;
use Throwable;

final readonly class BaselinkerClientLoggingDecorator implements BaselinkerClientInterface
{
    public function __construct(
        private BaselinkerClientInterface $inner,
        private LoggerInterface           $integrationLogger,
        private Stopwatch                 $stopwatch,
    )
    {
    }

    /**
     * @throws Throwable
     */
    public function request(string $methodName, array $params): array
    {
        $eventName = 'baselinker.method.' . $methodName;
        $this->stopwatch->start($eventName);

        try {
            return $this->inner->request($methodName, $params);
        } catch (Throwable $e) {
            $this->integrationLogger->error('Baselinker request failed', [
                'method' => $methodName,
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);

            throw $e;
        } finally {
            $event = $this->stopwatch->stop($eventName);
            $this->integrationLogger->info('Baselinker request performance', [
                'method' => $methodName,
                'duration_ms' => $event->getDuration(),
                'memory_bytes' => $event->getMemory(),
            ]);
        }
    }
}
