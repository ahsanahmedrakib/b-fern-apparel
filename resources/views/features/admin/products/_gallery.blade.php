<section class="rounded-2xl border border-paper-200 bg-paper-50 p-6 lg:p-8" aria-labelledby="gallery-title">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 id="gallery-title" class="font-display text-xl font-semibold text-ink-950">Gallery</h2>
            <p class="mt-1 text-sm text-ink-800/70">
                {{ $product->images->count() }} {{ Str::plural('image', $product->images->count()) }} for {{ $product->name }}. The first image is used as the cover.
            </p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data" class="mt-6 rounded-xl border border-paper-200 bg-white p-5">
        @csrf

        <div class="space-y-4">
            <div>
                <label for="gallery-images" class="block text-sm font-semibold text-ink-900">
                    Images <span class="text-red-600" aria-hidden="true">*</span>
                </label>
                <input
                    type="file"
                    name="images[]"
                    id="gallery-images"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                    required
                    data-image-preview="gallery-preview"
                    data-preview-class="aspect-4/3 w-full rounded-lg border border-paper-200 object-cover"
                    class="mt-2 block w-full text-sm text-ink-800 file:mr-4 file:rounded-full file:border-0 file:bg-navy-700 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-paper-50 hover:file:bg-navy-600 @error('images') field-error @enderror @error('images.*') field-error @enderror"
                >
                <p class="mt-2 text-xs text-ink-800/70">JPG, PNG, or WebP, up to 4 MB each. Select several at once.</p>
                @error('images')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('images.*')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="gallery-alt" class="block text-sm font-semibold text-ink-900">Alt text</label>
                <input type="text" name="alt" id="gallery-alt" value="{{ old('alt') }}" class="field mt-2 @error('alt') field-error @enderror" placeholder="Defaults to the product name">
                <p class="mt-2 text-xs text-ink-800/70">Applied to every image in this upload. Describe what the photo shows.</p>
                @error('alt')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div id="gallery-preview" class="mt-4 hidden grid grid-cols-2 gap-3 sm:grid-cols-3"></div>

        <button type="submit" class="btn btn-primary mt-5 px-5 py-2.5 text-sm">Upload images</button>
    </form>

    @if ($product->images->isNotEmpty())
        <ul class="mt-6 grid grid-cols-2 gap-4">
            @foreach ($product->images as $image)
                <li class="group overflow-hidden rounded-xl border border-paper-200 bg-white">
                    <img src="{{ $image->url() }}" alt="{{ $image->alt ?: $product->name }}" class="aspect-4/3 w-full object-cover" loading="lazy">

                    <div class="flex items-center justify-between gap-3 p-3">
                        <p class="min-w-0 text-xs text-ink-800/70">
                            <span class="block truncate">{{ $image->alt ?: 'No alt text' }}</span>
                            @if ($loop->first)
                                <span class="mt-1 inline-block rounded-full bg-navy-600/15 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-navy-700">Cover</span>
                            @endif
                        </p>

                        <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" onsubmit="return confirm('Remove this image from the gallery?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-red-200 px-2.5 py-1 text-xs font-medium text-red-700 transition hover:bg-red-50">
                                Delete
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p class="mt-6 rounded-xl border border-dashed border-paper-300 bg-white p-8 text-center text-sm text-ink-800/70">
            No gallery images yet. Upload the first ones above.
        </p>
    @endif
</section>
