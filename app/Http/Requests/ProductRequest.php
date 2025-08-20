<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'product_category_id' => 'required|exists:product_categories,id',
            'product_sub_category_id' => 'required|exists:product_sub_categories,id',
            'name' => 'required|string|max:255',
            'product_id' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'has_variants' => 'nullable|boolean',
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