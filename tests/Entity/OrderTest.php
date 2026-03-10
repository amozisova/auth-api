<?php

declare(strict_types=1);

namespace Tests\Entity;

use Entity\Order;
use Exception\InvalidPropertyException;
use Exception\MissingPropertyException;
use PHPUnit\Framework\TestCase;

class OrderTest extends TestCase
{
    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function makeValidItems(): array
    {
        return [['productId' => 1, 'amount' => 2]];
    }

    private function makeValidOrder(array $overrides = []): Order
    {
        $defaults = [
            'externalId'     => 'order-001',
            'carrierId'      => 1,
            'price'          => 9.99,
            'priceCurrency'  => 'CZK',
            'items'          => $this->makeValidItems(),
            'addressLine1'   => 'Street 1',
            'city'           => 'Prague',
            'zip'            => '110 00',
            'country'        => 'CZ',
            'phone'          => '+420123456789',
            'email'          => 'test@example.com',
            'cod'            => false,
            'firstName'      => 'Jane',
            'lastName'       => 'Doe',
            'processingDate' => '2024-06-04',
        ];

        $p = array_merge($defaults, $overrides);

        return new Order(
            externalId:     $p['externalId'],
            carrierId:      $p['carrierId'],
            price:          $p['price'],
            priceCurrency:  $p['priceCurrency'],
            items:          $p['items'],
            addressLine1:   $p['addressLine1'],
            city:           $p['city'],
            zip:            $p['zip'],
            country:        $p['country'],
            phone:          $p['phone'],
            email:          $p['email'],
            cod:            $p['cod'],
            firstName:      $p['firstName'],
            lastName:       $p['lastName'],
            processingDate: $p['processingDate'],
        );
    }

    // -------------------------------------------------------------------------
    // Happy path
    // -------------------------------------------------------------------------

    public function test_valid_order_can_be_created(): void
    {
        $order = $this->makeValidOrder();
        $data  = $order->getOrderData();

        $this->assertSame('order-001', $data['externalId']);
        $this->assertSame('Prague', $data['city']);
        $this->assertFalse($data['cod']);
    }

    public function test_null_optional_fields_are_excluded_from_order_data(): void
    {
        $order = $this->makeValidOrder();
        $data  = $order->getOrderData();

        $this->assertArrayNotHasKey('branchId', $data);
        $this->assertArrayNotHasKey('addressLine2', $data);
        $this->assertArrayNotHasKey('state', $data);
        $this->assertArrayNotHasKey('companyName', $data);
    }

    // -------------------------------------------------------------------------
    // setItems
    // -------------------------------------------------------------------------

    public function test_item_missing_product_id_key_throws(): void
    {
        $this->expectException(InvalidPropertyException::class);

        $this->makeValidOrder(['items' => [['amount' => 1]]]);
    }

    public function test_item_missing_amount_key_throws(): void
    {
        $this->expectException(InvalidPropertyException::class);

        $this->makeValidOrder(['items' => [['productId' => 1]]]);
    }

    public function test_item_that_is_not_an_array_throws(): void
    {
        $this->expectException(InvalidPropertyException::class);

        $this->makeValidOrder(['items' => ['not-an-array']]);
    }

    // -------------------------------------------------------------------------
    // Personal details validation
    // -------------------------------------------------------------------------

    public function test_missing_first_name_throws(): void
    {
        $this->expectException(MissingPropertyException::class);

        $this->makeValidOrder(['firstName' => null]);
    }

    public function test_missing_last_name_throws(): void
    {
        $this->expectException(MissingPropertyException::class);

        $this->makeValidOrder(['lastName' => null]);
    }

    public function test_company_name_can_substitute_for_first_and_last_name(): void
    {
        // Should not throw when companyName is provided even without first/last name.
        $order = new Order(
            externalId:     'order-002',
            carrierId:      1,
            price:          9.99,
            priceCurrency:  'CZK',
            items:          $this->makeValidItems(),
            addressLine1:   'Street 1',
            city:           'Prague',
            zip:            '110 00',
            country:        'CZ',
            phone:          '+420123456789',
            email:          'test@example.com',
            cod:            false,
            companyName:    'ACME s.r.o.',
            processingDate: '2024-06-04',
        );

        $this->assertArrayHasKey('companyName', $order->getOrderData());
    }

    // -------------------------------------------------------------------------
    // Phone validation
    // -------------------------------------------------------------------------

    public function test_invalid_phone_format_throws(): void
    {
        $this->expectException(InvalidPropertyException::class);

        $this->makeValidOrder(['phone' => '123456789']); // missing leading +
    }

    public function test_phone_too_short_throws(): void
    {
        $this->expectException(InvalidPropertyException::class);

        $this->makeValidOrder(['phone' => '+123']); // less than 5 digits after +
    }

    // -------------------------------------------------------------------------
    // COD validation
    // -------------------------------------------------------------------------

    public function test_cod_true_without_required_fields_throws(): void
    {
        $this->expectException(MissingPropertyException::class);

        $this->makeValidOrder(['cod' => true]); // missing codValue, codValueCurrency, vs
    }

    public function test_cod_false_with_cod_fields_set_throws(): void
    {
        $this->expectException(InvalidPropertyException::class);

        new Order(
            externalId:       'order-003',
            carrierId:        1,
            price:            9.99,
            priceCurrency:    'CZK',
            items:            $this->makeValidItems(),
            addressLine1:     'Street 1',
            city:             'Prague',
            zip:              '110 00',
            country:          'CZ',
            phone:            '+420123456789',
            email:            'test@example.com',
            cod:              false,
            codValue:         100,    // should not be set when cod is false
            firstName:        'Jane',
            lastName:         'Doe',
            processingDate:   '2024-06-04',
        );
    }

    // -------------------------------------------------------------------------
    // Processing date validation
    // -------------------------------------------------------------------------

    public function test_invalid_processing_date_throws(): void
    {
        $this->expectException(InvalidPropertyException::class);

        $this->makeValidOrder(['processingDate' => 'not-a-date']);
    }
}
