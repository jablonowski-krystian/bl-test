<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Infrastructure\Observability;

use Psr\Log\LoggerInterface;
use Symfony\Component\Stopwatch\Stopwatch;

final readonly class ImportProfiler
{
    public function __construct(
        private Stopwatch $stopwatch,
        private LoggerInterface $integrationLogger,
    ) {}

    /**
     * @param array<string, mixed> $context
     */
    public function start(string $name, array $context = []): void
    {
        $this->integrationLogger->info('Profiler start: '.$name, $context);
        $this->stopwatch->start($name);
    }

    /**
     * @param array<string, mixed> $context
     */
    public function stop(string $name, array $context = []): void
    {
        $event = $this->stopwatch->stop($name);

        $this->integrationLogger->info('Profiler stop: '.$name, $context + [
                'duration_ms' => $event->getDuration(),
                'memory_bytes' => $event->getMemory(),
            ]);
    }
}
