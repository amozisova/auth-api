<?php

declare(strict_types=1);

use Api\CurlHttpClient;
use Config\Config;
use Controller\ApiDemoController;
use Dotenv\Dotenv;
use Entity\Order;
use Entity\Product;
use Exception\ExceptionHandler;

require_once __DIR__ . '/vendor/autoload.php';

// Load environment variables from .env
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

const SHOP_ID = 1; // Replace with your actual shop ID

function render(string $title, mixed $data): void
{
    echo "=== {$title} ===" . PHP_EOL;
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL . PHP_EOL;
}


try {
    $config = new Config(SHOP_ID);
    $httpClient = new CurlHttpClient();
    $controller = new ApiDemoController($config, $httpClient);

    // --- Authenticate ---
    render('Authentication', $controller->authenticate());

    // --- Create products ---
    $product1 = $controller->createProduct(
        new Product('Example Product A', 'Declaration Name A', ['SKU-001'])
    );
    render('Create product A', $product1);

    $product2 = $controller->createProduct(
        new Product('Example Product B', 'Declaration Name B', ['SKU-002'])
    );
    render('Create product B', $product2);

    // --- Build order items ---
    $orderItems = $controller->setOrderItems(
        [$product1['productId'], $product2['productId']],
        [2, 1]
    );
    render('Order items', $orderItems);

    // --- Place order ---
    $order = $controller->createOrder(
        new Order(
            externalId:     'order-example-001',
            carrierId:      1,
            price:          9.99,
            priceCurrency:  'CZK',
            items:          $orderItems,
            addressLine1:   'Example Street 1',
            city:           'Example City',
            zip:            '000 00',
            country:        'CZ',
            phone:          '+420000000000',
            email:          'example@example.com',
            cod:            false,
            firstName:      'Jane',
            lastName:       'Doe',
            processingDate: '2024-06-04',
        )
    );
    render('Create order', $order);

    /* Additional API calls — uncomment as needed:

    // render('API status', $controller->checkApiStatus());
    // render('List shops', $controller->listShops());
    // render('Shop detail', $controller->getShop());
    // render('List orders', $controller->listOrders());
    // render('List products', $controller->listProducts());

    */

} catch (Throwable $e) {
    ExceptionHandler::handle($e);
}
