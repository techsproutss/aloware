@extends('layouts.app')

@section('title', '{{ $categoryName }} - Aloware | Premium Tri-Ply Stainless Steel Cookware')

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                <li class="breadcrumb-item active">{{ $categoryName }}</li>
            </ol>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="py-5 bg-primary-blue text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="mb-3">{{ $categoryName }}</h1>
                    <p class="lead mb-0">Explore our premium collection of {{ strtolower($categoryName) }} with tri-ply technology</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <i class="fas fa-utensils fa-4x text-gold"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="py-5">
        <div class="container">
            @if ($products->count() > 0)
                <div class="row mb-4">
                    <div class="col-12">
                        <p class="text-muted">Showing {{ $products->count() }} cookware products in {{ $categoryName }}</p>
                    </div>
                </div>

                <div class="row">
                    @foreach ($products as $product)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="product-card">
                                @if ($product->is_new ?? false)
                                    <div class="badge-new">New</div>
                                @endif

                                <div class="position-relative">
                                    <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}"
                                        style="height: 250px; object-fit: cover;">
                                    
                                    <!-- Tri-Ply Badge -->
                                    <span class="badge bg-success position-absolute top-0 start-0 m-3">
                                        <i class="fas fa-layer-group me-1"></i>Tri-Ply
                                    </span>
                                </div>

                                <div class="card-body">
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-utensils me-1"></i>{{ $categoryName }}
                                        </small>
                                    </div>

                                    <h5 class="card-title">{{ $product->name }}</h5>
                                    
                                    <!-- Product Features -->
                                    <div class="mb-3">
                                        <div class="row">
                                            <div class="col-6">
                                                <small class="text-success"><i class="fas fa-check me-1"></i>Induction Ready</small>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-success"><i class="fas fa-check me-1"></i>Dishwasher Safe</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="price">₹ {{ number_format($product->price_from) }} -
                                        {{ number_format($product->price_to) }} /
                                        {{ str_contains($product->moq, 'Set') ? 'Set' : 'Piece' }}</div>
                                    <div class="moq">{{ $product->moq }}</div>
                                    <div class="mb-2">
                                        <span class="business-type">Premium Cookware Manufacturer</span>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button class="btn btn-primary btn-sm flex-fill"
                                            onclick="showEnquiryModal({{ $product->id }}, '{{ $product->name }}', '₹ {{ number_format($product->price_from) }} - {{ number_format($product->price_to) }}')">
                                            Enquiry Now
                                        </button>
                                        <a href="{{ url('/products/' . $product->slug) }}"
                                            class="btn btn-outline-primary btn-sm">
                                            View More
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="row">
                    <div class="col-12">
                        <div class="no-results">
                            <i class="fas fa-utensils fa-4x text-muted mb-4"></i>
                            <h4>No Cookware Products Found</h4>
                            <p>We don't have any cookware products in this category yet. Please check back later or explore other
                                categories from our tri-ply collection.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left me-2"></i>View All Products
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Related Categories -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-title">
                <h2>Explore Other <span>Categories</span></h2>
                <p>Discover more from our premium tri-ply cookware collection</p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/classic-cookers.jpg') }}" alt="Classic Cookers">
                        <div class="card-body">
                            <h6>Classic Cookers</h6>
                            <p class="small text-muted mb-3">Traditional pressure cookers</p>
                            <a href="{{ route('products.category', 'classic-cookers') }}"
                                class="btn btn-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/contura-cookers.jpg') }}" alt="Contura Cookers">
                        <div class="card-body">
                            <h6>Contura Cookers</h6>
                            <p class="small text-muted mb-3">Advanced safety cookers</p>
                            <a href="{{ route('products.category', 'contura-cookers') }}"
                                class="btn btn-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/kadhai-collection.jpg') }}" alt="Kadhai Collection">
                        <div class="card-body">
                            <h6>Kadhai Collection</h6>
                            <p class="small text-muted mb-3">Tri-ply kadhai without lid</p>
                            <a href="{{ route('products.category', 'kadhai-collection') }}"
                                class="btn btn-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/fry-pans.jpg') }}" alt="Fry Pans">
                        <div class="card-body">
                            <h6>Fry Pans</h6>
                            <p class="small text-muted mb-3">Professional frying pans</p>
                            <a href="{{ route('products.category', 'fry-pans') }}"
                                class="btn btn-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/sauce-pans.jpg') }}" alt="Sauce Pans">
                        <div class="card-body">
                            <h6>Sauce Pans</h6>
                            <p class="small text-muted mb-3">Perfect for sauces and gravies</p>
                            <a href="{{ route('products.category', 'sauce-pans') }}"
                                class="btn btn-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/tope-collection.jpg') }}" alt="Tope Collection">
                        <div class="card-body">
                            <h6>Tope Collection</h6>
                            <p class="small text-muted mb-3">Multi-purpose cooking vessels</p>
                            <a href="{{ route('products.category', 'tope-collection') }}"
                                class="btn btn-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/tri-ply-cookware.jpg') }}" alt="Tri-Ply Cookware">
                        <div class="card-body">
                            <h6>Tri-Ply Cookware</h6>
                            <p class="small text-muted mb-3">3-layer construction cookware</p>
                            <a href="{{ route('products.category', 'tri-ply-cookware') }}"
                                class="btn btn-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/professional-sets.jpg') }}" alt="Professional Sets">
                        <div class="card-body">
                            <h6>Professional Sets</h6>
                            <p class="small text-muted mb-3">Complete cookware sets</p>
                            <a href="{{ route('products.category', 'professional-sets') }}"
                                class="btn btn-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enquiry Modal -->
    <div class="modal fade" id="enquiryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Get a Quick Quote</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('enquiries.quick') }}" method="POST" class="enquiry-form">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="enquiry_product_id" name="product_id">

                        <div class="mb-3">
                            <strong>Product: <span id="enquiry_product_name"></span></strong><br>
                            <small class="text-muted">Price: <span id="enquiry_price"></span></small>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="enquiry_quantity" class="form-label">Quantity</label>
                                <input type="number" class="form-control" id="enquiry_quantity" name="quantity"
                                    min="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="enquiry_unit" class="form-label">Measurement Units</label>
                                <select class="form-select" id="enquiry_unit" name="unit">
                                    <option value="Piece">Piece</option>
                                    <option value="Set">Set</option>
                                    <option value="Dozen">Dozen</option>
                                    <option value="Liter">Liter</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="enquiry_name" class="form-label">Name *</label>
                            <input type="text" class="form-control" id="enquiry_name" name="name" required>
                        </div>

                        <div class="mb-3">
                            <label for="enquiry_mobile" class="form-label">Mobile No. *</label>
                            <div class="input-group">
                                <span class="input-group-text">🇮🇳 +91</span>
                                <input type="tel" class="form-control" id="enquiry_mobile" name="mobile"
                                    pattern="[6-9][0-9]{9}" placeholder="Enter Mobile No." required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="enquiry_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="enquiry_email" name="email">
                        </div>

                        <div class="mb-3">
                            <label for="enquiry_requirements" class="form-label">Requirement Details</label>
                            <textarea class="form-control" id="enquiry_requirements" name="requirements" rows="3"
                                placeholder="Tell us about your cookware requirements..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-paper-plane me-2"></i>Send Enquiry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection