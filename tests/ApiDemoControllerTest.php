<?php

declare(strict_types=1);

namespace Tests;

use Api\HttpClientInterface;
use Config\Config;
use Controller\ApiDemoController;
use Entity\Product;
use Exception\AuthException;
use Exception\InvalidPropertyException;
use Exception\MissingPropertyException;
use PHPUnit\Framework\TestCase;

class ApiDemoControllerTest extends TestCase
{
    private ApiDemoController $controller;

    public function test_authenticate_returns_success_message(): void
    {
        $fakeClient = new FakeHttpClient([
            [
                'httpCode' => 200,
                'result' => [
                    'access_token' => 'test-token',
                ],
            ],
        ]);

        $controller = $this->makeController($fakeClient);

        $result = $controller->authenticate();

        $this->assertSame('Authentication successful.', $result);
    }

    public function test_authenticate_throws_when_token_is_missing(): void
    {
        $fakeClient = new FakeHttpClient([
            [
                'httpCode' => 200,
                'result' => [],
            ],
        ]);

        $controller = $this->makeController($fakeClient);

        $this->expectException(AuthException::class);

        $controller->authenticate();
    }

    public function test_create_product_after_authentication_returns_product_id(): void
    {
        $fakeClient = new FakeHttpClient([
            [
                'httpCode' => 200,
                'result' => [
                    'access_token' => 'test-token',
                ],
            ],
            [
                'httpCode' => 201,
                'result' => [
                    'id' => 123,
                    'name' => 'Example Product A',
                ],
            ],
        ]);

        $controller = $this->makeController($fakeClient);

        $controller->authenticate();

        $result = $controller->createProduct(
            new Product('Example Product A', 'Declaration Name A', ['SKU-001'])
        );

        $this->assertSame(123, $result['productId']);
    }

    public function test_set_order_items_returns_correct_structure(): void
    {
        $items = $this->controller->setOrderItems([10, 20], [3, 1]);

        $this->assertSame([
            ['productId' => 10, 'amount' => 3],
            ['productId' => 20, 'amount' => 1],
        ], $items);
    }

    public function test_mismatched_array_lengths_throw(): void
    {
        $this->expectException(MissingPropertyException::class);

        $this->controller->setOrderItems([1, 2], [1]); // 2 IDs but only 1 amount
    }

    public function test_non_integer_product_id_throws(): void
    {
        $this->expectException(InvalidPropertyException::class);

        $this->controller->setOrderItems(['not-an-int'], [1]);
    }

    public function test_zero_product_id_throws(): void
    {
        $this->expectException(InvalidPropertyException::class);

        $this->controller->setOrderItems([0], [1]);
    }

    public function test_non_integer_amount_throws(): void
    {
        $this->expectException(InvalidPropertyException::class);

        $this->controller->setOrderItems([5], ['two']); // amount must be int
    }

    protected function setUp(): void
    {
        // Config reads from $_ENV — provide the minimum required values.
        $_ENV['CLIENT_ID']     = 'test-id';
        $_ENV['CLIENT_SECRET'] = 'test-secret';
        $_ENV['TOKEN_URL']     = 'https://example.com/token';
        $_ENV['BASE_URL']      = 'https://example.com/api';

        $fakeClient = new FakeHttpClient();

        $this->controller = $this->makeController($fakeClient);
    }

    private function makeController(HttpClientInterface $fakeClient): ApiDemoController
    {
        return new ApiDemoController(new Config(1), $fakeClient);
    }
}
