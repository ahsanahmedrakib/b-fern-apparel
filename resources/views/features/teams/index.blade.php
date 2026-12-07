@extends('layouts.app')

@section('title', 'Our Team')

@section('description', 'Meet the team behind B.Fern Apparel — experienced professionals supporting sourcing, quality control, and the movement of apparel merchandise worldwide.')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Our People',
        'title' => 'Meet the team',
        'description' => 'Behind every shipment is a team that knows the apparel market — coordinating sourcing, quality control, and logistics across our international network.',
        'image' => 'images/site/team-meeting.jpg',
        'imageAlt' => 'B.Fern Apparel team working together around a table in the office',
    ])

    @php($mdMessage = config('bfern.md_message'))

    {{-- Leadership message --}}
    <section class="border-b border-paper-200 bg-white py-20 lg:py-28">
        <div class="container-page grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5" data-reveal="left">
                <figure class="overflow-hidden rounded-3xl">
                    <img
                        src="{{ asset($mdMessage['photo']) }}"
                        alt="{{ $mdMessage['name'] }}, {{ $mdMessage['title'] }} of {{ config('bfern.name') }}"
                        class="aspect-4/5 w-full object-cover object-top"
                        loading="lazy"
                    >
                </figure>
            </div>

            <div class="lg:col-span-7" data-reveal="right">
                <p class="eyebrow text-navy-600">{{ $mdMessage['eyebrow'] }}</p>
                <h2 class="display mt-5 text-3xl leading-tight text-ink-950 sm:text-4xl">
                    {{ $mdMessage['heading'] }}
                </h2>

                <blockquote class="mt-6 border-l-4 border-navy-500 pl-6">
                    <div class="space-y-5 text-base leading-relaxed text-ink-800/90">
                        @foreach ($mdMessage['body'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <footer class="mt-7">
                        <p class="font-display text-lg font-semibold text-ink-950">{{ $mdMessage['name'] }}</p>
                        <p class="mt-1 text-sm font-semibold uppercase tracking-[0.16em] text-navy-600">{{ $mdMessage['title'] }}</p>
                    </footer>
                </blockquote>
            </div>
        </div>
    </section>

    <section class="bg-paper-50 py-20 lg:py-28">
        <div class="container-page">
            <div class="mb-12 max-w-2xl" data-reveal>
                <h2 class="display mt-5 text-3xl leading-tight text-ink-950 sm:text-4xl">
                    The people behind B.Fern Apparel
                </h2>
            </div>

            @if ($teamMembers->isEmpty())
                <div class="rounded-3xl border border-dashed border-paper-300 bg-white p-12 text-center" data-reveal>
                    <p class="font-display text-xl text-ink-950">Our team profiles are coming soon.</p>
                    <p class="mt-2 text-sm text-ink-800/70">Please check back shortly.</p>
                </div>
            @else
                <div class="grid auto-rows-fr gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($teamMembers as $member)
                        <div class="h-full" data-reveal>
                            <x-team-card :member="$member" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @include('partials.cta', [
        'title' => 'Work with our team',
        'description' => 'Talk to the people who handle apparel sourcing, liquidation, and authorized brand purchasing every day.',
    ])
@endsection
