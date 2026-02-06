<?php

namespace App\Services;

use App\Data\ProductSearchApiRequest;
use App\Data\ProductSearchFilters;
use App\Repositories\ProductRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class ProductSearchService
{
    public function __construct(
        private ProductRepository $productRepository
    ) {}

    /**
     * Busca produtos com filtros (nome, categorias, marcas).
     *
     * @param array{product_name?: string, category_ids?: array<int>, brand_ids?: array<int>} $filters
     */
    public function search(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        try {
            $searchFilters = ProductSearchFilters::fromArray($filters);
            return $this->productRepository->search($searchFilters, $perPage);
        } catch (\Throwable $e) {
            Log::error('ProductSearchService: busca falhou', [
                'filters' => $filters,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Busca produtos a partir da query e retorna estrutura para API (data + meta).
     *
     * @param array<string, mixed> $query
     * @return array{data: array, meta: array{current_page: int, last_page: int, per_page: int, total: int}}
     */
    public function searchForApi(array $query): array
    {
        try {
            $request = ProductSearchApiRequest::fromQuery($query);
            $paginator = $this->search($request->filters, $request->perPage);
            return [
                'data' => $paginator->items(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ];
        } catch (\Throwable $e) {
            Log::error('ProductSearchService: searchForApi falhou', [
                'query' => $query,
                'message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
