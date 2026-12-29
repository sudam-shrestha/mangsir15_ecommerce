<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'category_id', 'name', 'slug', 'description', 'best_seller', 'fabric_details',
    'specifications', 'gender', 'price', 'discount_percentage',
    'meta_title', 'meta_keywords', 'meta_description',
])]
class Product extends Model
{
    protected function casts(): array
    {
        return [
            'best_seller' => 'boolean',
            'price' => 'decimal:2',
            'discount_percentage' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function productVarients(): HasMany
    {
        return $this->hasMany(ProductVarient::class);
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
