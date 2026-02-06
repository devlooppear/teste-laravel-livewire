<?php

namespace App\Data;

final readonly class ProductSearchApiRequest
{
    private const PER_PAGE_MIN = 1;
    private const PER_PAGE_MAX = 100;
    private const PER_PAGE_DEFAULT = 15;

    /**
     * @param array{product_name?: string|null, category_ids: array<int>, brand_ids: array<int>} $filters
     */
    public function __construct(
        public array $filters,
        public int $perPage,
    ) {}

    /**
     * Monta a request de busca a partir da query (ex.: $request->query()).
     *
     * @param array<string, mixed> $query
     */
    public static function fromQuery(array $query): self
    {
        $categoryIds = $query['category_ids'] ?? [];
        $categoryIds = is_array($categoryIds) ? $categoryIds : array_filter([$categoryIds]);
        $categoryIds = array_values(array_map('intval', array_filter($categoryIds)));

        $brandIds = $query['brand_ids'] ?? [];
        $brandIds = is_array($brandIds) ? $brandIds : array_filter([$brandIds]);
        $brandIds = array_values(array_map('intval', array_filter($brandIds)));

        $filters = [
            'product_name' => isset($query['product_name']) ? trim((string) $query['product_name']) : null,
            'category_ids' => $categoryIds,
            'brand_ids' => $brandIds,
        ];
        if ($filters['product_name'] === '') {
            $filters['product_name'] = null;
        }

        $perPage = (int) ($query['per_page'] ?? self::PER_PAGE_DEFAULT);
        $perPage = min(max($perPage, self::PER_PAGE_MIN), self::PER_PAGE_MAX);

        return new self($filters, $perPage);
    }
}
