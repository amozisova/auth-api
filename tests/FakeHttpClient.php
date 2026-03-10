<?php

declare(strict_types=1);

namespace Tests;

use Api\HttpClientInterface;

class FakeHttpClient implements HttpClientInterface
{
    /**
     * @param array<int, array{httpCode?: int, result?: mixed}> $responses
     */
    public function __construct(
        private array $responses = []
    ) {
    }

    public function execute(string $url, string $method, array $headers = [], ?string $body = null): array
    {
        $response = array_shift($this->responses);

        if ($response === null) {
            return [
                'httpCode' => 200,
                'result' => [],
            ];
        }

        return [
            'httpCode' => $response['httpCode'] ?? 200,
            'result' => $response['result'] ?? [],
        ];
    }
}