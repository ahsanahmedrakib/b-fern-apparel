@php
    $product = $product ?? null;
@endphp

<section class="rounded-2xl border border-paper-200 bg-white p-5" aria-labelledby="cover-title">
    <div>
        <h2 id="cover-title" class="font-display text-lg font-semibold text-ink-950">Cover image</h2>
        <p class="mt-1 text-sm text-ink-800/70">
            Used on product cards, the navigation strip, and the product page hero.
            @if ($product?->cover_image)
                Currently a custom cover.
            @elseif ($product)
                Currently using the first gallery image as the cover.
            @else
                Optional. Falls back to the first gallery image when empty.
            @endif
        </p>
    </div>

    <div class="mt-4 flex flex-wrap items-start gap-5">
        <div id="cover-preview" @class(['flex flex-wrap items-center gap-3', 'hidden' => ! $product])>
            @if ($product)
                <img src="{{ $product->heroImageUrl() }}" alt="" class="h-24 w-36 shrink-0 rounded-xl border border-paper-200 object-cover">
            @endif
        </div>

        <div class="min-w-0 flex-1 space-y-3">
            <div>
                <label for="cover" class="block text-sm font-semibold text-ink-900">
                    {{ $product?->cover_image ? 'Replace cover' : 'Upload cover' }}
                </label>
                <input
                    type="file"
                    name="cover"
                    id="cover"
                    accept="image/jpeg,image/png,image/webp"
                    data-image-preview="cover-preview"
                    class="mt-2 block w-full text-sm text-ink-800 file:mr-4 file:rounded-full file:border-0 file:bg-navy-700 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-paper-50 hover:file:bg-navy-600 @error('cover') field-error @enderror"
                >
                <p class="mt-2 text-xs text-ink-800/70">JPG, PNG, or WebP. Maximum 4 MB.</p>
                @error('cover')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @if ($product?->cover_image)
                <label for="remove_cover" class="flex items-center gap-2 text-sm font-medium text-ink-900">
                    <input
                        type="checkbox"
                        name="remove_cover"
                        id="remove_cover"
                        value="1"
                        class="size-4 rounded border-paper-300 text-navy-700 focus:ring-navy-600"
                        @checked(old('remove_cover'))
                    >
                    Remove cover and use the first gallery image
                </label>
            @endif
        </div>
    </div>
</section>
