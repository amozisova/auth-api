<?php

declare(strict_types=1);

namespace Api;

use Entity\Product;

class ProductCreator
{
    public function __construct(
        private readonly ApiCaller $api,
        private readonly string $endpoint,
    ) {}

    public function create(Product $product): array
    {
        $response = $this->api->sendRequest(
            $this->endpoint,
            'POST',
            $product->getProductData()
        );

        if (isset($response['result']['id'])) {
            $product->setProductId((int) $response['result']['id']);

            return [
                'response' => $response['result'],
                'productId' => $product->getProductId(),
            ];
        }

        return $response['result'] ?? $response;
    }
}
