<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductSubCategoryController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProspectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Default Laravel route (you can remove this if not needed)
Route::get('/welcome', function () {
    return view('welcome');
});

// Dashboard route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Routes (Authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Product Categories
    Route::resource('categories', ProductCategoryController::class);
    
    // Product Sub Categories
    Route::resource('subcategories', ProductSubCategoryController::class);
    
    // Products
    Route::resource('products', ProductController::class);
    Route::get('get-subcategories', [ProductController::class, 'getSubcategories'])->name('get.subcategories');
    
    // Product Variants
    Route::resource('variants', ProductVariantController::class);
    
    // Prospects Management
    Route::resource('prospects', ProspectController::class);
    Route::post('/prospects/bulk-action', [ProspectController::class, 'bulkAction'])->name('prospects.bulk-action');
    Route::get('/prospects/export', [ProspectController::class, 'export'])->name('prospects.export');
    Route::patch('/prospects/{prospect}/status', [ProspectController::class, 'updateStatus'])->name('prospects.update-status');
    Route::post('/prospects/{prospect}/note', [ProspectController::class, 'addNote'])->name('prospects.add-note');
});

/*
|--------------------------------------------------------------------------
| Website Routes (Public)
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Product Routes
Route::get('/product/{id}', [HomeController::class, 'productDetail'])->name('product.detail');
Route::get('/variant/{id}', [HomeController::class, 'variantDetail'])->name('variant.detail');

// Products Listing
Route::get('/products', function() {
    $products = \App\Models\Product::with(['category', 'subCategory'])->paginate(12);
    return view('website.pages.products', compact('products'));
})->name('products.index');

// Products by Category
Route::get('/category/{category}/products', [HomeController::class, 'products'])->name('products.category');

// Product Search
Route::get('/products/search', function(\Illuminate\Http\Request $request) {
    $query = $request->get('q');
    $category = $request->get('category');
    $material = $request->get('material');
    
    $products = \App\Models\Product::with(['category', 'subCategory'])
        ->when($query, function($q) use ($query) {
            return $q->where('name', 'like', "%{$query}%")
                    ->orWhere('short_description', 'like', "%{$query}%")
                    ->orWhereJsonContains('tags', $query);
        })
        ->when($category, function($q) use ($category) {
            return $q->whereHas('category', function($cat) use ($category) {
                $cat->where('name', 'like', "%{$category}%");
            });
        })
        ->paginate(12);
    
    return view('website.pages.products', compact('products', 'query'));
})->name('products.search');

/*
|--------------------------------------------------------------------------
| Enquiry & Contact Routes (Public)
|--------------------------------------------------------------------------
*/

// Homepage Enquiry (Main route for homepage modal)
Route::post('/prospects/enquiry', [HomeController::class, 'storeProspect'])->name('home.storeProspect');

// General Contact/Prospect Routes
Route::post('/prospects/store', [ProspectController::class, 'storeFromWebsite'])->name('prospects.store');
Route::post('/contact/store', [ProspectController::class, 'storeFromWebsite'])->name('contact.store');


// Product-specific enquiry routes
Route::post('/enquiries/quick', [ProspectController::class, 'storeProductEnquiry'])->name('enquiries.quick');

/*
|--------------------------------------------------------------------------
| API Routes (AJAX Calls)
|--------------------------------------------------------------------------
*/
Route::prefix('api')->middleware('web')->group(function () {
    Route::post('/prospects/store', [ProspectController::class, 'storeFromWebsite']);
    Route::post('/prospects/product-enquiry', [ProspectController::class, 'storeProductEnquiry']);
    Route::post('/prospects/quick-enquiry', [ProspectController::class, 'quickEnquiry']);
    Route::post('/prospects/callback', [ProspectController::class, 'storeFromWebsite']);
});

/*
|--------------------------------------------------------------------------
| Static Pages (Public)
|--------------------------------------------------------------------------
*/

// About Page
Route::get('/about', function() {
    return view('website.pages.about');
})->name('about');

// Contact Page
Route::get('/contact', function () {
    return view('website.pages.contact');
})->name('contact');

/*
|--------------------------------------------------------------------------
| Optional Static Pages (Uncomment if needed)
|--------------------------------------------------------------------------
*/

// Route::get('/gallery', function() {
//     return view('website.pages.gallery');
// })->name('gallery');

// Route::get('/blog', function() {
//     return view('website.pages.blog');
// })->name('blog.index');

// Route::get('/wholesale', function() {
//     return view('website.pages.wholesale');
// })->name('wholesale');

// Route::get('/custom-manufacturing', function() {
//     return view('website.pages.custom-manufacturing');
// })->name('custom-manufacturing');

// Route::get('/export-services', function() {
//     return view('website.pages.export-services');
// })->name('export-services');

// Route::get('/privacy-policy', function() {
//     return view('website.pages.privacy-policy');
// })->name('privacy-policy');

// Route::get('/terms-conditions', function() {
//     return view('website.pages.terms-conditions');
// })->name('terms-conditions');

// Route::get('/faq', function() {
//     return view('website.pages.faq');
// })->name('faq');

// Route::get('/sitemap', function() {
//     return view('website.pages.sitemap');
// })->name('sitemap');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';