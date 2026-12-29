<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['product_varient_id', 'name', 'stock'])]
class ProductSize extends Model
{
    protected function casts(): array
    {
        return [
            'stock' => 'integer',
        ];
    }

    public function productVarient(): BelongsTo
    {
        return $this->belongsTo(ProductVarient::class);
    }
}
