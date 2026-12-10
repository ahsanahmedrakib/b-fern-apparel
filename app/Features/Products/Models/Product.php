<?php

namespace App\Features\Products\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

#[UseFactory(ProductFactory::class)]
class Product extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'heading',
        'tagline',
        'meta_description',
        'overview_heading',
        'description',
        'highlights',
        'specs',
        'cover_image',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'specs' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return HasMany<ProductImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return list<string>
     */
    public function descriptionParagraphs(): array
    {
        $paragraphs = preg_split('/\R{2,}/', trim((string) $this->description)) ?: [];

        return array_values(array_filter(array_map('trim', $paragraphs)));
    }

    public function heroImage(): ?ProductImage
    {
        return $this->images->first();
    }

    public function coverImageUrl(): ?string
    {
        return $this->cover_image ? asset($this->cover_image) : null;
    }

    public function heroImageUrl(): string
    {
        return $this->coverImageUrl()
            ?? $this->heroImage()?->url()
            ?? asset('images/site/clothing-racks.jpg');
    }

    public function heroImageAlt(): string
    {
        if ($this->cover_image) {
            return $this->name;
        }

        return $this->heroImage()?->alt ?: $this->name;
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    /**
     * @return Collection<int, string>
     */
    public static function highlightLines(?string $value): Collection
    {
        return collect(preg_split('/\R/', (string) $value) ?: [])
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->values();
    }

    /**
     * @return list<array{label: string, value: string}>
     */
    public static function parseSpecs(?string $value): array
    {
        return static::highlightLines($value)
            ->map(function (string $line): ?array {
                [$label, $spec] = array_pad(preg_split('/\s*[:|-]\s*/', $line, 2) ?: [], 2, null);

                if (! $label || ! $spec) {
                    return null;
                }

                return ['label' => trim($label), 'value' => trim($spec)];
            })
            ->filter()
            ->values()
            ->all();
    }
}
