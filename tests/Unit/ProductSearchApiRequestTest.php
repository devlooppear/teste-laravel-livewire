<?php

namespace Tests\Unit;

use App\Data\ProductSearchApiRequest;
use Tests\TestCase;

class ProductSearchApiRequestTest extends TestCase
{
    public function test_from_query_vazio_usa_per_page_default(): void
    {
        $request = ProductSearchApiRequest::fromQuery([]);

        $this->assertSame(15, $request->perPage);
        $this->assertNull($request->filters['product_name']);
        $this->assertSame([], $request->filters['category_ids']);
        $this->assertSame([], $request->filters['brand_ids']);
    }

    public function test_from_query_com_per_page(): void
    {
        $request = ProductSearchApiRequest::fromQuery(['per_page' => 20]);

        $this->assertSame(20, $request->perPage);
    }

    public function test_from_query_per_page_limitado_ao_maximo(): void
    {
        $request = ProductSearchApiRequest::fromQuery(['per_page' => 200]);

        $this->assertSame(100, $request->perPage);
    }

    public function test_from_query_per_page_limitado_ao_minimo(): void
    {
        $request = ProductSearchApiRequest::fromQuery(['per_page' => 0]);

        $this->assertSame(1, $request->perPage);
    }

    public function test_from_query_com_product_name(): void
    {
        $request = ProductSearchApiRequest::fromQuery(['product_name' => '  camiseta  ']);

        $this->assertSame('camiseta', $request->filters['product_name']);
    }

    public function test_from_query_product_name_vazio_vira_null(): void
    {
        $request = ProductSearchApiRequest::fromQuery(['product_name' => '   ']);

        $this->assertNull($request->filters['product_name']);
    }

    public function test_from_query_com_category_ids_array(): void
    {
        $request = ProductSearchApiRequest::fromQuery(['category_ids' => [1, 2]]);

        $this->assertSame([1, 2], $request->filters['category_ids']);
    }

    public function test_from_query_com_brand_ids_array(): void
    {
        $request = ProductSearchApiRequest::fromQuery(['brand_ids' => [3, 4]]);

        $this->assertSame([3, 4], $request->filters['brand_ids']);
    }
}
