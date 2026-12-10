<?php

namespace Database\Factories;

use App\Features\Products\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'heading' => fake()->sentence(6),
            'tagline' => fake()->sentence(12),
            'meta_description' => fake()->sentence(10),
            'overview_heading' => fake()->sentence(5),
            'description' => fake()->paragraph()."\n\n".fake()->paragraph(),
            'highlights' => [fake()->sentence(4), fake()->sentence(4)],
            'specs' => [
                ['label' => 'Fabrics', 'value' => 'Cotton'],
                ['label' => 'Sizes', 'value' => 'Full runs'],
            ],
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
