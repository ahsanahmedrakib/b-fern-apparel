<div
    id="background-music"
    data-duration="312"
    data-src="{{ asset('fly-me.mp3') }}"
    class="pointer-events-none fixed inset-x-0 bottom-0 z-40 hidden justify-end p-4 sm:p-6"
>
    <button
        type="button"
        data-music-toggle
        aria-pressed="false"
        aria-label="Play background music"
        title="Background music"
        class="pointer-events-auto inline-flex items-center gap-2 rounded-full border-2 border-navy-700 bg-white px-4 py-2.5 text-navy-700 shadow-lg shadow-ink-950/20 backdrop-blur transition hover:bg-paper-100"
    >
        <svg data-music-icon="on" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5 6 9H3v6h3l5 4V5Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 8.5a5 5 0 0 1 0 7M18.5 5.5a9 9 0 0 1 0 13" />
        </svg>
        <svg data-music-icon="off" class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5 6 9H3v6h3l5 4V5Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="m16 9 5 6m0-6-5 6" />
        </svg>
        <span data-music-label class="text-xs font-semibold tracking-wide">Mute</span>
    </button>
</div>
