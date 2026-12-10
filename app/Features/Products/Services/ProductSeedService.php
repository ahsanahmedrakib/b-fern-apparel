<?php

namespace App\Features\Products\Services;

use App\Features\Products\Models\Product;
use Illuminate\Support\Facades\Schema;

class ProductSeedService
{
    /**
     * Seed the products that ship with the site from config/products.php.
     *
     * Only runs while the products table is empty, so content added, edited,
     * or removed from the admin panel is never overwritten.
     */
    public function seed(): void
    {
        if (! Schema::hasTable('products') || Product::query()->exists()) {
            return;
        }

        $sortOrder = 0;

        foreach (config('products.categories', []) as $slug => $category) {
            $product = Product::query()->create([
                'name' => $category['name'],
                'slug' => $slug,
                'heading' => $category['heading'],
                'tagline' => $category['tagline'],
                'meta_description' => $category['meta_description'] ?? null,
                'overview_heading' => $category['overview_heading'] ?? null,
                'description' => implode("\n\n", $category['description'] ?? []),
                'highlights' => $category['highlights'] ?? [],
                'specs' => $category['specs'] ?? [],
                'is_active' => true,
                'sort_order' => $sortOrder++,
            ]);

            foreach ($category['gallery'] ?? [] as $index => $image) {
                $product->images()->create([
                    'file' => $image['file'],
                    'alt' => $image['alt'] ?? $product->name,
                    'sort_order' => $index,
                ]);
            }
        }
    }
}
