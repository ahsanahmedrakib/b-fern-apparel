<?php

namespace App\Features\Products\Http\Controllers;

use App\Features\Products\Models\Product;
use App\Features\Shared\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('features.products.index', [
            'products' => $this->activeProducts(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('images');
        $products = $this->activeProducts();

        return view('features.products.show', [
            'products' => $products,
            'product' => $product,
            'relatedProducts' => $products->reject(fn (Product $related): bool => $related->is($product)),
        ]);
    }

    /**
     * @return Collection<int, Product>
     */
    private function activeProducts(): Collection
    {
        return Product::query()->active()->ordered()->with('images')->get();
    }
}
