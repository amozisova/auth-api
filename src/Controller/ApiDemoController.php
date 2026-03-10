<?php

declare(strict_types=1);

namespace Controller;

use Api\ApiCaller;
use Api\Authenticator;
use Api\HttpClientInterface;
use Api\OrderCreator;
use Api\ProductCreator;
use Config\Config;
use Entity\Order;
use Entity\Product;
use Exception\ApiException;
use Exception\AuthException;
use Exception\InvalidPropertyException;
use Exception\MissingPropertyException;
use Throwable;

class ApiDemoController
{
    private ?ApiCaller $api = null;

    public function __construct(
        private readonly Config $config,
        private readonly HttpClientInterface $httpClient
    )
    {}

    /**
     * @throws AuthException
     */
    public function authenticate(): string
    {
        $authenticator = new Authenticator(
            $this->config->getClientId(),
            $this->config->getClientSecret(),
            $this->config->getTokenUrl(),
            $this->httpClient
        );

        $authenticator->authenticate();

        $this->api = new ApiCaller(
            $this->config->getBaseUrl(),
            $authenticator->getAccessToken(),
            $this->httpClient
        );

        return 'Authentication successful.';
    }

    public function createProduct(Product $product): array
    {
        try {
            $productCreator = new ProductCreator(
                $this->requireApi(),
                $this->config->getProductEndpoint(),
            );

            $response = $productCreator->create($product);
            $response['productId'] ??= 0;

            return $response;
        } catch (Throwable $e) {
            throw new ApiException('Failed to create product.', 0, $e);
        }
    }

    /**
     * Builds the items array required for placing an order.
     *
     * @param int[] $productIds Ordered list of product IDs.
     * @param int[] $productAmounts Corresponding quantities for each product.
     * @return array<int, array{productId:int, amount:int}>
     * @throws MissingPropertyException
     * @throws InvalidPropertyException
     */
    public function setOrderItems(array $productIds, array $productAmounts): array
    {
        if (count($productIds) !== count($productAmounts)) {
            throw new MissingPropertyException('Product IDs and amounts arrays must have the same length.');
        }

        $items = [];

        foreach ($productIds as $key => $productId) {
            $productAmount = $productAmounts[$key];

            if (!is_int($productId) || $productId <= 0) {
                throw new InvalidPropertyException('Each product ID must be a positive integer.');
            }

            if (!is_int($productAmount) || $productAmount <= 0) {
                throw new InvalidPropertyException('Each product amount must be a positive integer.');
            }

            $items[] = [
                'productId' => $productId,
                'amount' => $productAmount,
            ];
        }

        return $items;
    }

    public function createOrder(Order $order): array
    {
        try {
            $orderCreator = new OrderCreator(
                $this->requireApi(),
                $this->config->getOrderEndpoint(),
            );

            return $orderCreator->create($order);
        } catch (Throwable $e) {
            throw new ApiException('Failed to create order.', 0, $e);
        }
    }

    public function checkApiStatus(): array
    {
        return $this->getResult(
            $this->config->getStatusCheckEndpoint(),
            'Failed to check API status.'
        );
    }

    public function listShops(): array
    {
        return $this->getResult(
            $this->config->getShopsEndpoint(),
            'Failed to list shops.'
        );
    }

    public function getShop(?int $shopId = null): array
    {
        return $this->getResult(
            $this->config->getShopEndpoint($shopId),
            'Failed to get shop.'
        );
    }

    public function listOrders(): array
    {
        return $this->getResult(
            $this->config->getOrderEndpoint(),
            'Failed to list orders.'
        );
    }

    public function listProducts(): array
    {
        return $this->getResult(
            $this->config->getProductEndpoint(),
            'Failed to list products.'
        );
    }

    private function getResult(string $endpoint, string $errorMessage): array
    {
        try {
            $response = $this->requireApi()->sendRequest($endpoint, 'GET');

            return $response['result'] ?? $response;
        } catch (Throwable $e) {
            throw new ApiException($errorMessage, 0, $e);
        }
    }

    private function requireApi(): ApiCaller
    {
        if ($this->api === null) {
            throw new ApiException('API client is not initialized. Call authenticate() first.');
        }

        return $this->api;
    }
}
