<?php

declare(strict_types=1);

namespace App\Tests\Integration\Baselinker;

use App\Integration\Baselinker\Application\Message\FetchOrdersMessage;
use App\Integration\Baselinker\Domain\Enum\MarketplaceType;
use App\Integration\Baselinker\Domain\Port\OrderStoreInterface;
use DateTimeImmutable;
use JsonException;
use PHPUnit\Framework\Attributes\CoversNothing;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\Messenger\MessageBusInterface;

#[CoversNothing]
final class FetchOrdersFlowKernelTest extends KernelTestCase
{
    /**
     * @throws ExceptionInterface
     * @throws JsonException
     */
    public function testDispatchAllegroFetchOrdersImportsIntoStore(): void
    {
        self::bootKernel();
        $container = self::getContainer();

        $responses = [
            new MockResponse(json_encode([
                'status' => 'SUCCESS',
                'orders' => [
                    [
                        'order_id' => 'A-100',
                        'order_status' => 'new',
                        'date_add' => 1700000000,
                        'currency' => 'PLN',
                        'total_price' => 12.34,
                        'email' => 'kj92pl@gmail.com',
                        'products' => [
                            ['sku' => 'SKU-1', 'name' => 'Item 1', 'quantity' => 1, 'price' => 12.34],
                        ],
                    ],
                ],
            ], JSON_THROW_ON_ERROR)),
            new MockResponse(json_encode([
                'status' => 'SUCCESS',
                'orders' => [
                    [
                        'order_id' => 'A-200',
                        'order_status' => 'paid',
                        'date_add' => 1700000100,
                        'currency' => 'PLN',
                        'total_price' => 50.00,
                        'email' => 'krystian@jablonowski.eu',
                        'products' => [
                            ['sku' => 'SKU-2', 'name' => 'Item 2', 'quantity' => 2, 'price' => 25.00],
                        ],
                    ],
                ],
            ], JSON_THROW_ON_ERROR)),
        ];

        $mockHttpClient = new MockHttpClient($responses);

        $container->set(HttpClientInterface::class, $mockHttpClient);

        /** @var MessageBusInterface $bus */
        $bus = $container->get(MessageBusInterface::class);

        $from = new DateTimeImmutable('2026-02-01 00:00:00');
        $to = new DateTimeImmutable('2026-02-12 23:59:59');

        $bus->dispatch(new FetchOrdersMessage(MarketplaceType::ALLEGRO, $from, $to, 1));

        /** @var OrderStoreInterface $store */
        $store = $container->get(OrderStoreInterface::class);
        $orders = $store->all();

        self::assertCount(2, $orders);
        self::assertSame('A-100', $orders[0]->externalId);
        self::assertSame('A-200', $orders[1]->externalId);
        self::assertSame(MarketplaceType::ALLEGRO, $orders[0]->marketplace);
    }

    /**
     * @throws ExceptionInterface
     * @throws JsonException
     */
    public function testDispatchAmazonFetchOrdersImportsIntoStore(): void
    {
        self::bootKernel();
        $container = self::getContainer();

        $responses = [
            new MockResponse(json_encode([
                'status' => 'SUCCESS',
                'orders' => [
                    [
                        'order_id' => 'AMZ-999',
                        'order_status' => 'shipped',
                        'date_add' => 1700000200,
                        'currency' => 'EUR',
                        'total_price' => 99.99,
                        'email' => 'amazing@jablonowski.eu',
                        'products' => [
                            ['sku' => 'AMZ-SKU', 'name' => 'Amazon Item', 'quantity' => 1, 'price' => 99.99],
                        ],
                    ],
                ],
            ], JSON_THROW_ON_ERROR)),
        ];

        $mockHttpClient = new MockHttpClient($responses);
        $container->set(HttpClientInterface::class, $mockHttpClient);

        /** @var MessageBusInterface $bus */
        $bus = $container->get(MessageBusInterface::class);

        $from = new DateTimeImmutable('2026-02-01 00:00:00');
        $to = new DateTimeImmutable('2026-02-12 23:59:59');

        $bus->dispatch(new FetchOrdersMessage(MarketplaceType::AMAZON, $from, $to, 1));

        /** @var OrderStoreInterface $store */
        $store = $container->get(OrderStoreInterface::class);
        $orders = $store->all();

        self::assertCount(1, $orders);
        self::assertSame('AMZ-999', $orders[0]->externalId);
        self::assertSame(MarketplaceType::AMAZON, $orders[0]->marketplace);
        self::assertSame('EUR', $orders[0]->currency);
        self::assertSame(9999, $orders[0]->totalAmountCents);
    }
}
