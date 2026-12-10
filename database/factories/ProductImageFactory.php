<?php

namespace Database\Factories;

use App\Features\Products\Models\Product;
use App\Features\Products\Models\ProductImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductImage>
 */
class ProductImageFactory extends Factory
{
    protected $model = ProductImage::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'file' => 'images/products/knit/01.jpg',
            'alt' => fake()->sentence(4),
            'sort_order' => 0,
        ];
    }
}
