<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductCategory;
use App\Models\Prospect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class HomeController extends Controller
{
    public function index()
    {
        // Get categories with product count for featured section
        $categories = ProductCategory::withCount('products')
            ->where('status', true)
            ->take(6)
            ->get();

        // Get featured products for hero carousel (products with high views)
        $heroProducts = Product::with(['category', 'subCategory'])
            ->orderBy('views', 'desc')
            ->take(6)
            ->get();

        // Get latest products for main grid
        $featuredProducts = Product::with(['category', 'subCategory'])
            ->latest()
            ->take(6)
            ->get();

        // Get products with variants for hero carousel alternatives
        $variantProducts = ProductVariant::with(['product.category', 'product.subCategory'])
            ->latest()
            ->take(4)
            ->get();

        // Get category-wise product counts for stats
        $totalProducts = Product::count();
        $totalCategories = ProductCategory::where('status', true)->count();
        $totalVariants = ProductVariant::count();
        $totalProspects = Prospect::count();

        // Get random products for main grid display
        $gridProducts = Product::with(['category', 'subCategory'])
            ->inRandomOrder()
            ->take(6)
            ->get();

        return view('website.pages.homepage', compact(
            'categories', 
            'featuredProducts', 
            'heroProducts',
            'variantProducts',
            'totalProducts',
            'totalCategories', 
            'totalVariants',
            'totalProspects',
            'gridProducts'
        ));
    }

    // Add prospect handling
    public function storeProspect(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20', 
            'email' => 'required|email|max:255', 
            'company' => 'nullable|string|max:255',
            'message' => 'nullable|string',
            'product_id' => 'nullable|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
            'unit' => 'nullable|string|max:50',
            'newsletter_subscription' => 'nullable|boolean'
        ], [
            'phone.required' => 'Phone number is required',
            'email.required' => 'Email address is required',
            'name.required' => 'Full name is required'
        ]);

        try {
            // Get product details if product_id is provided
            $productName = null;
            $subject = 'General Enquiry';
            
            if ($validated['product_id']) {
                $product = Product::find($validated['product_id']);
                if ($product) {
                    $productName = $product->name;
                    $subject = "Product Enquiry: {$product->name}";
                }
            }

            // Create prospect with your existing fields
            $prospect = Prospect::create([
                'name' => $validated['name'],
                'phone' => $validated['phone'], // Store as-is, no cleaning
                'email' => $validated['email'],
                'company' => $validated['company'],
                'message' => $validated['message'],
                'product_id' => $validated['product_id'],
                'product_name' => $productName,
                'quantity' => $validated['quantity'],
                'unit' => $validated['unit'] ?? 'Piece',
                'subject' => $subject,
                'status' => 'new',
                'priority' => $validated['product_id'] ? 'high' : 'medium',
                'source' => $validated['product_id'] ? 'product_enquiry' : 'website_contact',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'newsletter_subscription' => $request->boolean('newsletter_subscription', false)
            ]);

            // Log the prospect creation
            Log::info('New prospect created from website', [
                'prospect_id' => $prospect->id,
                'name' => $prospect->name,
                'source' => $prospect->source,
                'product_id' => $prospect->product_id
            ]);

            // Return JSON response for AJAX requests
            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Thank you for your enquiry! We will contact you within 2 hours.',
                    'prospect_id' => $prospect->id
                ]);
            }

            // Regular form submission redirect
            return redirect()->back()->with('success', 'Thank you for your interest. We will contact you soon!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please check your input and try again.',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return back()->withErrors($e->errors())->withInput();

        } catch (\Exception $e) {
            Log::error('Error creating prospect: ' . $e->getMessage(), [
                'request_data' => $request->all(),
                'exception' => $e
            ]);

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again or contact us directly.'
                ], 500);
            }

            return back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }

    // Add quick enquiry handler
    public function quickEnquiry(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit' => 'required|string',
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'requirements' => 'nullable|string',
        ]);

        // Get product details if product_id is provided
        $productName = 'General Enquiry';
        if ($validated['product_id']) {
            $product = Product::find($validated['product_id']);
            $productName = $product ? $product->name : 'General Enquiry';
        }

        // Create prospect entry
        $message = "Product: {$productName}\n";
        $message .= "Quantity: {$validated['quantity']} {$validated['unit']}\n";
        if ($validated['requirements']) {
            $message .= "Requirements: {$validated['requirements']}\n";
        }

        Prospect::create([
            'name' => $validated['name'],
            'phone' => $validated['mobile'],
            'email' => $validated['email'],
            'message' => $message
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your enquiry has been submitted successfully. We will contact you soon!'
        ]);
    }

    public function productDetail($id)
    {
        $product = Product::with(['category', 'subCategory'])
            ->findOrFail($id);

        // Increment views
        $product->increment('views');

        // If product has variants, use them as related products
        if ($product->has_variants) {
            $relatedProducts = ProductVariant::where('product_id', $product->id)
                ->with('product.category', 'product.subCategory')
                ->take(4)
                ->get();
        } else {
            // Otherwise show products from same category
            $relatedProducts = Product::where('product_category_id', $product->product_category_id)
                ->where('id', '!=', $product->id)
                ->take(4)
                ->get();
        }

        return view('website.pages.product-show', compact('product', 'relatedProducts'));
    }

    public function variantDetail($id)
    {
        $variant = ProductVariant::with(['product.category', 'product.subCategory'])
            ->findOrFail($id);

        // Get other variants of the same product
        $relatedVariants = ProductVariant::where('product_id', $variant->product_id)
            ->where('id', '!=', $variant->id)
            ->take(4)
            ->get();

        return view('website.pages.variant-detail', compact('variant', 'relatedVariants'));
    }

    public function products(ProductCategory $category)
    {
        $products = $category->products()
            ->with(['category', 'subCategory'])
            ->paginate(12);

        return view('website.pages.products', compact('category', 'products'));
    }
}
