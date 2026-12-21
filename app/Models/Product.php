<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name',
        'short_description',
        'description',
        'price',
        'sale_price',
        'image_url',
        'images',
        'stock',
        'is_active',
        'category_id',
    ];

    protected static function booted(): void
    {
        static::saving(function (Product $product): void {
            // Slug thakle ar name change na hole kichu korar dorkar nai
            if ($product->exists && filled($product->slug) && ! $product->isDirty('name')) {
                return;
            }

            $product->slug = $product->uniqueSlug($product->name);
        });
    }
    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'images' => 'array',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    private function uniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name) ?: 'product';

        if (ctype_digit($baseSlug)) {
            $baseSlug = 'product-'.$baseSlug;
        }

        $slug = $baseSlug;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($this->exists, fn ($query) => $query->whereKeyNot($this->getKey()))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        return $slug;
    }

    /**
     * @return list<string>
     */
    public function imageGallery(): array
    {
        return array_values(array_unique(array_filter([
            $this->image_url,
            ...($this->images ?? []),
        ])));
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getCurrentPriceAttribute(): float
    {
        if (
            $this->sale_price !== null &&
            (float) $this->sale_price > 0 &&
            (float) $this->sale_price < (float) $this->price
        ) {
            return (float) $this->sale_price;
        }

        return (float) $this->price;
    }

    public function getDiscountPercentageAttribute(): int
    {
        if ($this->current_price >= (float) $this->price) {
            return 0;
        }

        return (int) round(
            (($this->price - $this->current_price) / $this->price) * 100
        );
    }

    public function getHasDiscountAttribute(): bool
    {
        return $this->current_price < (float) $this->price;
    }
}
