<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'product_id_variant',
        'model',
        'short_description',
        'long_description',
        'thumbnail',
        'product_images',
        'product_video',
        'price',
        'discount',
        'quantity',           
        'unit',   
        'tags'
    ];

    protected $casts = [
        'product_images' => 'array',
        'tags' => 'array',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Access parent product's category through the product relationship
    public function category()
    {
        return $this->product->category;
    }

    // Access parent product's subcategory through the product relationship
    public function subCategory()
    {
        return $this->product->subCategory;
    }
}