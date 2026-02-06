<?php

namespace Database\Factories;

use App\Models\Category;
use App\Support\SeedData;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Category> */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $nomes = SeedData::getCategoryNames();

        return [
            'name' => fake()->unique()->randomElement($nomes),
        ];
    }
}
