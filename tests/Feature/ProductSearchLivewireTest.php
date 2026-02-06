<?php

namespace Tests\Feature;

use App\Livewire\ProductSearch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductSearchLivewireTest extends TestCase
{
    use RefreshDatabase;

    private const PRODUTO_ELETRONICO = 'Produto Eletrônico';
    private const CAMISETA = 'Camiseta';
    private const OUTRO_PRODUTO = 'Outro Produto';
    private const PRODUTO_MARCA_A = 'Produto Marca A';
    private const PRODUTO_MARCA_B = 'Produto Marca B';
    private const NOTEBOOK_MARCA_A = 'Notebook Marca A';
    private const MOUSE_MARCA_A = 'Mouse Marca A';
    private const NOTEBOOK_MARCA_B = 'Notebook Marca B';

    private Category $category1;

    private Category $category2;

    private Brand $brand1;

    private Brand $brand2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category1 = Category::factory()->create(['name' => 'Eletrônicos']);
        $this->category2 = Category::factory()->create(['name' => 'Roupas']);
        $this->brand1 = Brand::factory()->create(['name' => 'Marca A']);
        $this->brand2 = Brand::factory()->create(['name' => 'Marca B']);
    }

    public function test_pagina_de_busca_renderiza_com_sucesso(): void
    {
        $response = $this->get(route('produtos.index'));

        $response->assertOk();
    }

    public function test_exibe_produtos_sem_filtros(): void
    {
        Product::factory()->create([
            'name' => 'Notebook XYZ',
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand1->id,
        ]);

        Livewire::test(ProductSearch::class)
            ->assertSee('Notebook XYZ')
            ->assertSee('Eletrônicos')
            ->assertSee('Marca A');
    }

    public function test_filtra_produtos_por_nome(): void
    {
        Product::factory()->create([
            'name' => 'Notebook Gamer',
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand1->id,
        ]);
        Product::factory()->create([
            'name' => 'Mouse Pad',
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand1->id,
        ]);

        Livewire::test(ProductSearch::class)
            ->set('productName', 'Notebook')
            ->assertSee('Notebook Gamer')
            ->assertDontSee('Mouse Pad');
    }

    public function test_filtra_produtos_por_uma_categoria(): void
    {
        Product::factory()->create([
            'name' => self::PRODUTO_ELETRONICO,
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand1->id,
        ]);
        Product::factory()->create([
            'name' => self::CAMISETA,
            'category_id' => $this->category2->id,
            'brand_id' => $this->brand1->id,
        ]);

        Livewire::test(ProductSearch::class)
            ->set('categoryIds', [$this->category1->id])
            ->assertSee(self::PRODUTO_ELETRONICO)
            ->assertDontSee(self::CAMISETA);
    }

    public function test_filtra_produtos_por_multiplas_categorias(): void
    {
        Product::factory()->create([
            'name' => self::PRODUTO_ELETRONICO,
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand1->id,
        ]);
        Product::factory()->create([
            'name' => self::CAMISETA,
            'category_id' => $this->category2->id,
            'brand_id' => $this->brand1->id,
        ]);
        Product::factory()->create([
            'name' => self::OUTRO_PRODUTO,
            'category_id' => Category::factory()->create()->id,
            'brand_id' => $this->brand1->id,
        ]);

        Livewire::test(ProductSearch::class)
            ->set('categoryIds', [$this->category1->id, $this->category2->id])
            ->assertSee(self::PRODUTO_ELETRONICO)
            ->assertSee(self::CAMISETA)
            ->assertDontSee(self::OUTRO_PRODUTO);
    }

    public function test_filtra_produtos_por_uma_marca(): void
    {
        Product::factory()->create([
            'name' => self::PRODUTO_MARCA_A,
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand1->id,
        ]);
        Product::factory()->create([
            'name' => self::PRODUTO_MARCA_B,
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand2->id,
        ]);

        Livewire::test(ProductSearch::class)
            ->set('brandIds', [$this->brand1->id])
            ->assertSee(self::PRODUTO_MARCA_A)
            ->assertDontSee(self::PRODUTO_MARCA_B);
    }

    public function test_filtra_produtos_por_multiplas_marcas(): void
    {
        Product::factory()->create([
            'name' => self::PRODUTO_MARCA_A,
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand1->id,
        ]);
        Product::factory()->create([
            'name' => self::PRODUTO_MARCA_B,
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand2->id,
        ]);

        Livewire::test(ProductSearch::class)
            ->set('brandIds', [$this->brand1->id, $this->brand2->id])
            ->assertSee(self::PRODUTO_MARCA_A)
            ->assertSee(self::PRODUTO_MARCA_B);
    }

    public function test_filtros_combinados_nome_categoria_e_marca(): void
    {
        Product::factory()->create([
            'name' => self::NOTEBOOK_MARCA_A,
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand1->id,
        ]);
        Product::factory()->create([
            'name' => self::MOUSE_MARCA_A,
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand1->id,
        ]);
        Product::factory()->create([
            'name' => self::NOTEBOOK_MARCA_B,
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand2->id,
        ]);

        Livewire::test(ProductSearch::class)
            ->set('productName', 'Notebook')
            ->set('categoryIds', [$this->category1->id])
            ->set('brandIds', [$this->brand1->id])
            ->assertSee(self::NOTEBOOK_MARCA_A)
            ->assertDontSee(self::MOUSE_MARCA_A)
            ->assertDontSee(self::NOTEBOOK_MARCA_B);
    }

    public function test_limpar_filtros_restaura_todos_os_filtros(): void
    {
        Product::factory()->create([
            'name' => 'Produto Qualquer',
            'category_id' => $this->category1->id,
            'brand_id' => $this->brand1->id,
        ]);

        Livewire::test(ProductSearch::class)
            ->set('productName', 'Qualquer')
            ->set('categoryIds', [$this->category1->id])
            ->set('brandIds', [$this->brand1->id])
            ->call('clearFilters')
            ->assertSet('productName', '')
            ->assertSet('categoryIds', [])
            ->assertSet('brandIds', []);
    }

    public function test_query_string_mantem_filtros_persistentes(): void
    {
        Livewire::withQueryParams([
            'product_name' => 'Test',
            'category_ids' => [1, 2],
            'brand_ids' => [1],
        ])->test(ProductSearch::class)
            ->assertSet('productName', 'Test')
            ->assertSet('categoryIds', [1, 2])
            ->assertSet('brandIds', [1]);
    }

    public function test_exibe_mensagem_quando_nao_ha_resultados(): void
    {
        Livewire::test(ProductSearch::class)
            ->set('productName', 'NaoExisteNenhumProdutoComEsteNome')
            ->assertSee('Nenhum produto encontrado');
    }
}
