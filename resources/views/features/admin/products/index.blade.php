@extends('layouts.admin')

@section('title', 'Products')
@section('heading', 'Products')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-ink-800/70">
            {{ $products->total() }} {{ Str::plural('product', $products->total()) }} total. Active products appear in the Products navigation and on the website.
        </p>

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary px-5 py-2.5 text-sm">Add product</a>
    </div>

    <div class="mt-4 overflow-hidden rounded-2xl border border-paper-200 bg-paper-50">
        <div class="overflow-x-auto">
            <table class="w-full min-w-160 text-left text-sm">
                <thead class="border-b border-paper-200 bg-paper-100/60 text-xs uppercase tracking-[0.14em] text-ink-800/70">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Order</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Product</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Slug</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Gallery</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paper-200">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-5 py-4">
                                <span class="inline-flex min-w-7 items-center justify-center rounded-full bg-paper-200 px-2 py-0.5 font-mono text-xs font-semibold text-ink-800" title="Sort order: {{ $product->sort_order }}">
                                    {{ $products->firstItem() + $loop->index }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->heroImageUrl() }}" alt="" class="size-10 shrink-0 rounded-lg object-cover">
                                    <span class="font-medium text-ink-950">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-mono text-xs text-ink-800/70">{{ $product->slug }}</td>
                            <td class="px-5 py-4 text-ink-800/70">
                                {{ $product->images_count }} {{ Str::plural('image', $product->images_count) }}
                            </td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('admin.products.toggle-active', $product) }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        @class([
                                            'rounded-full px-2.5 py-0.5 text-xs font-semibold transition',
                                            'bg-navy-600/15 text-navy-700 hover:bg-navy-600/25' => $product->is_active,
                                            'bg-paper-200 text-ink-800/70 hover:bg-paper-300' => ! $product->is_active,
                                        ])
                                        title="{{ $product->is_active ? 'Click to hide from the website' : 'Click to show on the website' }}"
                                    >
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg border border-paper-300 px-3 py-1.5 text-xs font-medium text-ink-800 transition hover:border-ink-950/40">
                                        Edit
                                    </a>

                                    <a href="{{ route('admin.products.gallery', $product) }}" class="rounded-lg border border-paper-300 px-3 py-1.5 text-xs font-medium text-ink-800 transition hover:border-ink-950/40">
                                        Gallery
                                    </a>

                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Remove this product and its gallery from the website?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 transition hover:bg-red-50">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-10 text-center">
                                <p class="font-display text-lg text-ink-950">No products yet</p>
                                <p class="mt-2 text-sm text-ink-800/70">Add your first product to show it in the site navigation.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $products->links('vendor.pagination.admin') }}
    </div>
@endsection
