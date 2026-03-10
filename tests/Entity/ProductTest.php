<?php

declare(strict_types=1);

namespace Tests\Entity;

use Entity\Product;
use Exception\InvalidPropertyException;
use PHPUnit\Framework\TestCase;

class ProductTest extends TestCase
{
    public function test_valid_product_can_be_created(): void
    {
        $product = new Product('Test Product', 'Declared Name', ['SKU-001']);

        $data = $product->getProductData();

        $this->assertSame('Test Product', $data['name']);
        $this->assertSame('Declared Name', $data['declarationName']);
        $this->assertSame(['SKU-001'], $data['skus']);
    }

    public function test_null_optional_fields_are_excluded_from_product_data(): void
    {
        $product = new Product('Test Product', 'Declared Name', ['SKU-001']);

        $data = $product->getProductData();

        $this->assertArrayNotHasKey('description', $data);
        $this->assertArrayNotHasKey('weight', $data);
        $this->assertArrayNotHasKey('hsCode', $data);
    }

    public function test_optional_fields_are_included_when_provided(): void
    {
        $product = new Product(
            name:            'Test Product',
            declarationName: 'Declared Name',
            skus:            ['SKU-001'],
            description:     'A detailed description',
            weight:          1.5,
        );

        $data = $product->getProductData();

        $this->assertSame('A detailed description', $data['description']);
        $this->assertSame(1.5, $data['weight']);
    }

    public function test_non_string_sku_throws_invalid_property_exception(): void
    {
        $this->expectException(InvalidPropertyException::class);

        new Product('Test Product', 'Declared Name', [123]);
    }

    public function test_product_id_is_null_before_being_set(): void
    {
        $product = new Product('Test', 'Test', ['SKU-001']);

        $this->assertNull($product->getProductId());
    }

    public function test_product_id_can_be_set_and_retrieved(): void
    {
        $product = new Product('Test', 'Test', ['SKU-001']);
        $product->setProductId(42);

        $this->assertSame(42, $product->getProductId());
    }

    public function test_product_id_is_excluded_from_product_data(): void
    {
        $product = new Product('Test', 'Test', ['SKU-001']);
        $product->setProductId(42);

        $this->assertArrayNotHasKey('productId', $product->getProductData());
    }
}
