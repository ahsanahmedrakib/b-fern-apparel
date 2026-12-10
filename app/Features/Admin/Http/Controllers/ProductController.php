<?php

namespace App\Features\Admin\Http\Controllers;

use App\Features\Admin\Http\Requests\StoreProductImageRequest;
use App\Features\Admin\Http\Requests\StoreProductRequest;
use App\Features\Admin\Http\Requests\UpdateProductRequest;
use App\Features\Products\Models\Product;
use App\Features\Products\Models\ProductImage;
use App\Features\Shared\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('features.admin.products.index', [
            'products' => Product::query()->ordered()->with('images')->withCount('images')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('features.admin.products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = Product::query()->create($this->payload($request));

        if ($request->hasFile('cover')) {
            $product->update([
                'cover_image' => $this->storeImageFile($request->file('cover')),
            ]);
        }

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('status', 'Product created. Add gallery images below.');
    }

    public function edit(Product $product): View
    {
        return view('features.admin.products.edit', [
            'product' => $product->load('images'),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($this->payload($request, $product));

        if ($request->hasFile('cover')) {
            $this->deleteCoverFile($product);
            $product->update(['cover_image' => $this->storeImageFile($request->file('cover'))]);
        } elseif ($request->boolean('remove_cover')) {
            $this->deleteCoverFile($product);
            $product->update(['cover_image' => null]);
        }

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('status', 'Product updated.');
    }

    public function toggleActive(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return redirect()
            ->route('admin.products.index')
            ->with('status', $product->is_active
                ? 'Product is now active and visible on the website.'
                : 'Product is now inactive and hidden from the website.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->load('images');

        foreach ($product->images as $image) {
            $this->deleteImageFile($image);
        }

        $this->deleteCoverFile($product);

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product removed.');
    }

    public function gallery(Product $product): View
    {
        return view('features.admin.products.gallery', [
            'product' => $product->load('images'),
        ]);
    }

    public function storeImage(StoreProductImageRequest $request, Product $product): RedirectResponse
    {
        $sortOrder = (int) $product->images()->max('sort_order');

        foreach ($request->file('images') as $file) {
            $product->images()->create([
                'file' => $this->storeImageFile($file),
                'alt' => $request->validated('alt') ?: $product->name,
                'sort_order' => ++$sortOrder,
            ]);
        }

        return redirect()
            ->route('admin.products.gallery', $product)
            ->with('status', 'Gallery images added.');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        $this->deleteImageFile($image);
        $image->delete();

        return redirect()
            ->route('admin.products.gallery', $product)
            ->with('status', 'Gallery image removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(StoreProductRequest|UpdateProductRequest $request, ?Product $product = null): array
    {
        $name = $request->validated('name');

        return [
            'name' => $name,
            'slug' => $request->validated('slug') ?: Product::uniqueSlug($name, $product?->id),
            'heading' => $request->validated('heading'),
            'tagline' => $request->validated('tagline'),
            'meta_description' => $request->validated('meta_description') ?: null,
            'overview_heading' => $request->validated('overview_heading') ?: null,
            'description' => $request->validated('description') ?: null,
            'highlights' => Product::highlightLines($request->validated('highlights'))->all(),
            'specs' => Product::parseSpecs($request->validated('specs')),
            'sort_order' => (int) ($request->validated('sort_order') ?? 0),
            'is_active' => $request->boolean('is_active', $product?->is_active ?? true),
        ];
    }

    private function deleteImageFile(ProductImage $image): void
    {
        if ($image->isUploaded()) {
            Storage::disk('products')->delete($image->diskPath());
        }
    }

    private function deleteCoverFile(Product $product): void
    {
        if ($product->cover_image && str_starts_with($product->cover_image, 'images/products/uploads/')) {
            Storage::disk('products')->delete(Str::after($product->cover_image, 'images/products/'));
        }
    }

    /**
     * Store an uploaded image under its original file name, adding a numeric
     * suffix only when that name already exists on the disk.
     */
    private function storeImageFile(UploadedFile $file): string
    {
        $original = basename($file->getClientOriginalName());
        $name = preg_replace('/[^A-Za-z0-9._-]+/', '-', $original) ?: 'image';
        $extension = pathinfo($name, PATHINFO_EXTENSION);
        $base = $extension !== '' ? substr($name, 0, -strlen($extension) - 1) : $name;

        $candidate = $name;
        $suffix = 2;

        while (Storage::disk('products')->exists('uploads/'.$candidate)) {
            $candidate = $base.'-'.$suffix++.($extension !== '' ? '.'.$extension : '');
        }

        $file->storeAs('uploads', $candidate, 'products');

        return 'images/products/uploads/'.$candidate;
    }
}
