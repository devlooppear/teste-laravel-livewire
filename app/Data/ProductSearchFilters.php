<?php

namespace App\Data;

final readonly class ProductSearchFilters
{
    public function __construct(
        public ?string $productName = null,
        /** @var array<int> */
        public array $categoryIds = [],
        /** @var array<int> */
        public array $brandIds = [],
    ) {}

    public function hasProductName(): bool
    {
        return $this->productName !== null && trim($this->productName) !== '';
    }

    public function hasCategoryFilter(): bool
    {
        return $this->categoryIds !== [];
    }

    public function hasBrandFilter(): bool
    {
        return $this->brandIds !== [];
    }

    public function hasAnyFilter(): bool
    {
        return $this->hasProductName()
            || $this->hasCategoryFilter()
            || $this->hasBrandFilter();
    }

    /**
     * Cria filtros a partir de um array (product_name, category_ids, brand_ids).
     *
     * @param array{product_name?: string, category_ids?: array<int>, brand_ids?: array<int>} $input
     */
    public static function fromArray(array $input): self
    {
        $productName = isset($input['product_name']) ? trim((string) $input['product_name']) : null;
        $productName = $productName === '' ? null : $productName;

        $categoryIds = $input['category_ids'] ?? [];
        $categoryIds = is_array($categoryIds) ? array_map('intval', array_filter($categoryIds)) : [];

        $brandIds = $input['brand_ids'] ?? [];
        $brandIds = is_array($brandIds) ? array_map('intval', array_filter($brandIds)) : [];

        return new self(
            productName: $productName,
            categoryIds: array_values(array_unique($categoryIds)),
            brandIds: array_values(array_unique($brandIds)),
        );
    }
}
