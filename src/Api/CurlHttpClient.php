<?php

declare(strict_types=1);

namespace Api;

use CurlHandle;
use Exception\CurlException;
use JsonException;

class CurlHttpClient implements HttpClientInterface
{
    /**
     * @throws JsonException
     * @throws CurlException
     */
    public function execute(string $url, string $method, array $headers = [], ?string $body = null): array
    {
        $curl = curl_init();

        if ($curl === false) {
            throw new CurlException('Failed to initialize cURL.', 0);
        }

        try {
            $this->setCurlOptions($curl, $url, $method, $headers, $body);

            $result = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

            if (curl_errno($curl)) {
                throw new CurlException(
                    'cURL error: ' . curl_error($curl),
                    curl_errno($curl)
                );
            }

            return [
                'httpCode' => $httpCode,
                'result'   => $this->decodeJson($result),
            ];
        } finally {
            curl_close($curl);
        }
    }

    private function setCurlOptions(CurlHandle $curl, string $url, string $method, array $headers = [], ?string $body = null): void
    {
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);

        if ($body !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        }

        if (!empty($headers)) {
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        }
    }

    /**
     * @throws JsonException
     */
    private function decodeJson(string|bool $response): array
    {
        return json_decode((string) $response, true, 512, JSON_THROW_ON_ERROR);
    }
}
