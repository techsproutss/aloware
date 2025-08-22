@extends('layouts.app')

@section('title', 'Aloware - Premium Stainless Steel Cookware from India to World')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/website/css/homepage.css') }}">
@endpush

@section('content')
    <!-- Hero Banner with Bootstrap Carousel -->
    <section class="hero-banner">
        <div class="container-fluid">
            <div class="hero-carousel-container">
                <div id="heroCategoryCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                    <div class="carousel-inner">
                        @php
                            // Updated categories based on Aloware product catalogue
                            $heroCategoriesDisplay = $categories ?? collect();
                            if ($heroCategoriesDisplay->isEmpty()) {
                                $heroCategoriesDisplay = collect([
                                    (object) [
                                        'id' => 1,
                                        'name' => 'Classic Cookers',
                                        'description' => 'Traditional pressure cookers for daily cooking',
                                        'image' => '',
                                        'products_count' => 2,
                                        'slug' => 'classic-cookers',
                                    ],
                                    (object) [
                                        'id' => 2,
                                        'name' => 'Contura Cookers',
                                        'description' => 'Advanced pressure cookers with safety features',
                                        'image' => '',
                                        'products_count' => 2,
                                        'slug' => 'contura-cookers',
                                    ],
                                    (object) [
                                        'id' => 3,
                                        'name' => 'Kadhai Collection',
                                        'description' => 'Tri-ply stainless steel kadhai without lid',
                                        'image' => '',
                                        'products_count' => 5,
                                        'slug' => 'kadhai-collection',
                                    ],
                                    (object) [
                                        'id' => 4,
                                        'name' => 'Fry Pans',
                                        'description' => 'Premium non-stick frying pans',
                                        'image' => '',
                                        'products_count' => 3,
                                        'slug' => 'fry-pans',
                                    ],
                                    (object) [
                                        'id' => 5,
                                        'name' => 'Sauce Pans',
                                        'description' => 'Perfect for making sauces and gravies',
                                        'image' => '',
                                        'products_count' => 3,
                                        'slug' => 'sauce-pans',
                                    ],
                                    (object) [
                                        'id' => 6,
                                        'name' => 'Tope Collection',
                                        'description' => 'Multi-purpose cooking vessels',
                                        'image' => '',
                                        'products_count' => 5,
                                        'slug' => 'tope-collection',
                                    ],
                                    (object) [
                                        'id' => 7,
                                        'name' => 'Tri-Ply Cookware',
                                        'description' => '3-layer construction for even heating',
                                        'image' => '',
                                        'products_count' => 15,
                                        'slug' => 'tri-ply-cookware',
                                    ],
                                    (object) [
                                        'id' => 8,
                                        'name' => 'Professional Sets',
                                        'description' => 'Complete cookware sets for modern kitchens',
                                        'image' => '',
                                        'products_count' => 8,
                                        'slug' => 'professional-sets',
                                    ],
                                ]);
                            }
                        @endphp

                        {{-- Create slides for ALL categories individually --}}
                        @foreach ($heroCategoriesDisplay as $index => $category)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                {{-- Desktop View: Show current category + next 2 categories --}}
                                <div class="hero-slide-content d-none d-md-flex">
                                    @for ($i = 0; $i < 3; $i++)
                                        @php
                                            $currentCategory = $heroCategoriesDisplay->get(
                                                ($index + $i) % $heroCategoriesDisplay->count(),
                                            );
                                        @endphp
                                        @if ($currentCategory)
                                            <div class="hero-category-card">
                                                @if (isset($currentCategory->image) && $currentCategory->image && file_exists(public_path($currentCategory->image)))
                                                    <img src="{{ asset($currentCategory->image) }}"
                                                        alt="{{ $currentCategory->name }}" loading="lazy">
                                                @else
                                                    <div class="placeholder-image category-placeholder">
                                                        <div>
                                                            <i class="fas fa-utensils"></i>
                                                            <div>{{ Str::limit($currentCategory->name, 15) }}</div>
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="category-info">
                                                    <h5>{{ $currentCategory->name }}</h5>
                                                    @if (isset($currentCategory->description))
                                                        <p class="category-description">
                                                            {{ Str::limit($currentCategory->description, 40) }}</p>
                                                    @endif
                                                    @if (isset($currentCategory->products_count))
                                                        <div class="product-count">
                                                            <i class="fas fa-box me-1"></i>
                                                            {{ $currentCategory->products_count }} Products
                                                        </div>
                                                    @endif
                                                    <a href="{{ route('products.category', $currentCategory->slug ?? $currentCategory->id) }}"
                                                        class="btn btn-warning btn-sm mt-2">
                                                        <i class="fas fa-arrow-right me-1"></i>
                                                        Explore Category
                                                    </a>
                                                </div>
                                            </div>
                                        @endif
                                    @endfor
                                </div>

                                {{-- Mobile View: Show only current category --}}
                                <div class="hero-slide-content d-md-none justify-content-center">
                                    <div class="hero-category-card mobile-single">
                                        @if (isset($category->image) && $category->image && file_exists(public_path($category->image)))
                                            <img src="{{ asset($category->image) }}" alt="{{ $category->name }}"
                                                loading="lazy">
                                        @else
                                            <div class="placeholder-image category-placeholder">
                                                <div>
                                                    <i class="fas fa-utensils"></i>
                                                    <div>{{ Str::limit($category->name, 15) }}</div>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="category-info">
                                            <h5>{{ $category->name }}</h5>
                                            @if (isset($category->description))
                                                <p class="category-description">
                                                    {{ Str::limit($category->description, 50) }}</p>
                                            @endif
                                            @if (isset($category->products_count))
                                                <div class="product-count mb-2">
                                                    <i class="fas fa-box me-1"></i>
                                                    {{ $category->products_count }} Products
                                                </div>
                                            @endif
                                            <a href="{{ route('products.category', $category->slug ?? $category->id) }}"
                                                class="btn btn-warning btn-sm mt-2">
                                                <i class="fas fa-arrow-right me-1"></i>
                                                Explore Category
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Navigation Controls --}}
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCategoryCarousel"
                        data-bs-slide="prev">
                        <div class="hero-nav-arrow">
                            <i class="fas fa-chevron-left"></i>
                        </div>
                        <span class="visually-hidden">Previous</span>
                    </button>

                    <button class="carousel-control-next" type="button" data-bs-target="#heroCategoryCarousel"
                        data-bs-slide="next">
                        <div class="hero-nav-arrow">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                        <span class="visually-hidden">Next</span>
                    </button>

                    {{-- Carousel Indicators --}}
                    <div class="carousel-indicators">
                        @foreach ($heroCategoriesDisplay as $indicatorIndex => $category)
                            <button type="button" data-bs-target="#heroCategoryCarousel"
                                data-bs-slide-to="{{ $indicatorIndex }}"
                                class="{{ $indicatorIndex === 0 ? 'active' : '' }}"
                                aria-current="{{ $indicatorIndex === 0 ? 'true' : 'false' }}"
                                aria-label="Slide {{ $indicatorIndex + 1 }}"></button>
                        @endforeach
                    </div>
                </div>

                {{-- Mobile Touch Hint --}}
                <div class="d-md-none text-center mt-3">
                    <small class="text-white-50">
                        <i class="fas fa-hand-point-left me-1"></i>
                        Swipe to explore categories ({{ $heroCategoriesDisplay->count() }} categories)
                        <i class="fas fa-hand-point-right ms-1"></i>
                    </small>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Product Grid -->
    <section class="product-grid-section">
        <div class="container">
            <div class="section-title">
                <h2>Our <span>Products</span></h2>
                <p>Discover our extensive collection of premium tri-ply stainless steel cookware</p>
            </div>

            <div class="product-grid">
                @forelse($gridProducts as $product)
                    <div class="product-item">
                        <div class="product-image-container">
                            @if ($product->thumbnail && file_exists(public_path($product->thumbnail)))
                                <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}" loading="lazy">
                            @else
                                <div class="placeholder-image" style="width: 100%; height: 100%;">
                                    <div>
                                        <i class="fas fa-utensils"></i>
                                        <div style="font-size: 10px;">{{ Str::limit($product->name, 15) }}</div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="product-content">
                            <h5 class="product-title">{{ $product->name }}</h5>
                            @if ($product->price)
                                <div class="product-price">₹ {{ number_format($product->price, 0) }}
                                    @if ($product->discount > 0)
                                        <small class="text-muted text-decoration-line-through ms-2">
                                            ₹ {{ number_format($product->price / (1 - $product->discount / 100), 0) }}
                                        </small>
                                    @endif
                                </div>
                            @endif
                            <div class="product-actions">
                                <button class="btn-enquiry"
                                    onclick="showEnquiryModal({{ $product->id }}, '{{ addslashes($product->name) }}', '₹ {{ number_format($product->price ?? 0, 0) }}')">Enquiry
                                    Now</button>
                                <a href="{{ route('product.detail', $product->id) }}" class="btn-view">View More</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Default products based on Aloware catalogue -->
                    @php
                        $defaultProducts = [
                            ['name' => 'Classic Cooker Prime 3LT', 'price' => 2500, 'icon' => 'fas fa-utensils', 'capacity' => '3 Liter', 'serves' => '2-3'],
                            ['name' => 'Contura Cooker Grand 5LT', 'price' => 3500, 'icon' => 'fas fa-utensils', 'capacity' => '5 Liter', 'serves' => '3-4'],
                            ['name' => 'Kadhai Tester 22cm', 'price' => 1800, 'icon' => 'fas fa-circle', 'capacity' => '22cm', 'serves' => '1-2'],
                            ['name' => 'Fry Pan Prime 22cm', 'price' => 1500, 'icon' => 'fas fa-circle', 'capacity' => '22cm', 'serves' => '2-4'],
                            ['name' => 'Sauce Pan Prime 18cm', 'price' => 1200, 'icon' => 'fas fa-utensils', 'capacity' => '18cm', 'serves' => '3-4'],
                            ['name' => 'Tope Feast 24cm', 'price' => 2200, 'icon' => 'fas fa-utensils', 'capacity' => '24cm', 'serves' => '4-5'],
                        ];
                    @endphp

                    @foreach ($defaultProducts as $index => $defaultProduct)
                        <div class="product-item">
                            <div class="product-image-container">
                                <div class="placeholder-image" style="width: 100%; height: 100%;">
                                    <div>
                                        <i class="{{ $defaultProduct['icon'] }}"></i>
                                        <div style="font-size: 10px;">{{ $defaultProduct['name'] }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="product-content">
                                <h5 class="product-title">{{ $defaultProduct['name'] }}</h5>
                                <div class="product-specs">
                                    <small class="text-muted">{{ $defaultProduct['capacity'] }} | Serves {{ $defaultProduct['serves'] }}</small>
                                </div>
                                <div class="product-price">₹ {{ number_format($defaultProduct['price'], 0) }}</div>
                                <div class="product-actions">
                                    <button class="btn-enquiry"
                                        onclick="showEnquiryModal({{ $index + 1 }}, '{{ addslashes($defaultProduct['name']) }}', '₹ {{ number_format($defaultProduct['price'], 0) }}')">Enquiry
                                        Now</button>
                                    <a href="#" class="btn-view">View More</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-th-large me-2"></i>View All Products
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Categories Section -->
    <section class="featured-section">
        <div class="container">
            <div class="section-title">
                <h2>Product <span>Categories</span></h2>
                <p>Explore our diverse range of premium tri-ply stainless steel cookware categories</p>
            </div>

            <div class="featured-grid">
                @forelse($categories as $category)
                    <div class="featured-card">
                        @if ($category->image && file_exists(public_path($category->image)))
                            <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" loading="lazy">
                        @else
                            <div class="placeholder-image"
                                style="width: 100px; height: 100px; border-radius: 50%; margin: 0 auto 20px;">
                                <div style="font-size: 12px;">
                                    <i class="fas fa-utensils"></i>
                                    <div>{{ Str::limit($category->name, 10) }}</div>
                                </div>
                            </div>
                        @endif
                        <h5>{{ $category->name }}</h5>
                        <p>{{ $category->description }}</p>
                        <div class="mb-3">
                            <small class="text-muted">{{ $category->products_count }} Products Available</small>
                        </div>
                        <a href="{{ route('products.category', $category->id) }}" class="btn btn-warning">Explore
                            Collection</a>
                    </div>
                @empty
                    <!-- Updated default categories based on Aloware catalogue -->
                    @php
                        $defaultCategories = [
                            [
                                'name' => 'Pressure Cookers',
                                'description' => 'Classic and Contura cookers for safe, fast cooking',
                                'icon' => 'fas fa-utensils',
                                'count' => '4 Products'
                            ],
                            [
                                'name' => 'Tri-Ply Kadhai',
                                'description' => 'Premium tri-ply construction kadhai without lid',
                                'icon' => 'fas fa-circle',
                                'count' => '5 Products'
                            ],
                            [
                                'name' => 'Frying Pans',
                                'description' => 'Professional grade non-stick frying pans',
                                'icon' => 'fas fa-circle',
                                'count' => '3 Products'
                            ],
                            [
                                'name' => 'Sauce Pans',
                                'description' => 'Perfect for sauces, gravies and quick cooking',
                                'icon' => 'fas fa-utensils',
                                'count' => '3 Products'
                            ],
                            [
                                'name' => 'Tope Collection',
                                'description' => 'Multi-purpose cooking vessels for every need',
                                'icon' => 'fas fa-utensils',
                                'count' => '5 Products'
                            ],
                            [
                                'name' => 'Complete Sets',
                                'description' => 'Professional cookware sets for modern kitchens',
                                'icon' => 'fas fa-layer-group',
                                'count' => 'Various Sets'
                            ],
                        ];
                    @endphp

                    @foreach ($defaultCategories as $defaultCategory)
                        <div class="featured-card">
                            <div class="placeholder-image"
                                style="width: 100px; height: 100px; border-radius: 50%; margin: 0 auto 20px;">
                                <div style="font-size: 12px;">
                                    <i class="{{ $defaultCategory['icon'] }}"></i>
                                    <div>{{ $defaultCategory['name'] }}</div>
                                </div>
                            </div>
                            <h5>{{ $defaultCategory['name'] }}</h5>
                            <p>{{ $defaultCategory['description'] }}</p>
                            <div class="mb-3">
                                <small class="text-muted">{{ $defaultCategory['count'] }}</small>
                            </div>
                            <a href="#" class="btn btn-warning">Explore Collection</a>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    <!-- Company Information Section -->
    <section class="company-info-section">
        <div class="container">
            <div class="company-content">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h2 class="mb-4 text-white">Welcome to <span style="color: var(--gold);">Aloware</span>
                        </h2>
                        <p class="mb-4">
                            At Aloware, we redefine kitchen experiences with cookware that blends innovation, durability and style. 
                            Our company specializes in premium tri-ply stainless steel cookware including pressure cookers, 
                            kadhai, frying pans, sauce pans, and tope collections designed for modern homes and professional kitchens alike.
                        </p>
                        <p class="mb-4">
                            Our products ensure effortless cooking, combining safety, efficiency and aesthetic appeal to bring joy to every meal. 
                            With premium craftsmanship made with precision and high-quality materials, we deliver cookware that lasts for generations.
                        </p>
                        <div class="brand-values mb-4">
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <small class="text-white"><i class="fas fa-check-circle me-2"></i>Premium Quality</small>
                                </div>
                                <div class="col-6 mb-2">
                                    <small class="text-white"><i class="fas fa-check-circle me-2"></i>Rust-Free</small>
                                </div>
                                <div class="col-6 mb-2">
                                    <small class="text-white"><i class="fas fa-check-circle me-2"></i>Tri-Ply Construction</small>
                                </div>
                                <div class="col-6 mb-2">
                                    <small class="text-white"><i class="fas fa-check-circle me-2"></i>Eco-Friendly</small>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('about') }}" class="btn btn-warning btn-lg">
                            <i class="fas fa-info-circle me-2"></i>Read More
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-number">{{ $totalProducts ?? 20 }}+</div>
                                <div class="stat-label">Products</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">{{ $totalProspects ?? 1000 }}+</div>
                                <div class="stat-label">Happy Customers</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">10+</div>
                                <div class="stat-label">Years Experience</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">{{ $totalCategories ?? 6 }}+</div>
                                <div class="stat-label">Categories</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Aloware Section -->
    <section class="py-5 enhanced-section">
        <div class="container">
            <div class="section-title text-center">
                <h2>Why Choose <span style="color: #dc3545;">Aloware</span>?</h2>
                <p class="lead">Discover the perfect blend of durability and elegance with our premium utensils</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon">
                            <i class="fas fa-award fa-2x icon-primary"></i>
                        </div>
                        <h5>Premium Quality</h5>
                        <p>Made with precision and high-quality materials for exceptional performance that exceeds expectations</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt fa-2x icon-success"></i>
                        </div>
                        <h5>Rust-Free</h5>
                        <p>Superior stainless steel construction ensures long-lasting, rust-free performance in any environment</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon">
                            <i class="fas fa-layer-group fa-2x icon-warning"></i>
                        </div>
                        <h5>Tri-Ply Construction</h5>
                        <p>3-layer construction with aluminum core for faster, even heating and optimal cooking results</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon">
                            <i class="fas fa-leaf fa-2x icon-success"></i>
                        </div>
                        <h5>Eco-Friendly & Safe</h5>
                        <p>Non-toxic, food-grade materials for a healthier kitchen and sustainable cooking experience</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon">
                            <i class="fas fa-clock fa-2x icon-info"></i>
                        </div>
                        <h5>Long-Lasting Performance</h5>
                        <p>Engineered for durability and consistent performance over years of intensive kitchen use</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon">
                            <i class="fas fa-star fa-2x icon-warning"></i>
                        </div>
                        <h5>Stylish & Modern</h5>
                        <p>Contemporary designs that complement any modern kitchen with timeless elegance and sophistication</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-primary-blue text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="mb-3 text-white">Ready to Place Your Order?</h3>
                    <p class="mb-0">Get in touch with us for custom orders, bulk enquiries, or any questions about our
                        premium cookware products. Available on Amazon, Flipkart & more!</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="tel:7428862447" class="btn btn-warning btn-lg me-3">
                        <i class="fas fa-phone me-2"></i>Call Now
                    </a>
                    <a href="https://wa.me/917428862447" class="btn btn-success btn-lg" target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced Enquiry Modal -->
    <div class="modal fade" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="enquiryModalLabel">
                        <i class="fas fa-envelope me-2"></i>Get Best Quote
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="enquiryForm" class="enquiry-form" action="{{ route('home.storeProspect') }}" method="POST"
                    novalidate>
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="enquiry_product_id" name="product_id" value="">

                        <!-- Product Information Display -->
                        <div class="alert alert-info mb-4">
                            <div class="row">
                                <div class="col-md-8">
                                    <strong>Product: <span id="enquiry_product_name">Aloware Cookware</span></strong><br>
                                    <small class="text-muted">
                                        Price: <span id="enquiry_price">₹ 0</span>
                                    </small>
                                </div>
                                <div class="col-md-4 text-end">
                                    <div class="aloware-brand">
                                        <small class="text-muted">Premium Quality Cookware</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Quantity and Unit -->
                            <div class="col-md-6 mb-3">
                                <label for="enquiry_quantity" class="form-label">
                                    <i class="fas fa-calculator me-1"></i>Quantity Required *
                                </label>
                                <input type="number" class="form-control" id="enquiry_quantity" name="quantity"
                                    min="1" value="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="enquiry_unit" class="form-label">Unit</label>
                                <select class="form-select" id="enquiry_unit" name="unit">
                                    <option value="Piece">Piece</option>
                                    <option value="Set">Set</option>
                                    <option value="Dozen">Dozen</option>
                                    <option value="Kg">Kg</option>
                                    <option value="Box">Box</option>
                                    <option value="Carton">Carton</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Personal Information -->
                            <div class="col-md-6 mb-3">
                                <label for="enquiry_name" class="form-label">
                                    <i class="fas fa-user me-1"></i>Full Name *
                                </label>
                                <input type="text" class="form-control" id="enquiry_name" name="name"
                                    placeholder="Enter your full name" required>
                                <div class="invalid-feedback">Please enter your full name</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="enquiry_mobile" class="form-label">
                                    <i class="fas fa-phone me-1"></i>Phone Number *
                                </label>
                                <input type="tel" class="form-control" id="enquiry_mobile" name="phone"
                                    placeholder="Enter phone number with country code" required>
                                <div class="invalid-feedback">Please enter a valid phone number (5-15 digits)</div>
                                <div class="form-text">Include country code (e.g., +91 7428862447, +1 234-567-8900)</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="enquiry_email" class="form-label">
                                    <i class="fas fa-envelope me-1"></i>Email Address *
                                </label>
                                <input type="email" class="form-control" id="enquiry_email" name="email"
                                    placeholder="Enter your email address" required>
                                <div class="invalid-feedback">Please enter a valid email address</div>
                                <div class="form-text">Required for sending quotations and updates</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="enquiry_company" class="form-label">
                                    <i class="fas fa-building me-1"></i>Company Name
                                </label>
                                <input type="text" class="form-control" id="enquiry_company" name="company"
                                    placeholder="Enter your company name (optional)">
                            </div>
                        </div>

                        <!-- Requirements -->
                        <div class="mb-3">
                            <label for="enquiry_requirements" class="form-label">
                                <i class="fas fa-clipboard-list me-1"></i>Additional Requirements
                            </label>
                            <textarea class="form-control" id="enquiry_requirements" name="message" rows="4"
                                placeholder="Tell us about your specific requirements, delivery location, timeline, etc.">I am interested in Aloware cookware products. Please send me detailed quotation with best price.</textarea>
                        </div>

                        <!-- Newsletter Subscription -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="newsletter_subscription"
                                    name="newsletter_subscription" value="1" checked>
                                <label class="form-check-label" for="newsletter_subscription">
                                    <i class="fas fa-newspaper me-1"></i>
                                    Subscribe to our newsletter for latest product updates and offers
                                </label>
                            </div>
                        </div>

                        <!-- Trust Indicators -->
                        <div class="row text-center mt-4">
                            <div class="col-4">
                                <div class="text-primary mb-1">
                                    <i class="fas fa-shield-alt fa-2x"></i>
                                </div>
                                <small class="text-muted">Secure & Private</small>
                            </div>
                            <div class="col-4">
                                <div class="text-success mb-1">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                                <small class="text-muted">Quick Response</small>
                            </div>
                            <div class="col-4">
                                <div class="text-warning mb-1">
                                    <i class="fas fa-medal fa-2x"></i>
                                </div>
                                <small class="text-muted">Best Prices</small>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-warning btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Send Enquiry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Success/Error Alert Container -->
    <div id="alert-container" class="position-fixed top-0 end-0 p-3" style="z-index: 9999;"></div>
@endsection

@push('scripts')
    <script>
        // Updated configuration object for Aloware products
        const ProductPage = {
            config: {
                productId: 1,
                productName: 'Aloware Cookware',
                productPrice: 0,
                defaultQuantity: 1,
                // Updated phone pattern to allow international formats (5-15 digits)
                phonePattern: /^[\+]?[0-9]{5,15}$/,
                emailPattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/
            },

            elements: {},

            // Initialize the page
            init() {
                this.cacheElements();
                this.bindEvents();
                this.setupInitialState();
            },

            // Cache DOM elements for better performance
            cacheElements() {
                this.elements = {
                    enquiryForm: document.getElementById('enquiryForm'),
                    mobileInput: document.getElementById('enquiry_mobile'),
                    nameInput: document.getElementById('enquiry_name'),
                    emailInput: document.getElementById('enquiry_email'),
                    quantityInput: document.getElementById('enquiry_quantity'),
                    productIdInput: document.getElementById('enquiry_product_id'),
                    productNameSpan: document.getElementById('enquiry_product_name'),
                    priceSpan: document.getElementById('enquiry_price'),
                    alertContainer: document.getElementById('alert-container')
                };
            },

            // Bind all events
            bindEvents() {
                // Form submission
                if (this.elements.enquiryForm) {
                    this.elements.enquiryForm.addEventListener('submit', this.handleFormSubmit.bind(this));
                }

                // Mobile input validation
                if (this.elements.mobileInput) {
                    this.elements.mobileInput.addEventListener('input', this.validateMobileInput.bind(this));
                }

                // Email input validation
                if (this.elements.emailInput) {
                    this.elements.emailInput.addEventListener('blur', this.validateEmailInput.bind(this));
                }

                // Keyboard shortcuts
                document.addEventListener('keydown', this.handleKeyboardShortcuts.bind(this));
            },

            // Setup initial page state
            setupInitialState() {
                // Set default quantity
                if (this.elements.quantityInput) {
                    this.elements.quantityInput.value = this.config.defaultQuantity;
                }
            },

            // Handle form submission
            async handleFormSubmit(e) {
                e.preventDefault();

                if (!this.validateForm()) {
                    return;
                }

                const submitBtn = e.target.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;

                try {
                    // Show loading state
                    this.setButtonLoading(submitBtn, true);

                    const formData = new FormData(e.target);
                    formData.append('source', 'product_enquiry');
                    formData.append('subject', `Product Enquiry: ${this.config.productName}`);

                    const response = await fetch(e.target.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content'),
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        this.showAlert('success', data.message);
                        e.target.reset();
                        this.closeModal('enquiryModal');

                        // Track conversion
                        this.trackConversion();

                        // Show thank you message
                        setTimeout(() => this.showThankYouMessage(), 500);
                    } else {
                        throw new Error(data.message || 'Something went wrong');
                    }

                } catch (error) {
                    console.error('Form submission error:', error);
                    this.showAlert('danger', 'Failed to send enquiry. Please try again or contact us directly.');
                } finally {
                    this.setButtonLoading(submitBtn, false, originalText);
                }
            },

            // Validate mobile input in real-time - Updated for international numbers
            validateMobileInput(e) {
                const input = e.target;

                // Allow numbers, plus sign, spaces, hyphens, and parentheses for international format
                input.value = input.value.replace(/[^0-9\+\-\s\(\)]/g, '');

                // Limit to reasonable length for international numbers (max 18 characters including formatting)
                if (input.value.length > 18) {
                    input.value = input.value.slice(0, 18);
                }

                // Clean the number for validation (remove spaces, hyphens, parentheses)
                const cleanNumber = input.value.replace(/[\s\-\(\)]/g, '');

                // Validation feedback
                this.updateFieldValidation(input,
                    cleanNumber.length >= 5 && this.config.phonePattern.test(cleanNumber)
                );
            },

            // Validate email input - Now mandatory
            validateEmailInput(e) {
                const input = e.target;
                const isValid = input.value.trim() !== '' && this.config.emailPattern.test(input.value);
                this.updateFieldValidation(input, isValid);
            },

            // Update field validation classes
            updateFieldValidation(field, isValid) {
                field.classList.remove('is-valid', 'is-invalid');
                if (field.value) {
                    field.classList.add(isValid ? 'is-valid' : 'is-invalid');
                }
            },

            // Comprehensive form validation - Updated for new requirements
            validateForm() {
                const form = this.elements.enquiryForm;
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;
                let firstInvalidField = null;

                // Clear previous validation
                form.querySelectorAll('.is-invalid, .is-valid').forEach(field => {
                    field.classList.remove('is-invalid', 'is-valid');
                });

                // Validate required fields
                requiredFields.forEach(field => {
                    const fieldValid = field.value.trim() !== '';
                    if (!fieldValid && !firstInvalidField) {
                        firstInvalidField = field;
                        isValid = false;
                    }
                    this.updateFieldValidation(field, fieldValid);
                });

                // Validate mobile number (now supports international format)
                if (this.elements.mobileInput.value) {
                    const cleanNumber = this.elements.mobileInput.value.replace(/[\s\-\(\)]/g, '');
                    const mobileValid = cleanNumber.length >= 5 && this.config.phonePattern.test(cleanNumber);
                    if (!mobileValid) {
                        isValid = false;
                        if (!firstInvalidField) firstInvalidField = this.elements.mobileInput;
                        this.showAlert('warning', 'Please enter a valid phone number (5-15 digits)');
                    }
                    this.updateFieldValidation(this.elements.mobileInput, mobileValid);
                }

                // Validate email - Now mandatory
                if (!this.elements.emailInput.value.trim()) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = this.elements.emailInput;
                    this.updateFieldValidation(this.elements.emailInput, false);
                    this.showAlert('warning', 'Email address is required');
                } else {
                    const emailValid = this.config.emailPattern.test(this.elements.emailInput.value);
                    if (!emailValid) {
                        isValid = false;
                        if (!firstInvalidField) firstInvalidField = this.elements.emailInput;
                        this.showAlert('warning', 'Please enter a valid email address');
                    }
                    this.updateFieldValidation(this.elements.emailInput, emailValid);
                }

                // Validate quantity
                if (this.elements.quantityInput.value < 1) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = this.elements.quantityInput;
                    this.updateFieldValidation(this.elements.quantityInput, false);
                    this.showAlert('warning', 'Please enter a valid quantity');
                }

                // Focus on first invalid field
                if (firstInvalidField) {
                    firstInvalidField.focus();
                }

                return isValid;
            },

            // Show alert messages
            showAlert(type, message) {
                if (!this.elements.alertContainer) {
                    this.elements.alertContainer = this.createAlertContainer();
                }

                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${type} alert-dismissible fade show shadow-sm`;
                alertDiv.style.maxWidth = '400px';
                alertDiv.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${this.getAlertIcon(type)} me-2"></i>
            <div class="flex-grow-1">${message}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

                this.elements.alertContainer.appendChild(alertDiv);

                // Auto-hide success and info alerts
                if (['success', 'info'].includes(type)) {
                    setTimeout(() => {
                        if (alertDiv.parentNode) {
                            const bsAlert = new bootstrap.Alert(alertDiv);
                            bsAlert.close();
                        }
                    }, 5000);
                }
            },

            // Create alert container if it doesn't exist
            createAlertContainer() {
                const container = document.createElement('div');
                container.id = 'alert-container';
                container.className = 'position-fixed top-0 end-0 p-3';
                container.style.zIndex = '9999';
                document.body.appendChild(container);
                return container;
            },

            // Get alert icon based on type
            getAlertIcon(type) {
                const icons = {
                    'success': 'check-circle',
                    'danger': 'exclamation-triangle',
                    'warning': 'exclamation-circle',
                    'info': 'info-circle'
                };
                return icons[type] || 'info-circle';
            },

            // Show thank you modal
            showThankYouMessage() {
                const modalHtml = `
        <div class="modal fade" id="thankYouModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content text-center">
                    <div class="modal-body p-5">
                        <div class="text-success mb-4">
                            <i class="fas fa-check-circle fa-4x"></i>
                        </div>
                        <h4 class="text-primary mb-3">Thank You!</h4>
                        <p class="mb-4">Your enquiry has been submitted successfully. Our team will contact you within 2 hours with the best quotation for Aloware products.</p>
                        <div class="row text-center">
                            <div class="col-6">
                                <a href="tel:+917428862447" class="btn btn-outline-primary">
                                    <i class="fas fa-phone me-2"></i>Call Now
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="https://wa.me/917428862447" target="_blank" class="btn btn-success">
                                    <i class="fab fa-whatsapp me-2"></i>WhatsApp
                                </a>
                            </div>
                        </div>
                        <div class="mt-3">
                            <small class="text-muted">Visit us at: B-6/7, Industrial Estate, Gorakhnath Road, Gorakhpur - 273015</small>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    `;

                document.body.insertAdjacentHTML('beforeend', modalHtml);
                const modal = new bootstrap.Modal(document.getElementById('thankYouModal'));
                modal.show();

                // Clean up after modal is hidden
                document.getElementById('thankYouModal').addEventListener('hidden.bs.modal', function() {
                    this.remove();
                });
            },

            // Set button loading state
            setButtonLoading(button, loading, originalText = null) {
                if (loading) {
                    button.dataset.originalText = button.innerHTML;
                    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';
                    button.disabled = true;
                } else {
                    button.innerHTML = originalText || button.dataset.originalText;
                    button.disabled = false;
                }
            },

            // Close modal by ID
            closeModal(modalId) {
                const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
                if (modal) modal.hide();
            },

            // Handle keyboard shortcuts
            handleKeyboardShortcuts(e) {
                if (e.ctrlKey || e.metaKey) {
                    switch (e.key) {
                        case 'e':
                            e.preventDefault();
                            this.showEnquiryModal();
                            break;
                    }
                }
            },

            // Track conversion for analytics
            trackConversion() {
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'enquiry_submitted', {
                        'product_id': this.config.productId,
                        'product_name': this.config.productName
                    });
                }
                console.log('Enquiry submitted for:', this.config.productName);
            }
        };

        // Global functions for backward compatibility
        function showEnquiryModal(productId, productName, price) {
            ProductPage.elements.productIdInput.value = productId || ProductPage.config.productId;
            ProductPage.elements.productNameSpan.textContent = productName || ProductPage.config.productName;
            ProductPage.elements.priceSpan.textContent = price || `₹ ${ProductPage.config.productPrice.toLocaleString()}`;

            ProductPage.elements.quantityInput.value = ProductPage.config.defaultQuantity;

            const modal = new bootstrap.Modal(document.getElementById('enquiryModal'));
            modal.show();

            // Focus on name field when modal is shown
            document.getElementById('enquiryModal').addEventListener('shown.bs.modal', function() {
                ProductPage.elements.nameInput.focus();
            }, {
                once: true
            });
        }

        function getBestPrice() {
            const quantity = document.getElementById('quickQuantity')?.value;
            const unit = document.getElementById('quickUnit')?.value;

            if (!quantity || quantity < 1) {
                ProductPage.showAlert('warning', 'Please enter a valid quantity.');
                return;
            }

            let message = `Quantity requested: ${quantity} ${unit || 'Piece'}`;
            message += `\n\nOur team will provide the best bulk pricing for your requirements.`;
            message += `\n\nContact us for personalized quotation!`;

            ProductPage.showAlert('info', message);
        }

        // Initialize when DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            ProductPage.init();
            console.log('Aloware homepage loaded successfully');
        });
    </script>
@endpush