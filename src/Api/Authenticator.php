<?php

declare(strict_types=1);

namespace Api;

use Exception\AuthException;
use Exception\CurlException;
use JsonException;

class Authenticator
{
    private ?string $accessToken = null;

    private const GRANT_TYPE = 'client_credentials';
    private const SCOPE = 'default api';

    public function __construct(
        private readonly string $clientId,
        private readonly string $clientSecret,
        private readonly string $tokenUrl,
        private readonly HttpClientInterface $httpClient
    ) {
    }

    /**
     * @throws AuthException
     */
    public function authenticate(): void
    {
        try {
            $response = $this->httpClient->execute(
                $this->tokenUrl,
                'POST',
                ['Content-Type: application/x-www-form-urlencoded'],
                http_build_query([
                    'grant_type' => self::GRANT_TYPE,
                    'client_id' => $this->clientId,
                    'client_secret' => $this->clientSecret,
                    'scope' => self::SCOPE,
                ])
            );

            $httpCode = $response['httpCode'] ?? 0;

            if ($httpCode >= 400) {
                throw new AuthException(
                    sprintf('Authentication failed with HTTP status %d.', $httpCode),
                    $httpCode
                );
            }

            $accessToken = $response['result']['access_token'] ?? null;

            if (!is_string($accessToken) || $accessToken === '') {
                throw new AuthException('Authentication failed: access token missing in response.');
            }

            $this->accessToken = $accessToken;
        } catch (CurlException $e) {
            throw new AuthException('Authentication failed due to HTTP client error.', $e->getCode(), $e);
        } catch (JsonException $e) {
            throw new AuthException('Authentication failed due to JSON error.', $e->getCode(), $e);
        }
    }

    /**
     * @throws AuthException
     */
    public function getAccessToken(): string
    {
        if ($this->accessToken === null || $this->accessToken === '') {
            throw new AuthException('Access token is not available. Call authenticate() first.');
        }

        return $this->accessToken;
    }
}