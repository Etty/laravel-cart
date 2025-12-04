<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->words(3, true);
        return [
            'title' => $title,
            'description' => fake()->text(),
            'price' => fake()->randomFloat(2, 1, 1000),
            'image' => 'https://placehold.co/600x400?text=' . urlencode($this->faker->word()),
            'url_path' => Str::slug($title),
        ];
    }
}
