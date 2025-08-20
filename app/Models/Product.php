<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'product_category_id', 'product_sub_category_id', 'name',
        'product_id', 'model', 'short_description', 'has_variants',
        'thumbnail', 'quantity', 'unit', 'product_images',
        'product_video', 'long_description', 'price', 'discount', 'tags'
    ];

    protected $casts = [
        'has_variants' => 'boolean',
        'product_images' => 'array',
        'tags' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(ProductSubCategory::class, 'product_sub_category_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }
}
