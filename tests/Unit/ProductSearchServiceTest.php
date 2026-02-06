<?php

namespace Tests\Unit;

use App\Data\ProductSearchFilters;
use App\Repositories\ProductRepository;
use App\Services\ProductSearchService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Mockery;
use Tests\TestCase;

class ProductSearchServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_search_delega_para_repository_e_retorna_paginador(): void
    {
        $paginator = $this->createPaginator([], 0, 15, 1);
        $repository = Mockery::mock(ProductRepository::class);
        $repository->shouldReceive('search')
            ->once()
            ->with(Mockery::on(fn (ProductSearchFilters $f) => $f->productName === 'notebook' && $f->categoryIds === [1] && $f->brandIds === [2]), 20)
            ->andReturn($paginator);

        $service = new ProductSearchService($repository);

        $result = $service->search(
            ['product_name' => 'notebook', 'category_ids' => [1], 'brand_ids' => [2]],
            20
        );

        $this->assertSame($paginator, $result);
    }

    public function test_search_lanca_excecao_quando_repository_falha(): void
    {
        Log::shouldReceive('error')->once();
        $repository = Mockery::mock(ProductRepository::class);
        $repository->shouldReceive('search')->once()->andThrow(new \RuntimeException('DB error'));

        $service = new ProductSearchService($repository);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('DB error');

        $service->search(['product_name' => 'x'], 15);
    }

    public function test_search_for_api_retorna_estrutura_data_meta(): void
    {
        $items = [(object) ['id' => 1, 'name' => 'Produto A']];
        $paginator = $this->createPaginator($items, 1, 15, 1);
        $repository = Mockery::mock(ProductRepository::class);
        $repository->shouldReceive('search')->once()->andReturn($paginator);

        $service = new ProductSearchService($repository);

        $result = $service->searchForApi(['product_name' => 'produto', 'per_page' => 15]);

        $this->assertSame($items, $result['data']);
        $this->assertSame(1, $result['meta']['current_page']);
        $this->assertSame(1, $result['meta']['last_page']);
        $this->assertSame(15, $result['meta']['per_page']);
        $this->assertSame(1, $result['meta']['total']);
    }

    public function test_search_for_api_lanca_excecao_quando_search_falha(): void
    {
        Log::shouldReceive('error')->atLeast()->once();
        $repository = Mockery::mock(ProductRepository::class);
        $repository->shouldReceive('search')->once()->andThrow(new \RuntimeException('Erro'));

        $service = new ProductSearchService($repository);

        $this->expectException(\RuntimeException::class);

        $service->searchForApi(['per_page' => 10]);
    }

    private function createPaginator(array $items, int $total, int $perPage, int $currentPage): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            ['path' => 'http://localhost']
        );
    }
}
