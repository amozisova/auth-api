<?php

declare(strict_types=1);

namespace Entity;

use Exception\InvalidPropertyException;
use Exception\MissingPropertyException;

class Order
{
    private string $externalId;
    private int $carrierId;
    private ?string $branchId;
    private float $price;
    private string $priceCurrency;
    private bool $cod;
    private ?int $codValue;
    private ?string $codValueCurrency;
    private ?int $vs;
    private ?string $companyName;
    private ?string $firstName;
    private ?string $lastName;
    private string $addressLine1;
    private ?string $addressLine2;
    private ?string $addressLine3;
    private string $city;
    private string $zip;
    private string $country;
    private ?string $state;
    private string $phone;
    private string $email;
    private string $processingDate;
    private bool $printDeliveryNote;
    private ?string $packagingType;
    private ?array $orderTags;
    private ?array $packagingInstructions;
    private array $items;

    public function __construct(
        string  $externalId,
        int     $carrierId,
        float   $price,
        string  $priceCurrency,
        array   $items,
        string  $addressLine1,
        string  $city,
        string  $zip,
        string  $country,
        string  $phone,
        string  $email,
        bool    $cod,
        ?int    $codValue = null,
        ?string $codValueCurrency = null,
        ?int    $vs = null,
        ?string $companyName = null,
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $addressLine2 = null,
        ?string $addressLine3 = null,
        ?string $state = null,
        ?string $branchId = null,
        string  $processingDate = '',
        ?string $packagingType = null,
        bool    $printDeliveryNote = false,
        ?array  $orderTags = null,
        ?array  $packagingInstructions = null,
    ) {
        $this->setIds($externalId, $carrierId, $branchId);
        $this->setPrice($price, $priceCurrency);
        $this->setAddressProperties($addressLine1, $city, $zip, $country, $addressLine2, $addressLine3, $state);
        $this->setContactProperties($phone, $email);
        $this->setPersonalDetails($companyName, $firstName, $lastName);
        $this->setCOD($cod, $codValue, $codValueCurrency, $vs);
        $this->setProcessingDate($processingDate);
        $this->setAdditionalOrderAttributes($printDeliveryNote, $packagingType, $orderTags, $packagingInstructions);
        $this->setItems($items);
    }

    /**
     * Returns the order data as an array ready to be sent to the API.
     * Null fields are excluded so the API is not sent unset optional parameters.
     */
    public function getOrderData(): array
    {
        $data = [
            'externalId'            => $this->externalId,
            'carrierId'             => $this->carrierId,
            'branchId'              => $this->branchId,
            'price'                 => $this->price,
            'priceCurrency'         => $this->priceCurrency,
            'cod'                   => $this->cod,
            'codValue'              => $this->codValue,
            'codValueCurrency'      => $this->codValueCurrency,
            'vs'                    => $this->vs,
            'companyName'           => $this->companyName,
            'firstName'             => $this->firstName,
            'lastName'              => $this->lastName,
            'addressLine1'          => $this->addressLine1,
            'addressLine2'          => $this->addressLine2,
            'addressLine3'          => $this->addressLine3,
            'city'                  => $this->city,
            'zip'                   => $this->zip,
            'country'               => $this->country,
            'state'                 => $this->state,
            'phone'                 => $this->phone,
            'email'                 => $this->email,
            'processingDate'        => $this->processingDate,
            'printDeliveryNote'     => $this->printDeliveryNote,
            'packagingType'         => $this->packagingType,
            'orderTags'             => $this->orderTags,
            'packagingInstructions' => $this->packagingInstructions,
            'items'                 => $this->items,
        ];

        // Strip null values — the API only expects fields that are actually set.
        return array_filter($data, static fn($value) => $value !== null);
    }

    private function setIds(string $externalId, int $carrierId, ?string $branchId = null): void
    {
        $this->externalId = $externalId;
        $this->carrierId  = $carrierId;
        $this->branchId   = $branchId;
    }

    private function setPrice(float $price, string $priceCurrency): void
    {
        $this->price         = $price;
        $this->priceCurrency = $priceCurrency;
    }

    private function setItems(array $orderItems): void
    {
        foreach ($orderItems as $orderItem) {
            // Each item must be an array containing both required keys.
            if (!is_array($orderItem) || !array_key_exists('productId', $orderItem) || !array_key_exists('amount', $orderItem)) {
                throw new InvalidPropertyException(
                    'Failed to create an order. Each item in the order must be an array ' .
                    'containing both "productId" and "amount" keys.'
                );
            }
        }
        $this->items = $orderItems;
    }

    private function setProcessingDate(string $processingDate): void
    {
        if (!strtotime($processingDate)) {
            throw new InvalidPropertyException(
                'Failed to create an order. Processing date must be a valid date (yyyy-mm-dd).'
            );
        }
        $this->processingDate = $processingDate;
    }

    private function setPersonalDetails(
        ?string $companyName = null,
        ?string $firstName = null,
        ?string $lastName = null,
    ): void {
        if (empty($companyName)) {
            if (empty($firstName)) {
                throw new MissingPropertyException(
                    'Failed to create an order. Required property "firstName" is missing.'
                );
            }
            if (empty($lastName)) {
                throw new MissingPropertyException(
                    'Failed to create an order. Required property "lastName" is missing.'
                );
            }
        }
        $this->companyName = $companyName;
        $this->firstName   = $firstName;
        $this->lastName    = $lastName;
    }

    private function setAddressProperties(
        string  $addressLine1,
        string  $city,
        string  $zip,
        string  $country,
        ?string $addressLine2 = null,
        ?string $addressLine3 = null,
        ?string $state = null,
    ): void {
        $this->addressLine1 = $addressLine1;
        $this->addressLine2 = $addressLine2;
        $this->addressLine3 = $addressLine3;
        $this->city         = $city;
        $this->zip          = $zip;
        $this->country      = $country;
        $this->state        = $state;
    }

    private function setContactProperties(string $phone, string $email): void
    {
        $regexPattern = '/\+\d{5,}/i'; // must start with + followed by at least 5 digits
        if (!preg_match($regexPattern, $phone)) {
            throw new InvalidPropertyException(
                'Failed to create an order. Phone must start with "+" followed by at least 5 digits (e.g. +420123456789).'
            );
        }
        $this->phone = $phone;
        $this->email = $email;
    }

    private function setCOD(bool $cod, ?int $codValue = null, ?string $codValueCurrency = null, ?int $vs = null): void
    {
        if ($cod && ($codValue === null || $codValueCurrency === null || $vs === null)) {
            throw new MissingPropertyException(
                'Failed to create an order. COD is enabled but codValue, codValueCurrency, or vs is missing.'
            );
        }

        if (!$cod && ($codValue !== null || $codValueCurrency !== null || $vs !== null)) {
            throw new InvalidPropertyException(
                'Failed to create an order. Cannot set COD properties (codValue, codValueCurrency, vs) when COD is false.'
            );
        }

        $this->cod              = $cod;
        $this->codValue         = $codValue;
        $this->codValueCurrency = $codValueCurrency;
        $this->vs               = $vs;
    }

    private function setAdditionalOrderAttributes(
        bool    $printDeliveryNote = false,
        ?string $packagingType = null,
        ?array  $orderTags = null,
        ?array  $packagingInstructions = null,
    ): void {
        if (!empty($packagingInstructions) &&
            (!array_key_exists('message', $packagingInstructions) || !array_key_exists('type', $packagingInstructions))
        ) {
            throw new InvalidPropertyException(
                'Failed to create an order. Packaging instructions must contain both "message" and "type" keys.'
            );
        }

        $this->printDeliveryNote     = $printDeliveryNote;
        $this->packagingType         = $packagingType;
        $this->orderTags             = $orderTags;
        $this->packagingInstructions = $packagingInstructions;
    }
}
