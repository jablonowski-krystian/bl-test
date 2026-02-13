<?php

declare(strict_types=1);

namespace App\Integration\Baselinker\Infrastructure\Baselinker\Client;

use JsonException;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\DecodingExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final readonly class BaselinkerClient implements BaselinkerClientInterface
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $apiToken,
        private string $apiUrl,
    ) {}

    /**
     * @throws TransportExceptionInterface
     * @throws ServerExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws DecodingExceptionInterface
     * @throws ClientExceptionInterface
     * @throws JsonException
     */
    public function request(string $methodName, array $params): array
    {
        $response = $this->httpClient->request('POST', $this->apiUrl, [
            'headers' => [
                'X-BLToken' => $this->apiToken,
                'Content-Type' => 'application/x-www-form-urlencoded',
            ],
            'timeout' => 10,
            'max_duration' => 30,
            'body' => [
                'method' => $methodName,
                'parameters' => json_encode($params, JSON_THROW_ON_ERROR),
            ],
        ]);

        /** @var array<string, mixed> $data */
        $data = $response->toArray(false);

        return $data;
    }
}
