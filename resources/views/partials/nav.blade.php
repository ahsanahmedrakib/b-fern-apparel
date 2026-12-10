@php
    $productLinks = collect($navProducts ?? [])
        ->map(fn ($product) => ['label' => $product->name, 'slug' => $product->slug])
        ->values()
        ->all();
    $currentProductSlug = request()->route('product')?->slug;

    $links = [
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'What We Do', 'route' => 'services'],
        ['label' => 'Product', 'route' => 'products.index', 'active' => 'products.*', 'children' => $productLinks],
        ['label' => 'Global Presence', 'route' => 'locations'],
        ['label' => 'Our Team', 'route' => 'team'],
        ['label' => 'Contact', 'route' => 'contact.index'],
    ];
@endphp

<header id="site-header" class="sticky top-0 z-50 border-b border-paper-200/80 bg-paper-50/85 backdrop-blur">
    <div class="container-page flex h-18 items-center justify-between gap-6">
        <x-brand />

        <nav class="hidden items-center gap-8 lg:flex" aria-label="Primary">
            @foreach ($links as $link)
                @php($active = request()->routeIs($link['active'] ?? $link['route']))

                @if (! empty($link['children']))
                    <div class="group relative flex">
                        <a
                            href="{{ route($link['route']) }}"
                            @class([
                                'nav-link inline-flex items-center gap-1.5',
                                'text-navy-700' => $active,
                                'text-ink-700 hover:text-navy-700' => ! $active,
                            ])
                            @if ($active) aria-current="page" @endif
                            aria-haspopup="true"
                        >
                            {{ $link['label'] }}
                            <svg class="size-3.5 transition-transform duration-200 group-hover:rotate-180 group-focus-within:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </a>

                        <div class="invisible absolute left-1/2 top-full z-50 w-56 -translate-x-1/2 pt-4 opacity-0 transition duration-200 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                            <div class="overflow-hidden rounded-2xl border border-paper-200 bg-paper-50 p-2 shadow-xl shadow-ink-950/10">
                                @foreach ($link['children'] as $child)
                                    @php($childActive = $link['active'] === 'products.*' && $currentProductSlug === $child['slug'])
                                    <a
                                        href="{{ route('products.show', $child['slug']) }}"
                                        @class([
                                            'block rounded-xl px-4 py-2.5 text-sm font-medium transition',
                                            'bg-paper-100 text-navy-700' => $childActive,
                                            'text-ink-700 hover:bg-paper-100 hover:text-navy-700' => ! $childActive,
                                        ])
                                        @if ($childActive) aria-current="page" @endif
                                    >
                                        {{ $child['label'] }}
                                    </a>
                                @endforeach

                                <a href="{{ route('products.index') }}" class="mt-1 block rounded-xl border-t border-paper-200 px-4 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-navy-700 transition hover:bg-paper-100">
                                    All Products
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <a
                        href="{{ route($link['route']) }}"
                        @class([
                            'nav-link inline-flex items-center',
                            'text-navy-700' => $active,
                            'text-ink-700 hover:text-navy-700' => ! $active,
                        ])
                        @if ($active) aria-current="page" @endif
                    >
                        {{ $link['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ route('contact.index') }}" class="btn btn-primary group hidden py-2.5 lg:inline-flex">
                Partner With Us
                <svg class="size-4 transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>

            <button
                type="button"
                id="mobile-nav-toggle"
                class="inline-flex size-10 items-center justify-center rounded-full border border-paper-300 text-ink-900 transition hover:bg-paper-100 lg:hidden"
                aria-expanded="false"
                aria-controls="mobile-nav-panel"
                aria-label="Open menu"
            >
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-nav-panel" class="hidden border-t border-paper-200 bg-paper-50 lg:hidden">
        <nav class="container-page flex flex-col gap-1 py-4" aria-label="Mobile">
            @foreach ($links as $link)
                @php($active = request()->routeIs($link['active'] ?? $link['route']))

                @if (! empty($link['children']))
                    <a
                        href="{{ route($link['route']) }}"
                        @class([
                            'rounded-xl px-4 py-3 text-base font-medium transition',
                            'bg-paper-100 text-navy-700' => $active,
                            'text-ink-800 hover:bg-paper-100' => ! $active,
                        ])
                    >
                        {{ $link['label'] }}
                    </a>

                    <div class="ml-4 flex flex-col gap-1 border-l-2 border-paper-200 pl-3">
                        @foreach ($link['children'] as $child)
                            @php($childActive = $link['active'] === 'products.*' && $currentProductSlug === $child['slug'])
                            <a
                                href="{{ route('products.show', $child['slug']) }}"
                                @class([
                                    'rounded-lg px-3 py-2 text-sm font-medium transition',
                                    'bg-paper-100 text-navy-700' => $childActive,
                                    'text-ink-700 hover:bg-paper-100' => ! $childActive,
                                ])
                                @if ($childActive) aria-current="page" @endif
                            >
                                {{ $child['label'] }}
                            </a>
                        @endforeach
                    </div>
                @else
                    <a
                        href="{{ route($link['route']) }}"
                        @class([
                            'rounded-xl px-4 py-3 text-base font-medium transition',
                            'bg-paper-100 text-navy-700' => $active,
                            'text-ink-800 hover:bg-paper-100' => ! $active,
                        ])
                    >
                        {{ $link['label'] }}
                    </a>
                @endif
            @endforeach

            <a href="{{ route('contact.index') }}" class="btn btn-primary mt-3">
                Partner With Us
            </a>
        </nav>
    </div>
</header>
