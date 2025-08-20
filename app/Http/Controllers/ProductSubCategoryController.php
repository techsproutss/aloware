<?php

namespace App\Http\Controllers;

use App\Models\ProductSubCategory;
use App\Models\ProductCategory;
use App\Http\Requests\ProductSubCategoryRequest;
use Illuminate\Http\Request;

class ProductSubCategoryController extends Controller
{
    public function index()
    {
        $subcategories = ProductSubCategory::with('category')->latest()->paginate(10);
        return view('admin.pages.subcategories.index', compact('subcategories'));
    }

    public function create()
    {
        $categories = ProductCategory::where('status', 'active')->get();
        return view('admin.pages.subcategories.create', compact('categories'));
    }

    public function store(ProductSubCategoryRequest $request)
    {
        ProductSubCategory::create($request->validated());
        
        return redirect()
            ->route('admin.subcategories.index')
            ->with('success', 'Sub Category created successfully.');
    }

    public function edit(ProductSubCategory $subcategory)
    {
        $categories = ProductCategory::where('status', 'active')->get();
        return view('admin.pages.subcategories.edit', compact('subcategory', 'categories'));
    }

    public function update(ProductSubCategoryRequest $request, ProductSubCategory $subcategory)
    {
        $subcategory->update($request->validated());
        
        return redirect()
            ->route('admin.subcategories.index')
            ->with('success', 'Sub Category updated successfully.');
    }

    public function destroy(ProductSubCategory $subcategory)
    {
        try {
            $subcategory->delete();
            return redirect()
                ->route('admin.subcategories.index')
                ->with('success', 'Sub Category deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.subcategories.index')
                ->with('error', 'Cannot delete sub category. It may have associated products.');
        }
    }
}