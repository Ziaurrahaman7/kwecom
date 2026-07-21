<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'old_price',
        'sku',
        'stock',
        'rating',
        'reviews_count',
        'badge',
        'image',
        'image_hover',
        'gallery',
        'colors',
        'sizes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'colors' => 'array',
            'sizes' => 'array',
            'is_active' => 'boolean',
            'rating' => 'decimal:1',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return self::resolveUrl($this->image);
    }

    public function getImageHoverUrlAttribute(): ?string
    {
        return self::resolveUrl($this->image_hover);
    }

    public function getGalleryUrlsAttribute(): array
    {
        return collect($this->gallery ?? [])
            ->map(fn ($path) => self::resolveUrl($path))
            ->filter()
            ->values()
            ->all();
    }

    public static function resolveUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
