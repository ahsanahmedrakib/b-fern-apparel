<?php

namespace App\Features\Products\Http\Controllers;

use App\Features\Shared\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('features.products.index', [
            'categories' => config('products.categories'),
        ]);
    }

    public function show(string $category): View
    {
        $categories = config('products.categories');

        if (! array_key_exists($category, $categories)) {
            throw new NotFoundHttpException;
        }

        return view('features.products.show', [
            'categories' => $categories,
            'product' => $categories[$category],
            'currentSlug' => $category,
        ]);
    }
}
