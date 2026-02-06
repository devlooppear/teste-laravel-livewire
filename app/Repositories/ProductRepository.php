<?php

namespace App\Repositories;

use App\Data\ProductSearchFilters;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class ProductRepository
{
    public function __construct(
        private Product $product
    ) {}

    /**
     * Busca produtos paginados aplicando os filtros informados.
     */
    public function search(ProductSearchFilters $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->product->newQuery()
            ->with(['category', 'brand']);

        $this->applyFilters($query, $filters);

        return $query->orderBy('name')->paginate($perPage);
    }

    private function applyFilters(Builder $query, ProductSearchFilters $filters): void
    {
        if ($filters->hasProductName()) {
            $query->whereRaw('LOWER(name) LIKE ?', [
                '%' . mb_strtolower($filters->productName) . '%',
            ]);
        }

        if ($filters->hasCategoryFilter()) {
            $query->whereIn('category_id', $filters->categoryIds);
        }

        if ($filters->hasBrandFilter()) {
            $query->whereIn('brand_id', $filters->brandIds);
        }
    }
}
