<?php

declare(strict_types=1);

namespace Config;

use RuntimeException;

class Config
{
    private string $clientId;
    private string $clientSecret;
    private string $tokenUrl;
    private string $baseUrl;
    private int $shopId;

    public function __construct(int $shopId = 0)
    {
        $this->clientId     = $this->requireEnv('CLIENT_ID');
        $this->clientSecret = $this->requireEnv('CLIENT_SECRET');
        $this->tokenUrl     = $this->requireEnv('TOKEN_URL');
        $this->baseUrl      = $this->requireEnv('BASE_URL');
        $this->setShopId($shopId);
    }

    /**
     * Reads an environment variable and throws if it is missing or empty.
     */
    private function requireEnv(string $key): string
    {
        $value = $_ENV[$key] ?? getenv($key);

        if ($value === false || $value === '') {
            throw new RuntimeException(
                "Missing required environment variable: {$key}. " .
                "Copy .env.example to .env and fill in your values."
            );
        }

        return (string) $value;
    }

    public function setShopId(int $shopId): void
    {
        $this->shopId = $shopId;
    }

    public function getShopId(): int
    {
        return $this->shopId;
    }

    public function getClientId(): string
    {
        return $this->clientId;
    }

    public function getClientSecret(): string
    {
        return $this->clientSecret;
    }

    public function getTokenUrl(): string
    {
        return $this->tokenUrl;
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getStatusCheckEndpoint(): string
    {
        return '/status';
    }

    public function getShopsEndpoint(): string
    {
        return '/shop';
    }

    public function getShopEndpoint(?int $shopId = null): string
    {
        return '/shop/' . ($shopId ?? $this->shopId);
    }

    public function getProductEndpoint(): string
    {
        return '/shop/' . $this->shopId . '/product';
    }

    public function getOrderEndpoint(): string
    {
        return '/shop/' . $this->shopId . '/order';
    }
}
