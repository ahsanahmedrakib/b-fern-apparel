<?php

namespace Database\Seeders;

use App\Features\Products\Services\ProductSeedService;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed the product categories that ship with the site.
     */
    public function run(): void
    {
        app(ProductSeedService::class)->seed();
    }
}
