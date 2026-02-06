<?php

namespace App\Livewire;

use App\Models\Brand;
use App\Models\Category;
use App\Services\ProductSearchService;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;

class ProductSearch extends Component
{
    use WithPagination;

    public string $productName = '';

    /** @var array<int> */
    public array $categoryIds = [];

    /** @var array<int> */
    public array $brandIds = [];

    public function queryString(): array
    {
        return [
            'productName' => ['as' => 'product_name', 'history' => true, 'keep' => false],
            'categoryIds' => ['as' => 'category_ids', 'history' => true, 'keep' => false],
            'brandIds' => ['as' => 'brand_ids', 'history' => true, 'keep' => false],
        ];
    }

    public function updatedProductName(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryIds(): void
    {
        $this->resetPage();
    }

    public function updatedBrandIds(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->productName = '';
        $this->categoryIds = [];
        $this->brandIds = [];
        $this->resetPage();
    }

    public function getCategoriesProperty(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::orderBy('name')->get();
    }

    public function getBrandsProperty(): \Illuminate\Database\Eloquent\Collection
    {
        return Brand::orderBy('name')->get();
    }

    public function getProductsProperty(): LengthAwarePaginator
    {
        try {
            $service = app(ProductSearchService::class);
            return $service->search(
                [
                'product_name' => $this->productName,
                'category_ids' => $this->categoryIds,
                'brand_ids' => $this->brandIds,
                ],
                perPage: 15
            );
        } catch (\Throwable $e) {
            report($e);
            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
        }
    }

    public function render(): View
    {
        return view('livewire.product-search', [
            'products' => $this->products,
        ]);
    }
}
