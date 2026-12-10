@extends('layouts.admin')

@section('title', 'Gallery for '.$product->name)
@section('heading', 'Product gallery')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.products.edit', $product) }}" class="link-arrow text-sm">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6-6-6 6-6" />
            </svg>
            Back to product details
        </a>

        <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener" class="link-arrow text-sm">
            View on website
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M9 7h8v8" />
            </svg>
        </a>
    </div>

    <div class="w-full">
        @include('features.admin.products._gallery', ['product' => $product])
    </div>
@endsection
