<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Support\SeedData;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    private const COMPLEMENTOS = [
        'Premium', 'Pro', 'Básico', 'Plus', 'Gamer', 'Compacto', 'Portátil', 'Standard', 'Deluxe', 'Elite',
        'Max', 'Mini', 'Lite', 'Azul', 'Preto', 'Branco', 'Vermelho', 'Verde', 'Esportivo', 'Clássico',
    ];

    public function definition(): array
    {
        $category = Category::query()->inRandomOrder()->first();
        if ($category === null) {
            $category = Category::factory()->create();
        }

        $tipos = SeedData::getProductTypesForCategory($category->name);
        $tipo = fake('pt_BR')->randomElement($tipos);
        $complemento = fake('pt_BR')->randomElement(self::COMPLEMENTOS);

        $brand = Brand::query()->inRandomOrder()->first();
        if ($brand === null) {
            $brand = Brand::factory()->create();
        }

        return [
            'name' => $tipo . ' ' . $complemento,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
        ];
    }
}
