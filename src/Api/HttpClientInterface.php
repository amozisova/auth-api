<?php

declare(strict_types=1);

namespace Api;

use JsonException;

interface HttpClientInterface
{
    /**
     * @throws JsonException
     */
    public function execute(string $url, string $method, array $headers = [], ?string $body = null): array;
}
