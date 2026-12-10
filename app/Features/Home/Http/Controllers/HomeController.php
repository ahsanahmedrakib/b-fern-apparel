<?php

namespace App\Features\Home\Http\Controllers;

use App\Features\Products\Models\Product;
use App\Features\Shared\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('features.home.index', [
            'products' => Product::query()->active()->ordered()->with('images')->get(),
        ]);
    }
}
