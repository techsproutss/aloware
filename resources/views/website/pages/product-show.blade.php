@extends('layouts.app')

@section('title', 'Product Detail - Aloware | Premium Tri-Ply Stainless Steel Cookware')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/website/css/productshow.css') }}">
@endpush

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                @if ($product->category)
                    <li class="breadcrumb-item"><a
                            href="{{ route('products.category', $product->category->id) }}">{{ $product->category->name }}</a>
                    </li>
                @endif
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </div>
    </nav>

    <!-- Product Details -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Product Gallery -->
                <div class="col-lg-6">
                    <div class="product-gallery">
                        <div class="main-image-container mb-3">
                            @if ($product->thumbnail && file_exists(public_path($product->thumbnail)))
                                <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}" class="main-image"
                                    onclick="openImageLightbox(this.src)">
                            @else
                                <div class="placeholder-main-image"
                                    onclick="openImageLightbox('{{ asset('assets/brand/logo.png') }}')">
                                    <div>
                                        <i class="fas fa-utensils"></i>
                                        <div>{{ $product->name }}</div>
                                        <small>Click to view</small>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="thumbnail-images">
                            @if ($product->product_images && count($product->product_images) > 0)
                                @foreach ($product->product_images as $index => $image)
                                    @if (file_exists(public_path($image)))
                                        <img src="{{ asset($image) }}"
                                            alt="{{ $product->name }} View {{ $index + 1 }}"
                                            class="thumbnail-image {{ $index === 0 ? 'active' : '' }}"
                                            onclick="changeMainImage(this)">
                                    @else
                                        <div class="placeholder-thumbnail" onclick="changeMainImage(this)"
                                            data-image="{{ asset('assets/brand/logo.png') }}">
                                            <div>
                                                <i class="fas fa-utensils"></i>
                                                <div style="font-size: 10px;">View {{ $index + 1 }}</div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <!-- Default thumbnail placeholders -->
                                @for ($i = 1; $i <= 4; $i++)
                                    <div class="placeholder-thumbnail" onclick="changeMainImage(this)"
                                        data-image="{{ asset('assets/brand/logo.png') }}">
                                        <div>
                                            <i class="fas fa-utensils"></i>
                                            <div style="font-size: 10px;">View {{ $i }}</div>
                                        </div>
                                    </div>
                                @endfor
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-6">
                    <div class="product-info">
                        <h1 class="product-title">{{ $product->name }}</h1>

                        @if ($product->price)
                            <div class="product-price">
                                ₹ {{ number_format($product->price * (1 - $product->discount / 100), 2) }}
                                @if ($product->discount > 0)
                                    <span class="original-price">₹
                                        {{ number_format($product->price, 2) }}</span>
                                    <span class="discount-badge">{{ $product->discount }}% OFF</span>
                                @endif
                                <small class="text-muted d-block mt-2">/ {{ $product->unit ?? 'Piece' }} (+ GST
                                    applicable)</small>
                            </div>
                        @endif

                        @if ($product->quantity && $product->unit)
                            <div class="product-moq">
                                <i class="fas fa-boxes me-2"></i>{{ $product->quantity }} {{ $product->unit }} (Available
                                Stock)
                            </div>
                        @endif

                        <div class="business-type">
                            <i class="fas fa-industry me-2"></i>Premium Cookware Manufacturer
                        </div>

                        @if ($product->short_description)
                            <div class="product-description mb-4">
                                <p class="lead">{{ $product->short_description }}</p>
                            </div>
                        @endif

                        <!-- Product Features -->
                        <div class="product-features mb-4">
                            <h6><i class="fas fa-star me-2"></i>Key Features:</h6>
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <small class="text-success"><i class="fas fa-check me-1"></i>Tri-Ply Construction</small>
                                </div>
                                <div class="col-6 mb-2">
                                    <small class="text-success"><i class="fas fa-check me-1"></i>Induction Compatible</small>
                                </div>
                                <div class="col-6 mb-2">
                                    <small class="text-success"><i class="fas fa-check me-1"></i>Dishwasher Safe</small>
                                </div>
                                <div class="col-6 mb-2">
                                    <small class="text-success"><i class="fas fa-check me-1"></i>Food Grade Safe</small>
                                </div>
                            </div>
                        </div>

                        <!-- Product Specifications -->
                        <div class="product-specs">
                            <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Product Information</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Product ID:</strong> {{ $product->product_id ?? 'N/A' }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Category:</strong> {{ $product->category->name ?? 'Cookware' }}
                                </div>
                                @if ($product->subCategory)
                                    <div class="col-md-6 mt-2">
                                        <strong>Sub Category:</strong> {{ $product->subCategory->name }}
                                    </div>
                                @endif
                                @if ($product->model)
                                    <div class="col-md-6 mt-2">
                                        <strong>Model:</strong> {{ $product->model }}
                                    </div>
                                @endif
                                <div class="col-md-6 mt-2">
                                    <strong>Country of Origin:</strong> India
                                </div>
                                <div class="col-md-6 mt-2">
                                    <strong>Condition:</strong> New
                                </div>
                            </div>
                        </div>

                        @if ($product->tags && count($product->tags) > 0)
                            <div class="tag-badges mb-4">
                                <h6><i class="fas fa-tags me-2"></i>Product Tags:</h6>
                                @foreach ($product->tags as $tag)
                                    <span class="badge bg-secondary">{{ $tag }}</span>
                                @endforeach
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="action-buttons">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="d-grid">
                                        <button class="btn btn-outline-primary btn-lg"
                                            onclick="showEnquiryModal('{{ $product->name }}')">
                                            <i class="fas fa-phone me-2"></i>Request Call Back
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-grid">
                                        <button class="btn btn-warning btn-lg"
                                            onclick="showEnquiryModal({{ $product->id }}, '{{ addslashes($product->name) }}', '₹ {{ number_format($product->price ?? 0, 0) }}')">
                                            <i class="fas fa-envelope me-2"></i>Send Enquiry
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Enquiry Form -->
                        <div class="quick-enquiry-form">
                            <h6 class="mb-3"><i class="fas fa-calculator me-2"></i>Get Best Price</h6>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <input type="number" class="form-control" placeholder="Quantity" min="1"
                                        value="{{ $product->quantity > 0 ? min(10, $product->quantity) : 1 }}"
                                        id="quickQuantity">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <select class="form-select" id="quickUnit">
                                        <option value="{{ $product->unit ?? 'Piece' }}">{{ $product->unit ?? 'Piece' }}
                                        </option>
                                        <option value="Set">Set</option>
                                        <option value="Dozen">Dozen</option>
                                        <option value="Liter">Liter</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <button class="btn btn-success w-100" onclick="getBestPrice()">
                                        <i class="fas fa-rupee-sign me-1"></i>Get Price
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Details Section -->
    @if ($product->long_description)
        <section class="py-5 bg-light" id="details">
            <div class="container">
                <div class="product-details">
                    <h3 class="mb-4"><i class="fas fa-file-alt me-2"></i>Detailed Description</h3>

                    <div class="row">
                        <div class="col-12">
                            <div class="bg-white p-4 rounded shadow-sm">
                                {!! $product->long_description !!}
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button class="btn btn-warning btn-lg"
                            onclick="showEnquiryModal({{ $product->id }}, '{{ addslashes($product->name) }}', '₹ {{ number_format($product->price ?? 0, 0) }}')">
                            <i class="fas fa-heart me-2"></i>Yes! I am interested
                        </button>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Specifications Section -->
    <section class="py-5">
        <div class="container">
            <h3 class="mb-4"><i class="fas fa-cogs me-2"></i>Product Specifications</h3>

            <div class="row">
                <div class="col-lg-6">
                    <table class="table spec-table">
                        <tbody>
                            <tr>
                                <th>Product Name</th>
                                <td>{{ $product->name }}</td>
                            </tr>
                            <tr>
                                <th>Product ID</th>
                                <td>{{ $product->product_id ?? 'Not Specified' }}</td>
                            </tr>
                            <tr>
                                <th>Model</th>
                                <td>{{ $product->model ?? 'Standard' }}</td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td>{{ $product->category->name ?? 'Cookware' }}</td>
                            </tr>
                            @if ($product->subCategory)
                                <tr>
                                    <th>Sub Category</th>
                                    <td>{{ $product->subCategory->name }}</td>
                                </tr>
                            @endif
                            <tr>
                                <th>Available Quantity</th>
                                <td>{{ $product->quantity ?? 'In Stock' }} {{ $product->unit ?? 'Pieces' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-lg-6">
                    <table class="table spec-table">
                        <tbody>
                            <tr>
                                <th>Construction</th>
                                <td>Tri-Ply Stainless Steel</td>
                            </tr>
                            <tr>
                                <th>Country of Origin</th>
                                <td>India</td>
                            </tr>
                            <tr>
                                <th>Material</th>
                                <td>SS 304 Interior + Aluminum Core + SS 430 Exterior</td>
                            </tr>
                            <tr>
                                <th>Compatibility</th>
                                <td>Gas, Induction, Ceramic Cooktops</td>
                            </tr>
                            <tr>
                                <th>Care Instructions</th>
                                <td>Dishwasher Safe, Hand Wash Recommended</td>
                            </tr>
                            @if ($product->has_variants)
                                <tr>
                                    <th>Variants Available</th>
                                    <td>Yes</td>
                                </tr>
                            @endif
                            <tr>
                                <th>Delivery Time</th>
                                <td>3-7 Days (Amazon/Flipkart), 7-15 Days (Direct)</td>
                            </tr>
                            <tr>
                                <th>Payment Terms</th>
                                <td>UPI, Cards, Net Banking, NEFT</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    @if (isset($relatedProducts) && $relatedProducts->count() > 0)
        <section class="py-5 bg-light related-products">
            <div class="container">
                <div class="section-title text-center mb-5">
                    <h2>Related <span style="color: var(--gold, #D4A574);">Products</span></h2>
                    <p>Explore more cookware from our collection</p>
                </div>

                <div class="row">
                    @foreach ($relatedProducts as $relatedProduct)
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="product-card">
                                @if ($relatedProduct->thumbnail && file_exists(public_path($relatedProduct->thumbnail)))
                                    <img src="{{ asset($relatedProduct->thumbnail) }}" class="card-img-top"
                                        alt="{{ $relatedProduct->name }}">
                                @else
                                    <div class="placeholder-related-image">
                                        <div>
                                            <i class="fas fa-utensils"></i>
                                            <div>{{ Str::limit($relatedProduct->name, 20) }}</div>
                                        </div>
                                    </div>
                                @endif

                                <div class="card-body text-center">
                                    <h6 class="card-title">{{ Str::limit($relatedProduct->name, 50) }}</h6>
                                    @if ($relatedProduct->price)
                                        <p class="text-danger fw-bold">₹ {{ number_format($relatedProduct->price, 0) }}
                                        </p>
                                    @endif
                                    <button class="btn btn-warning btn-sm"
                                        onclick="showEnquiryModal({{ $relatedProduct->id }}, '{{ addslashes($relatedProduct->name) }}', '₹ {{ number_format($relatedProduct->price ?? 0, 0) }}')">
                                        Get Best Quote
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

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
                        <input type="hidden" id="enquiry_product_id" name="product_id" value="{{ $product->id }}">

                        <!-- Product Information Display -->
                        <div class="alert alert-info mb-4">
                            <div class="row">
                                <div class="col-md-8">
                                    <strong>Product: <span
                                            id="enquiry_product_name">{{ $product->name }}</span></strong><br>
                                    <small class="text-muted">
                                        Price: <span id="enquiry_price">₹
                                            {{ number_format($product->price ?? 0, 0) }}</span>
                                        @if ($product->unit)
                                            / {{ $product->unit }}
                                        @endif
                                    </small>
                                </div>
                                <div class="col-md-4 text-end">
                                    @if ($product->thumbnail && file_exists(public_path($product->thumbnail)))
                                        <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}"
                                            class="img-fluid rounded" style="max-height: 60px;">
                                    @endif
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
                                    <option value="{{ $product->unit ?? 'Piece' }}">{{ $product->unit ?? 'Piece' }}
                                    </option>
                                    <option value="Set">Set</option>
                                    <option value="Dozen">Dozen</option>
                                    <option value="Liter">Liter</option>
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
                                placeholder="Tell us about your specific requirements, delivery location, timeline, etc.">I am interested in {{ $product->name }}. Please send me detailed quotation with best price.</textarea>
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
        // Configuration object for better maintainability
        const ProductPage = {
            config: {
                productId: {{ $product->id }},
                productName: '{{ addslashes($product->name) }}',
                productPrice: {{ $product->price ?? 0 }},
                defaultQuantity: {{ $product->quantity > 0 ? min(10, $product->quantity) : 1 }},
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
                    mainImage: document.querySelector('.main-image'),
                    alertContainer: document.getElementById('alert-container'),
                    productInfo: document.querySelector('.product-info')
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

                // Thumbnail clicks
                document.querySelectorAll('.thumbnail-image, .placeholder-thumbnail').forEach(thumb => {
                    thumb.addEventListener('click', () => this.changeMainImage(thumb));
                });

                // Main image lightbox
                if (this.elements.mainImage) {
                    this.elements.mainImage.addEventListener('click', () => {
                        this.openImageLightbox(this.elements.mainImage.src);
                    });
                }

                // Related products hover effects
                this.setupRelatedProductsHover();

                // Keyboard shortcuts
                document.addEventListener('keydown', this.handleKeyboardShortcuts.bind(this));
            },

            // Setup initial page state
            setupInitialState() {
                // Set first thumbnail as active
                const firstThumbnail = document.querySelector('.thumbnail-image, .placeholder-thumbnail');
                if (firstThumbnail) {
                    firstThumbnail.classList.add('active');
                }

                // Animate product info
                this.animateProductInfo();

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

            // Change main product image
            changeMainImage(thumbnail) {
                // Remove active class from all thumbnails
                document.querySelectorAll('.thumbnail-image, .placeholder-thumbnail').forEach(thumb => {
                    thumb.classList.remove('active');
                });

                // Add active class to clicked thumbnail
                thumbnail.classList.add('active');

                if (!this.elements.mainImage) return;

                const newSrc = thumbnail.tagName === 'IMG' ?
                    thumbnail.src :
                    (thumbnail.dataset.image || '{{ asset('assets/brand/logo.png') }}');

                // Smooth image transition
                this.elements.mainImage.style.opacity = '0.5';
                setTimeout(() => {
                    this.elements.mainImage.src = newSrc;
                    this.elements.mainImage.style.opacity = '1';
                }, 150);
            },

            // Open image lightbox
            openImageLightbox(imageSrc) {
                const lightbox = document.createElement('div');
                lightbox.className =
                    'image-lightbox position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center';
                lightbox.style.cssText = 'background: rgba(0,0,0,0.8); z-index: 9999; cursor: zoom-out;';
                lightbox.innerHTML =
                    `<img src="${imageSrc}" alt="Product Image" class="img-fluid" style="max-width: 90%; max-height: 90%; object-fit: contain;">`;

                document.body.appendChild(lightbox);
                document.body.style.overflow = 'hidden';

                // Close handlers
                const closeHandler = () => {
                    if (document.body.contains(lightbox)) {
                        document.body.removeChild(lightbox);
                        document.body.style.overflow = 'auto';
                    }
                };

                lightbox.addEventListener('click', closeHandler);

                const keyHandler = (e) => {
                    if (e.key === 'Escape') {
                        closeHandler();
                        document.removeEventListener('keydown', keyHandler);
                    }
                };
                document.addEventListener('keydown', keyHandler);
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
                        <p class="mb-4">Your enquiry has been submitted successfully. Our team will contact you within 2 hours with the best quotation.</p>
                        <div class="row text-center">
                            <div class="col-6">
                                <a href="tel:+919004432488" class="btn btn-outline-primary">
                                    <i class="fas fa-phone me-2"></i>Call Now
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="https://wa.me/919004432488" target="_blank" class="btn btn-success">
                                    <i class="fab fa-whatsapp me-2"></i>WhatsApp
                                </a>
                            </div>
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

            // Animate product info on load
            animateProductInfo() {
                if (!this.elements.productInfo) return;

                this.elements.productInfo.style.cssText = `
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease;
    `;

                setTimeout(() => {
                    this.elements.productInfo.style.opacity = '1';
                    this.elements.productInfo.style.transform = 'translateY(0)';
                }, 300);
            },

            // Setup hover effects for related products
            setupRelatedProductsHover() {
                document.querySelectorAll('.related-products .product-card').forEach(card => {
                    card.style.transition = 'transform 0.3s ease';

                    card.addEventListener('mouseenter', function() {
                        this.style.transform = 'translateY(-10px) scale(1.02)';
                    });

                    card.addEventListener('mouseleave', function() {
                        this.style.transform = 'translateY(0) scale(1)';
                    });
                });
            },

            // Handle keyboard shortcuts
            handleKeyboardShortcuts(e) {
                if (e.ctrlKey || e.metaKey) {
                    switch (e.key) {
                        case 's':
                            e.preventDefault();
                            this.shareProduct();
                            break;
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
            },

            // Share product
            shareProduct() {
                if (navigator.share) {
                    navigator.share({
                        title: this.config.productName,
                        text: 'Check out this amazing product from Exvora Elite',
                        url: window.location.href
                    });
                } else {
                    navigator.clipboard.writeText(window.location.href).then(() => {
                        this.showAlert('success', 'Product link copied to clipboard!');
                    });
                }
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

            const totalPrice = ProductPage.config.productPrice * quantity;
            const discount = quantity >= 50 ? 10 : quantity >= 20 ? 5 : 0;
            const discountedPrice = totalPrice - (totalPrice * discount / 100);

            let message = `Price for ${quantity} ${unit}: ₹${totalPrice.toLocaleString()}`;
            if (discount > 0) {
                message += `\nBulk Discount (${discount}%): ₹${discountedPrice.toLocaleString()}`;
            }
            message += `\n\nContact us for the best deal!`;

            ProductPage.showAlert('info', message);
        }

        // Initialize when DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            ProductPage.init();
            console.log('Product viewed:', ProductPage.config.productName, '(ID:', ProductPage.config.productId,
                ')');
        });
    </script>
@endpush