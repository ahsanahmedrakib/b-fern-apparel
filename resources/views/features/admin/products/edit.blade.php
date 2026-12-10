@extends('layouts.admin')

@section('title', 'Edit '.$product->name)
@section('heading', 'Edit product')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.products.index') }}" class="link-arrow text-sm">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6-6-6 6-6" />
            </svg>
            All products
        </a>

        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('admin.products.gallery', $product) }}" class="link-arrow text-sm">
                Manage gallery ({{ $product->images->count() }})
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>

            <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener" class="link-arrow text-sm">
                View on website
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M9 7h8v8" />
                </svg>
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="w-full rounded-2xl border border-paper-200 bg-paper-50 p-6 lg:p-8">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            @include('features.admin.products._fields', ['product' => $product])
        </div>

        <div class="mt-7 flex flex-wrap items-center gap-3 border-t border-paper-200 pt-6">
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
