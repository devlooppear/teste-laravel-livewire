<?php

namespace Tests\Unit;

use App\Data\ProductSearchFilters;
use Tests\TestCase;

class ProductSearchFiltersTest extends TestCase
{
    public function test_from_array_vazio_retorna_filtros_vazios(): void
    {
        $filters = ProductSearchFilters::fromArray([]);

        $this->assertNull($filters->productName);
        $this->assertSame([], $filters->categoryIds);
        $this->assertSame([], $filters->brandIds);
    }

    public function test_from_array_com_product_name(): void
    {
        $filters = ProductSearchFilters::fromArray(['product_name' => '  notebook  ']);

        $this->assertSame('notebook', $filters->productName);
    }

    public function test_from_array_product_name_vazio_vira_null(): void
    {
        $filters = ProductSearchFilters::fromArray(['product_name' => '   ']);

        $this->assertNull($filters->productName);
    }

    public function test_from_array_com_category_ids(): void
    {
        $filters = ProductSearchFilters::fromArray(['category_ids' => [1, 2, 3]]);

        $this->assertSame([1, 2, 3], $filters->categoryIds);
    }

    public function test_from_array_category_ids_remove_duplicados(): void
    {
        $filters = ProductSearchFilters::fromArray(['category_ids' => [3, 1, 2, 1]]);

        $this->assertCount(3, $filters->categoryIds);
        $this->assertSame([3, 1, 2], $filters->categoryIds);
    }

    public function test_from_array_com_brand_ids(): void
    {
        $filters = ProductSearchFilters::fromArray(['brand_ids' => [5, 6]]);

        $this->assertSame([5, 6], $filters->brandIds);
    }

    public function test_has_product_name_retorna_true_quando_preenchido(): void
    {
        $filters = new ProductSearchFilters(productName: 'x');

        $this->assertTrue($filters->hasProductName());
    }

    public function test_has_product_name_retorna_false_quando_null(): void
    {
        $filters = new ProductSearchFilters(productName: null);

        $this->assertFalse($filters->hasProductName());
    }

    public function test_has_product_name_retorna_false_quando_string_vazia(): void
    {
        $filters = new ProductSearchFilters(productName: '   ');

        $this->assertFalse($filters->hasProductName());
    }

    public function test_has_category_filter_retorna_true_quando_tem_ids(): void
    {
        $filters = new ProductSearchFilters(categoryIds: [1]);

        $this->assertTrue($filters->hasCategoryFilter());
    }

    public function test_has_category_filter_retorna_false_quando_vazio(): void
    {
        $filters = new ProductSearchFilters(categoryIds: []);

        $this->assertFalse($filters->hasCategoryFilter());
    }

    public function test_has_brand_filter_retorna_true_quando_tem_ids(): void
    {
        $filters = new ProductSearchFilters(brandIds: [1]);

        $this->assertTrue($filters->hasBrandFilter());
    }

    public function test_has_any_filter_retorna_true_se_tiver_nome(): void
    {
        $filters = new ProductSearchFilters(productName: 'x', categoryIds: [], brandIds: []);

        $this->assertTrue($filters->hasAnyFilter());
    }

    public function test_has_any_filter_retorna_true_se_tiver_categoria(): void
    {
        $filters = new ProductSearchFilters(productName: null, categoryIds: [1], brandIds: []);

        $this->assertTrue($filters->hasAnyFilter());
    }

    public function test_has_any_filter_retorna_true_se_tiver_marca(): void
    {
        $filters = new ProductSearchFilters(productName: null, categoryIds: [], brandIds: [1]);

        $this->assertTrue($filters->hasAnyFilter());
    }

    public function test_has_any_filter_retorna_false_quando_tudo_vazio(): void
    {
        $filters = new ProductSearchFilters(productName: null, categoryIds: [], brandIds: []);

        $this->assertFalse($filters->hasAnyFilter());
    }
}
