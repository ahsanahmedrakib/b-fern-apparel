@extends('layouts.app')

@section('title', $product->name)

@section('description', $product->meta_description ?: $product->tagline)

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Product / '.$product->name,
        'title' => $product->heading,
        'description' => $product->tagline,
        'image' => $product->heroImageUrl(),
        'imageAlt' => $product->heroImageAlt(),
    ])

    <section class="border-b border-paper-200 bg-white">
        <div class="container-page flex flex-wrap gap-3 py-5">
            @foreach ($products as $category)
                <a
                    href="{{ route('products.show', $category->slug) }}"
                    @class([
                        'rounded-full border px-4 py-2 text-sm font-medium transition',
                        'border-navy-700 bg-navy-700 text-paper-50' => $category->is($product),
                        'border-paper-300 text-ink-700 hover:border-navy-600 hover:text-navy-700' => ! $category->is($product),
                    ])
                    @if ($category->is($product)) aria-current="page" @endif
                >
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </section>

    <section class="bg-paper-50 py-20 lg:py-28">
        <div class="container-page grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7" data-reveal="left">
                <p class="eyebrow text-navy-600">Overview</p>
                <h2 class="display mt-5 text-3xl leading-tight text-ink-950 sm:text-4xl">
                    {{ $product->overview_heading ?: $product->heading }}
                </h2>

                <div class="mt-6 space-y-5 text-base leading-relaxed text-ink-800/90">
                    @foreach ($product->descriptionParagraphs() as $paragraph)
                        <p @class(['text-lg text-ink-900' => $loop->first])>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('contact.index') }}" class="btn btn-primary group">
                        Enquire About {{ $product->name }}
                        <svg class="size-4 transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">All Products</a>
                </div>
            </div>

            <aside class="lg:col-span-5" data-reveal="right">
                @if (filled($product->highlights))
                    <div class="rounded-3xl border border-paper-200 bg-white p-8">
                        <h3 class="font-display text-xl font-semibold text-ink-950">Program highlights</h3>
                        <ul class="mt-5 space-y-3">
                            @foreach ($product->highlights as $highlight)
                                <li class="flex items-start gap-3 text-sm leading-relaxed text-ink-800/90">
                                    <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-navy-700/10 text-navy-700">
                                        <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7" />
                                        </svg>
                                    </span>
                                    {{ $highlight }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (filled($product->specs))
                    <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                        @foreach ($product->specs as $spec)
                            <div class="rounded-2xl border border-paper-200 bg-paper-100/60 p-5">
                                <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-ink-800/60">{{ $spec['label'] }}</dt>
                                <dd class="mt-2 text-sm font-medium leading-relaxed text-ink-900">{{ $spec['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </aside>
        </div>
    </section>

    <section class="border-y border-paper-200 bg-white py-20 lg:py-28">
        <div class="container-page">
            <div class="flex flex-wrap items-end justify-between gap-6" data-reveal>
                <div class="max-w-2xl">
                    <p class="eyebrow text-navy-600">Gallery</p>
                    <h2 class="display mt-5 text-3xl leading-tight text-ink-950 sm:text-4xl">
                        {{ $product->name }} in focus
                    </h2>
                </div>
                <a href="{{ route('contact.index') }}" class="link-arrow text-sm">
                    Request samples
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </a>
            </div>

            @if ($product->images->isNotEmpty())
                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($product->images as $image)
                        <figure class="group overflow-hidden rounded-2xl border border-paper-200 bg-paper-100" data-reveal="up">
                            <img
                                src="{{ $image->url() }}"
                                alt="{{ $image->alt ?: $product->name }}"
                                class="aspect-4/3 w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            >
                            @if (filled($image->alt))
                                <figcaption class="bg-white px-5 py-4 text-sm text-ink-800/80">
                                    {{ $image->alt }}
                                </figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
            @else
                <p class="mt-12 rounded-2xl border border-dashed border-paper-300 bg-paper-50 p-10 text-center text-sm text-ink-800/70">
                    Gallery images for this product are coming soon.
                </p>
            @endif
        </div>
    </section>

    @if ($relatedProducts->isNotEmpty())
        <section class="bg-paper-50 py-20 lg:py-28">
            <div class="container-page">
                <div class="max-w-2xl" data-reveal>
                    <p class="eyebrow text-navy-600">More Categories</p>
                    <h2 class="display mt-5 text-3xl leading-tight text-ink-950 sm:text-4xl">
                        Continue exploring our range
                    </h2>
                </div>

                <div class="mt-12 grid gap-5 sm:grid-cols-3">
                    @foreach ($relatedProducts as $category)
                        <a
                            href="{{ route('products.show', $category->slug) }}"
                            class="group overflow-hidden rounded-2xl border border-paper-200 bg-white transition duration-300 hover:-translate-y-1 hover:border-navy-300/60 hover:shadow-lg hover:shadow-ink-950/5"
                            data-reveal="up"
                        >
                            <div class="aspect-16/10 overflow-hidden bg-paper-100">
                                <img
                                    src="{{ $category->heroImageUrl() }}"
                                    alt="{{ $category->heroImageAlt() }}"
                                    class="size-full object-cover transition duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                            </div>
                            <div class="p-5">
                                <h3 class="font-display text-lg font-semibold text-ink-950">{{ $category->name }}</h3>
                                <span class="link-arrow mt-2 text-sm">
                                    View {{ $category->name }}
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                                    </svg>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.cta', [
        'title' => 'Sourcing '.$product->name.'?',
        'description' => 'Share your requirements and our team will follow up with the right next step.',
    ])
@endsection
