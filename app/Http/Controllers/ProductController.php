<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'subCategory'])
            ->latest()
            ->paginate(10);
        return view('admin.pages.products.index', compact('products'));
    }

    public function create()
    {
        $categories = ProductCategory::where('status', 'active')->get();
        $subcategories = ProductSubCategory::where('status', 'active')->get();
        return view('admin.pages.products.create', compact('categories', 'subcategories'));
    }

    public function store(ProductRequest $request)
    {
        $data = $request->validated();

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '-' . $thumbnail->getClientOriginalName();
            $thumbnail->move(public_path('uploads/products/thumbnails'), $thumbnailName);
            $data['thumbnail'] = 'uploads/products/thumbnails/' . $thumbnailName;
        }

        // Handle multiple product images
        $images = [];
        if ($request->hasFile('product_images')) {
            foreach ($request->file('product_images') as $image) {
                $filename = time() . '-' . $image->getClientOriginalName();
                $image->move(public_path('uploads/products/images'), $filename);
                $images[] = 'uploads/products/images/' . $filename;
            }
            $data['product_images'] = $images;
        }

        // Handle tags
        if ($request->has('tags')) {
            $data['tags'] = explode(',', $request->tags);
        }

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        // Load necessary relationships for the product
        $product->load([
            'category',
            'subCategory',
            'variants' => function ($query) {
                $query->latest();
            }
        ]);

        // Get related products from same category
        $relatedProducts = Product::where('product_category_id', $product->product_category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('admin.pages.products.show', compact('product', 'relatedProducts'));
    }

    public function edit(Product $product)
    {
        $categories = ProductCategory::where('status', 'active')->get();
        $subcategories = ProductSubCategory::where('status', 'active')->get();
        return view('admin.pages.products.edit', compact('product', 'categories', 'subcategories'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if ($product->thumbnail && file_exists(public_path($product->thumbnail))) {
                unlink(public_path($product->thumbnail));
            }

            $thumbnail = $request->file('thumbnail');
            $thumbnailName = time() . '-' . $thumbnail->getClientOriginalName();
            $thumbnail->move(public_path('uploads/products/thumbnails'), $thumbnailName);
            $data['thumbnail'] = 'uploads/products/thumbnails/' . $thumbnailName;
        }

        // Handle multiple product images
        if ($request->hasFile('product_images')) {
            // Delete old images if they exist
            if ($product->product_images) {
                foreach ($product->product_images as $image) {
                    if (file_exists(public_path($image))) {
                        unlink(public_path($image));
                    }
                }
            }

            $images = [];
            foreach ($request->file('product_images') as $image) {
                $filename = time() . '-' . $image->getClientOriginalName();
                $image->move(public_path('uploads/products/images'), $filename);
                $images[] = 'uploads/products/images/' . $filename;
            }
            $data['product_images'] = $images;
        }

        // Handle tags
        if ($request->has('tags')) {
            $data['tags'] = explode(',', $request->tags);
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        try {
            // Delete product images
            if ($product->thumbnail && file_exists(public_path($product->thumbnail))) {
                unlink(public_path($product->thumbnail));
            }

            if ($product->product_images) {
                foreach ($product->product_images as $image) {
                    if (file_exists(public_path($image))) {
                        unlink(public_path($image));
                    }
                }
            }

            $product->delete();
            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Product deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', 'Cannot delete product. It may have associated variants.');
        }
    }

    // Ajax method to get subcategories for a category
    public function getSubcategories(Request $request)
    {
        $subcategories = ProductSubCategory::where('product_category_id', $request->category_id)
            ->where('status', 'active')
            ->get();
        return response()->json($subcategories);
    }
}
