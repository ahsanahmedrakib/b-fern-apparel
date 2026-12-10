@php
    $product = $product ?? null;
    $highlightValue = old('highlights', implode("\n", $product?->highlights ?? []));
    $specValue = old('specs', collect($product?->specs ?? [])->map(fn ($spec) => $spec['label'].': '.$spec['value'])->implode("\n"));
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-semibold text-ink-900">
            Name <span class="text-red-600" aria-hidden="true">*</span>
        </label>
        <input type="text" name="name" id="name" value="{{ old('name', $product?->name) }}" class="field mt-2 @error('name') field-error @enderror" required>
        @error('name')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="slug" class="block text-sm font-semibold text-ink-900">Slug</label>
        <input type="text" name="slug" id="slug" value="{{ old('slug', $product?->slug) }}" class="field mt-2 @error('slug') field-error @enderror" placeholder="Generated from the name when empty">
        <p class="mt-2 text-xs text-ink-800/70">Used in the URL: /products/your-slug</p>
        @error('slug')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label for="heading" class="block text-sm font-semibold text-ink-900">
        Heading <span class="text-red-600" aria-hidden="true">*</span>
    </label>
    <input type="text" name="heading" id="heading" value="{{ old('heading', $product?->heading) }}" class="field mt-2 @error('heading') field-error @enderror" required>
    @error('heading')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="tagline" class="block text-sm font-semibold text-ink-900">
        Tagline <span class="text-red-600" aria-hidden="true">*</span>
    </label>
    <textarea name="tagline" id="tagline" rows="3" class="field mt-2 resize-y @error('tagline') field-error @enderror" required>{{ old('tagline', $product?->tagline) }}</textarea>
    @error('tagline')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="meta_description" class="block text-sm font-semibold text-ink-900">Meta description</label>
    <textarea name="meta_description" id="meta_description" rows="2" class="field mt-2 resize-y @error('meta_description') field-error @enderror">{{ old('meta_description', $product?->meta_description) }}</textarea>
    <p class="mt-2 text-xs text-ink-800/70">Shown in search results. Falls back to the tagline when empty.</p>
    @error('meta_description')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="overview_heading" class="block text-sm font-semibold text-ink-900">Overview heading</label>
    <input type="text" name="overview_heading" id="overview_heading" value="{{ old('overview_heading', $product?->overview_heading) }}" class="field mt-2 @error('overview_heading') field-error @enderror">
    @error('overview_heading')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description" class="block text-sm font-semibold text-ink-900">Description</label>
    <textarea name="description" id="description" rows="6" class="field mt-2 resize-y @error('description') field-error @enderror">{{ old('description', $product?->description) }}</textarea>
    <p class="mt-2 text-xs text-ink-800/70">Separate paragraphs with a blank line.</p>
    @error('description')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="space-y-5">
    <div>
        <label for="highlights" class="block text-sm font-semibold text-ink-900">Highlights</label>
        <textarea name="highlights" id="highlights" rows="5" class="field mt-2 resize-y @error('highlights') field-error @enderror">{{ $highlightValue }}</textarea>
        <p class="mt-2 text-xs text-ink-800/70">One highlight per line.</p>
        @error('highlights')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="specs" class="block text-sm font-semibold text-ink-900">Specs</label>
        <textarea name="specs" id="specs" rows="5" class="field mt-2 resize-y @error('specs') field-error @enderror">{{ $specValue }}</textarea>
        <p class="mt-2 text-xs text-ink-800/70">One per line, e.g. <span class="font-medium">Fabrics: Cotton, stretch</span></p>
        @error('specs')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="space-y-5">
    <div>
        <label for="sort_order" class="block text-sm font-semibold text-ink-900">Sort order</label>
        <input type="number" name="sort_order" id="sort_order" min="0" value="{{ old('sort_order', $product?->sort_order ?? 0) }}" class="field mt-2 @error('sort_order') field-error @enderror">
        <p class="mt-2 text-xs text-ink-800/70">Lower numbers appear first in the navigation.</p>
        @error('sort_order')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-end">
        <div class="pb-1">
            <input type="hidden" name="is_active" value="0">
            <label for="is_active" class="flex items-center gap-2 text-sm font-semibold text-ink-900">
                <input
                    type="checkbox"
                    name="is_active"
                    id="is_active"
                    value="1"
                    class="size-4 rounded border-paper-300 text-navy-700 focus:ring-navy-600"
                    @checked((bool) old('is_active', $product?->is_active ?? true))
                >
                Active on website
            </label>
            <p class="mt-2 text-xs text-ink-800/70">Inactive products are hidden from the site and navigation.</p>
            @error('is_active')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

@include('features.admin.products._cover', ['product' => $product])
