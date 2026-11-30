@extends('layouts.app')

@section('title', 'Products')

@section('description', 'B.Fern Apparel product coverage across denim, sweater, knit, and woven categories for men\'s, women\'s, and children\'s apparel.')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Products',
        'title' => 'Apparel categories we know inside out',
        'description' => 'Denim, sweater, knit, and woven programs sourced through our authorized brand relationships and coordinated across international markets.',
        'image' => 'images/site/clothing-racks.jpg',
        'imageAlt' => 'Racks of apparel in the B.Fern Apparel showroom',
    ])

    <section class="bg-paper-50 py-20 lg:py-28">
        <div class="container-page">
            <div class="max-w-2xl" data-reveal>
                <p class="eyebrow text-navy-600">Product Coverage</p>
                <h2 class="display mt-5 text-3xl leading-tight text-ink-950 sm:text-4xl">
                    Four categories, one dependable process
                </h2>
                <p class="mt-6 text-base leading-relaxed text-ink-800/85">
                    Each category is managed with the same attention to quality, authorization, and delivery. Explore
                    the range and the details behind every program.
                </p>
            </div>

            <div class="mt-14 grid gap-6 sm:grid-cols-2">
                @foreach ($categories as $slug => $category)
                    <article class="group overflow-hidden rounded-3xl border border-paper-200 bg-white transition duration-300 hover:-translate-y-1 hover:border-navy-300/60 hover:shadow-xl hover:shadow-ink-950/5" data-reveal="up">
                        <a href="{{ route('products.show', $slug) }}" class="block">
                            <div class="aspect-16/10 overflow-hidden bg-paper-100">
                                <img
                                    src="{{ asset($category['gallery'][0]['file']) }}"
                                    alt="{{ $category['gallery'][0]['alt'] }}"
                                    class="size-full object-cover transition duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                            </div>

                            <div class="p-7">
                                <p class="eyebrow text-navy-600">{{ $category['name'] }} Collection</p>
                                <h3 class="display mt-3 text-2xl font-semibold text-ink-950">
                                    {{ $category['name'] }}
                                </h3>
                                <p class="mt-3 text-sm leading-relaxed text-ink-800/85">
                                    {{ $category['tagline'] }}
                                </p>

                                <span class="link-arrow mt-5 text-sm">
                                    Explore {{ $category['name'] }}
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                                    </svg>
                                </span>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.cta', [
        'title' => 'Looking for a specific product category?',
        'description' => 'Tell us what you are sourcing and our team will follow up with availability and next steps.',
    ])
@endsection
