<?php

declare(strict_types=1);

namespace Api;

use Exception\ApiException;
use Exception\CurlException;
use JsonException;

class ApiCaller
{
    private const CONTENT_TYPE_JSON = 'Content-Type: application/json';
    private const AUTHORIZATION = 'Authorization: Bearer ';

    public function __construct(
        private readonly string $baseUrl,
        private readonly string $accessToken,
        private readonly HttpClientInterface $httpClient
    ) {
    }

    /**
     * @throws ApiException
     */
    public function sendRequest(string $endpoint, string $method, array $data = []): array
    {
        try {
            $url = $this->baseUrl . $endpoint;
            $headers = [
                self::CONTENT_TYPE_JSON,
                self::AUTHORIZATION . $this->accessToken,
            ];
            $postFields = $data !== [] ? json_encode($data, JSON_THROW_ON_ERROR) : null;

            $response = $this->httpClient->execute($url, $method, $headers, $postFields);
            $httpCode = $response['httpCode'] ?? 0;

            if ($httpCode >= 400) {
                throw new ApiException(
                    sprintf('API request failed with HTTP status %d.', $httpCode),
                    $httpCode
                );
            }

            return $response;
        } catch (JsonException $e) {
            throw new ApiException('JSON encoding/decoding error in sendRequest.', $e->getCode(), $e);
        } catch (CurlException $e) {
            throw new ApiException('CURL error in sendRequest.', $e->getCode(), $e);
        }
    }
}