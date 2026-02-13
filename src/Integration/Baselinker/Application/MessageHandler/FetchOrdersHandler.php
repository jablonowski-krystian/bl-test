<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Application\MessageHandler;

use App\Integration\Baselinker\Application\Message\FetchOrdersMessage;
use App\Integration\Baselinker\Application\Service\OrderImportService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class FetchOrdersHandler
{
    public function __construct(
        private OrderImportService $orderImportService,
    ) {}

    public function __invoke(FetchOrdersMessage $message): void
    {
        $this->orderImportService->import(
            $message->marketplace,
            $message->from,
            $message->to,
            $message->page
        );
    }
}
