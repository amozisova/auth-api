<?php

declare(strict_types=1);

namespace Api;

use Entity\Order;

class OrderCreator
{
    public function __construct(
        private readonly ApiCaller $api,
        private readonly string $endpoint,
    ) {}

    public function create(Order $order): array
    {
        $response = $this->api->sendRequest(
            $this->endpoint,
            'POST',
            $order->getOrderData()
        );

        return $response['result'] ?? $response;
    }
}
