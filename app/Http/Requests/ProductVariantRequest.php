<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductVariantRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'product_id' => 'required|exists:products,id',
            'name' => 'nullable|string|max:255',
            'product_id_variant' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'quantity' => 'nullable|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'product_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'product_video' => 'nullable|url',
            'long_description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tags' => 'nullable|string',
        ];
    }
}