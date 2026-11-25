<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'images' => 'array',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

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
