<?php

declare(strict_types=1);

namespace Entity;

use Exception\InvalidPropertyException;

class Product
{
    private ?int $productId = null;
    private string $name;
    private string $declarationName;
    private ?string $description;
    private ?string $note;
    private ?float $length;
    private ?float $width;
    private ?float $height;
    private ?float $weight;
    private ?string $hsCode;
    private ?string $fdaCode;
    private ?bool $hasLot;
    private ?bool $hasImei;
    private ?bool $hasLotExpiration;
    private ?string $inspectionMethod;
    private ?string $countryOfOrigin;
    private array $skus;
    private ?array $barcodes;

    public function __construct(
        string  $name,
        string  $declarationName,
        array   $skus,
        ?string $description = null,
        ?string $note = null,
        ?float  $length = null,
        ?float  $width = null,
        ?float  $height = null,
        ?float  $weight = null,
        ?string $hsCode = null,
        ?string $fdaCode = null,
        ?bool   $hasLot = null,
        ?bool   $hasImei = null,
        ?bool   $hasLotExpiration = null,
        ?string $inspectionMethod = null,
        ?string $countryOfOrigin = null,
        ?array  $barcodes = null,
    ) {
        $this->setProductNames($name, $declarationName);
        $this->setSkus($skus);
        $this->setPhysicalProductParameters($length, $width, $height, $weight);
        $this->setAdditionalProductParameters(
            $description, $note, $hsCode, $fdaCode,
            $hasLot, $hasImei, $hasLotExpiration, $inspectionMethod, $countryOfOrigin, $barcodes
        );
    }

    /**
     * Returns the product data as an array ready to be sent to the API.
     * Null fields are excluded so the API is not sent unset optional parameters.
     */
    public function getProductData(): array
    {
        $data = [
            'name'             => $this->name,
            'declarationName'  => $this->declarationName,
            'skus'             => $this->skus,
            'description'      => $this->description,
            'note'             => $this->note,
            'length'           => $this->length,
            'width'            => $this->width,
            'height'           => $this->height,
            'weight'           => $this->weight,
            'hsCode'           => $this->hsCode,
            'fdaCode'          => $this->fdaCode,
            'hasLot'           => $this->hasLot,
            'hasImei'          => $this->hasImei,
            'hasLotExpiration' => $this->hasLotExpiration,
            'inspectionMethod' => $this->inspectionMethod,
            'countryOfOrigin'  => $this->countryOfOrigin,
            'barcodes'         => $this->barcodes,
        ];

        // Strip null values — the API only expects fields that are actually set.
        return array_filter($data, static fn($value) => $value !== null);
    }

    public function setProductId(int $productId): void
    {
        $this->productId = $productId;
    }

    public function getProductId(): ?int
    {
        return $this->productId;
    }

    private function setProductNames(string $name, string $declarationName): void
    {
        $this->name            = $name;
        $this->declarationName = $declarationName;
    }

    private function setSkus(array $skus): void
    {
        foreach ($skus as $sku) {
            if (!is_string($sku)) {
                throw new InvalidPropertyException(
                    'Failed to create a product. Each SKU must be a string.'
                );
            }
        }
        $this->skus = $skus;
    }

    private function setPhysicalProductParameters(
        ?float $length,
        ?float $width,
        ?float $height,
        ?float $weight,
    ): void {
        $this->length = $length;
        $this->width  = $width;
        $this->height = $height;
        $this->weight = $weight;
    }

    private function setAdditionalProductParameters(
        ?string $description = null,
        ?string $note = null,
        ?string $hsCode = null,
        ?string $fdaCode = null,
        ?bool   $hasLot = null,
        ?bool   $hasImei = null,
        ?bool   $hasLotExpiration = null,
        ?string $inspectionMethod = null,
        ?string $countryOfOrigin = null,
        ?array  $barcodes = null,
    ): void {
        $this->description      = $description;
        $this->note             = $note;
        $this->hsCode           = $hsCode;
        $this->fdaCode          = $fdaCode;
        $this->hasLot           = $hasLot;
        $this->hasImei          = $hasImei;
        $this->hasLotExpiration = $hasLotExpiration;
        $this->inspectionMethod = $inspectionMethod;
        $this->countryOfOrigin  = $countryOfOrigin;
        $this->barcodes         = $barcodes;
    }
}
