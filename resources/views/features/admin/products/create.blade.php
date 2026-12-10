@extends('layouts.admin')

@section('title', 'Add product')
@section('heading', 'Add product')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="link-arrow text-sm">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6-6-6 6-6" />
            </svg>
            All products
        </a>
    </div>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="w-full rounded-2xl border border-paper-200 bg-paper-50 p-6 lg:p-8">
        @csrf

        <div class="space-y-5">
            @include('features.admin.products._fields', ['product' => null])
        </div>

        <div class="mt-7 flex flex-wrap items-center gap-3 border-t border-paper-200 pt-6">
            <button type="submit" class="btn btn-primary">Create product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
