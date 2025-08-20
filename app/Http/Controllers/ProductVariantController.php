<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Http\Requests\ProductVariantRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductVariantController extends Controller
{
    public function index()
    {
        $variants = ProductVariant::with('product')->latest()->paginate(10);
        return view('admin.pages.variants.index', compact('variants'));
    }

    public function create()
    {
        $products = Product::where('has_variants', true)->get();
        return view('admin.pages.variants.create', compact('products'));
    }

    public function store(ProductVariantRequest $request)
    {
        $data = $request->validated();

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '-' . $thumbnail->getClientOriginalName();
            $thumbnail->move(public_path('uploads/variants/thumbnails'), $thumbnailName);
            $data['thumbnail'] = 'uploads/variants/thumbnails/' . $thumbnailName;
        }

        // Handle multiple product images
        $images = [];
        if ($request->hasFile('product_images')) {
            foreach ($request->file('product_images') as $image) {
                $filename = time() . '-' . $image->getClientOriginalName();
                $image->move(public_path('uploads/variants/images'), $filename);
                $images[] = 'uploads/variants/images/' . $filename;
            }
            $data['product_images'] = $images;
        }

        // Handle tags
        if ($request->has('tags')) {
            $data['tags'] = explode(',', $request->tags);
        }

        ProductVariant::create($data);

        return redirect()
            ->route('admin.variants.index')
            ->with('success', 'Product Variant created successfully.');
    }

    public function show(ProductVariant $variant)
    {
        // Load the parent product with its relationships
        $variant->load([
            'product',
            'product.category',
            'product.subCategory'
        ]);

        // Get other variants of the same product
        $otherVariants = ProductVariant::where('product_id', $variant->product_id)
            ->where('id', '!=', $variant->id)
            ->get();

        return view('admin.pages.variants.show', compact('variant', 'otherVariants'));
    }


    public function edit(ProductVariant $variant)
    {
        $products = Product::where('has_variants', true)->get();
        return view('admin.pages.variants.edit', compact('variant', 'products'));
    }

    public function update(ProductVariantRequest $request, ProductVariant $variant)
    {
        $data = $request->validated();

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if ($variant->thumbnail && file_exists(public_path($variant->thumbnail))) {
                unlink(public_path($variant->thumbnail));
            }

            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '-' . $thumbnail->getClientOriginalName();
            $thumbnail->move(public_path('uploads/variants/thumbnails'), $thumbnailName);
            $data['thumbnail'] = 'uploads/variants/thumbnails/' . $thumbnailName;
        }

        // Handle multiple product images
        if ($request->hasFile('product_images')) {
            // Delete old images if they exist
            if ($variant->product_images) {
                foreach ($variant->product_images as $image) {
                    if (file_exists(public_path($image))) {
                        unlink(public_path($image));
                    }
                }
            }

            $images = [];
            foreach ($request->file('product_images') as $image) {
                $filename = time() . '-' . $image->getClientOriginalName();
                $image->move(public_path('uploads/variants/images'), $filename);
                $images[] = 'uploads/variants/images/' . $filename;
            }
            $data['product_images'] = $images;
        }

        // Handle tags
        if ($request->has('tags')) {
            $data['tags'] = explode(',', $request->tags);
        }

        $variant->update($data);

        return redirect()
            ->route('admin.variants.index')
            ->with('success', 'Product Variant updated successfully.');
    }

    public function destroy(ProductVariant $variant)
    {
        try {
            // Delete variant images
            if ($variant->thumbnail && file_exists(public_path($variant->thumbnail))) {
                unlink(public_path($variant->thumbnail));
            }

            if ($variant->product_images) {
                foreach ($variant->product_images as $image) {
                    if (file_exists(public_path($image))) {
                        unlink(public_path($image));
                    }
                }
            }

            $variant->delete();
            return redirect()
                ->route('admin.variants.index')
                ->with('success', 'Product Variant deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.variants.index')
                ->with('error', 'Cannot delete product variant.');
        }
    }
}
