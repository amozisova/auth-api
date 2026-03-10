# Auth API — PHP API Client

A small PHP demo project showing an OAuth2-authenticated REST API client. It includes client-credentials authentication, product and order creation, validation, and basic test coverage.

> This repository is based on an older coding task originally created for integration with the Authentica WMS. It has been refactored and sanitized for public portfolio use; all sensitive credentials, private endpoints, and company-specific details have been removed or replaced.


## Requirements

- PHP 8.1+
- Composer
- cURL extension

## Setup

```bash
# 1. Clone the repo
git clone https://github.com/amozisova/auth-api.git
cd auth-api

# 2. Install dependencies
composer install

# 3. Configure credentials
cp .env.example .env
# Copy .env.example to .env and fill in your CLIENT_ID, CLIENT_SECRET, TOKEN_URL, BASE_URL
```

## Usage

Edit the `SHOP_ID` constant and the example data in `index.php`, then run:

```bash
php index.php
```

### Example

```php
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$config     = new Config\Config(shopId: 1);
$httpClient = new Api\CurlHttpClient();
$controller = new Controller\ApiDemoController($config, $httpClient);

// Authenticate — must be called before any other method
$controller->authenticate();

// Create a product
$product = $controller->createProduct(
    new Entity\Product('My Product', 'Declared Name', ['SKU-001'])
);

// Build order items and place an order
$orderItems = $controller->setOrderItems([$product['productId']], [2]);

$controller->createOrder(
    new Entity\Order(
        externalId:     'order-001',
        carrierId:      1,
        price:          9.99,
        priceCurrency:  'CZK',
        items:          $orderItems,
        addressLine1:   'Street 1',
        city:           'Prague',
        zip:            '110 00',
        country:        'CZ',
        phone:          '+420123456789',
        email:          'test@example.com',
        cod:            false,
        firstName:      'Jane',
        lastName:       'Doe',
        processingDate: '2024-06-04',
    )
);
```

## Running Tests

```bash
composer install
vendor/bin/phpunit
```

## Project Structure

```
├── src/
│   ├── Api/
│   │   ├── ApiCaller.php           # Sends authenticated HTTP requests
│   │   ├── Authenticator.php       # OAuth2 client-credentials flow
│   │   ├── CurlHttpClient.php      # cURL implementation of HttpClientInterface
│   │   ├── HttpClientInterface.php # Contract for HTTP clients
│   │   ├── OrderCreator.php
│   │   └── ProductCreator.php
│   ├── Config/
│   │   └── Config.php              # Reads credentials from environment variables
│   ├── Controller/
│   │   └── ApiDemoController.php   # Orchestrates auth, products, and orders
│   ├── Entity/
│   │   ├── Order.php         # Validates and holds order data
│   │   └── Product.php       # Validates and holds product data
│   ├── Exception/
│   │   ├── ApiException.php
│   │   ├── AuthException.php
│   │   ├── CurlException.php
│   │   ├── ExceptionHandler.php
│   │   ├── InvalidPropertyException.php
│   │   └── MissingPropertyException.php
│   └── logs/                       # Runtime log files (git-ignored)
├── tests/
│   ├── FakeHttpClient.php      # Fake client for tests
│   ├── Entity/
│   │   ├── ProductTest.php
│   │   └── OrderTest.php
│   └── ApiDemoControllerTest.php
├── index.php                       # Entry point and usage example
├── .env.example                    # Credential template — copy to .env
├── composer.json
└── phpunit.xml
```

## Available Controller Methods

| Method                                      | Description                                                       |
|---------------------------------------------|-------------------------------------------------------------------|
| `authenticate()`                            | Fetches and stores the OAuth2 access token. Must be called first. |
| `createProduct(Product)`                    | Creates a product and returns its ID                              |
| `setOrderItems(int[] $ids, int[] $amounts)` | Builds the items array for an order                               |
| `createOrder(Order)`                        | Places an order                                                   |
| `checkApiStatus()`                          | Checks whether the API is reachable                               |
| `listShops()`                               | Lists all available shops                                         |
| `getShop(?int $shopId)`                     | Fetches details for a specific shop                               |
| `listOrders()`                              | Lists all orders for the configured shop                          |
| `listProducts()`                            | Lists all products for the configured shop                        |
