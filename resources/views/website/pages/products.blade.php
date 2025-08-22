@extends('layouts.app')

@section('title', 'All Products - Aloware')

@push('styles')
    <style>
        /* Custom Pagination Styles */
        .pagination {
            --primary-blue: red;
            --gold: #D4A574;
            --white: #FFFFFF;

            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pagination .page-item {
            margin: 0;
        }

        .pagination .page-link {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            height: 44px;
            padding: 8px 12px;
            color: var(--primary-blue);
            background-color: var(--white);
            border: 2px solid #dee2e6;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .pagination .page-link:hover {
            color: var(--white);
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 90, 135, 0.3);
        }

        /* Active page */
        .pagination .page-item.active .page-link {
            color: var(--white);
            background: linear-gradient(135deg, var(--primary-blue), #4A7BA7);
            border-color: var(--primary-blue);
            box-shadow: 0 4px 12px rgba(46, 90, 135, 0.4);
            font-weight: 600;
        }

        /* Disabled state */
        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #f8f9fa;
            border-color: #dee2e6;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .pagination .page-item.disabled .page-link:hover {
            transform: none;
            box-shadow: none;
            background-color: #f8f9fa;
            border-color: #dee2e6;
            color: #6c757d;
        }

        /* Previous/Next buttons */
        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            min-width: 100px;
            font-weight: 600;
            background: linear-gradient(135deg, var(--white), #f8f9fa);
            border: 2px solid var(--gold);
            color: var(--primary-blue);
        }

        .pagination .page-item:first-child .page-link:hover,
        .pagination .page-item:last-child .page-link:hover {
            background: linear-gradient(135deg, var(--gold), #B8954E);
            border-color: var(--gold);
            color: var(--white);
        }

        /* Pagination container */
        .pagination-container {
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            border-radius: 16px;
            padding: 20px;
            margin: 30px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
        }

        .pagination-info {
            text-align: center;
            margin-bottom: 20px;
            color: #6c757d;
            font-size: 14px;
            font-weight: 500;
        }

        .pagination-info .highlight {
            color: var(--primary-blue);
            font-weight: 600;
        }

        /* Placeholder image styling */
        .placeholder-image {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
            line-height: 1.2;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
        }

        .placeholder-image i {
            font-size: 24px;
            margin-bottom: 8px;
            display: block;
        }

        .product-card {
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-color: var(--gold, #D4A574);
        }

        .product-card .card-img-top {
            transition: transform 0.3s ease;
            background: #f8f9fa;
        }

        .product-card:hover .card-img-top {
            transform: scale(1.05);
        }

        .price {
            font-weight: 700;
        }

        .moq {
            background: #f8f9fa;
            border-radius: 20px;
            padding: 5px 12px;
            display: inline-block;
        }

        .breadcrumb-item a {
            color: var(--primary-blue, #2E5A87);
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            text-decoration: underline;
        }

        .no-products-section {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 15px;
            padding: 60px 20px;
            margin: 40px 0;
        }

        .btn-warning {
            background-color: var(--gold, #D4A574);
            border-color: var(--gold, #D4A574);
            color: white;
        }

        .btn-warning:hover {
            background-color: #B8954E;
            border-color: #B8954E;
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-primary {
            color: var(--primary-blue, #2E5A87);
            border-color: var(--primary-blue, #2E5A87);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-blue, #2E5A87);
            border-color: var(--primary-blue, #2E5A87);
            color: white;
            transform: translateY(-2px);
        }

        /* Responsive design */
        @media (max-width: 576px) {
            .pagination {
                gap: 4px;
            }

            .pagination .page-link {
                min-width: 40px;
                height: 40px;
                padding: 6px 8px;
                font-size: 13px;
                border-radius: 10px;
            }

            .pagination .page-item:first-child .page-link,
            .pagination .page-item:last-child .page-link {
                min-width: 80px;
                font-size: 12px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container py-5">
        <!-- Page Header -->
        <div class="row mb-5">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">All Products</li>
                    </ol>
                </nav>
                <div class="row d-flex justify-content-space-between">
                    <div class="col-md-6">
                        <h1 class="display-4 mb-3">Our Cookware Collection</h1>
                        <p class="lead text-muted">Discover our complete range of premium tri-ply stainless steel cookware
                        </p>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-outline-dark btn-sm"
                            style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;"
                            data-bs-toggle="modal" data-bs-target="#searchModal">
                            <i class="fas fa-search"> Search</i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section (Optional) -->
        @if (isset($query) || request()->has('category'))
            <div class="row mb-4">
                <div class="col-12">
                    <div class="bg-light p-3 rounded">
                        @if (isset($query))
                            <h5 class="mb-2">Search Results for: "<span class="text-primary">{{ $query }}</span>"
                            </h5>
                        @endif
                        @if (request()->has('category'))
                            <h5 class="mb-2">Category: <span class="text-primary">{{ request('category') }}</span></h5>
                        @endif
                        <small class="text-muted">{{ $products->total() }} cookware products found</small>
                    </div>
                </div>
            </div>
        @endif

        <!-- Products Grid -->
        <div class="row">
            @forelse($products as $product)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="product-card h-100">
                        <div class="position-relative">
                            @if ($product->thumbnail && file_exists(public_path($product->thumbnail)))
                                <img src="{{ asset($product->thumbnail) }}" class="card-img-top" alt="{{ $product->name }}"
                                    style="height: 250px; object-fit: cover;" loading="lazy">
                            @else
                                <div class="placeholder-image" style="height: 250px;">
                                    <div>
                                        <i class="fas fa-utensils"></i>
                                        <div>{{ Str::limit($product->name, 25) }}</div>
                                    </div>
                                </div>
                            @endif

                            @if ($product->discount > 0)
                                <span class="badge bg-danger position-absolute top-0 end-0 m-3">
                                    {{ $product->discount }}% OFF
                                </span>
                            @endif

                            @if ($product->has_variants)
                                <span class="badge bg-info position-absolute top-0 start-0 m-3">
                                    <i class="fas fa-layer-group me-1"></i>Variants Available
                                </span>
                            @else
                                <span class="badge bg-success position-absolute top-0 start-0 m-3">
                                    <i class="fas fa-layer-group me-1"></i>Tri-Ply
                                </span>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-utensils me-1"></i>{{ $product->category->name ?? 'Cookware' }}
                                </small>
                                @if ($product->subCategory)
                                    <small class="text-muted ms-2">
                                        <i class="fas fa-arrow-right me-1"></i>{{ $product->subCategory->name }}
                                    </small>
                                @endif
                            </div>

                            <h5 class="card-title">{{ $product->name }}</h5>

                            @if ($product->short_description)
                                <p class="card-text text-muted small">
                                    {{ Str::limit($product->short_description, 100) }}
                                </p>
                            @endif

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

                            @if ($product->price)
                                <div class="price mb-3">
                                    @if ($product->discount > 0)
                                        <span class="h5 text-danger">
                                            ₹ {{ number_format($product->price * (1 - $product->discount / 100), 0) }}
                                        </span>
                                        <span class="text-muted text-decoration-line-through ms-2">₹
                                            {{ number_format($product->price, 0) }}</span>
                                    @else
                                        <span class="h5 text-primary">₹ {{ number_format($product->price, 0) }}</span>
                                    @endif
                                </div>
                            @endif

                            @if ($product->quantity && $product->unit)
                                <div class="moq mb-3">
                                    <small><i class="fas fa-boxes me-1"></i>Available: {{ $product->quantity }}
                                        {{ $product->unit }}</small>
                                </div>
                            @endif

                            @if ($product->tags && count($product->tags) > 0)
                                <div class="mb-3">
                                    @foreach (array_slice($product->tags, 0, 3) as $tag)
                                        <span class="badge bg-secondary me-1">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-auto">
                                <div class="d-flex gap-2">
                                    <button class="btn btn-warning flex-fill"
                                        onclick="showEnquiryModal({{ $product->id }}, '{{ addslashes($product->name) }}', '₹ {{ number_format($product->price ?? 0, 0) }}')">
                                        <i class="fas fa-paper-plane me-1"></i> Enquiry
                                    </button>
                                    <a href="{{ route('product.detail', $product->id) }}"
                                        class="btn btn-outline-primary flex-fill">
                                        <i class="fas fa-eye me-1"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="no-products-section text-center">
                        <i class="fas fa-utensils fa-4x text-muted mb-4"></i>
                        <h3 class="text-muted mb-3">No Cookware Products Found</h3>
                        @if (isset($query))
                            <p class="text-muted mb-4">No cookware products found for
                                "<strong>{{ $query }}</strong>". Try
                                searching with different keywords like "pressure cooker", "kadhai", or "tri-ply".</p>
                            <div class="mb-4">
                                <a href="{{ route('products.index') }}" class="btn btn-primary me-2">
                                    <i class="fas fa-th-large me-2"></i>View All Products
                                </a>
                                <button class="btn btn-outline-secondary" data-bs-toggle="modal"
                                    data-bs-target="#searchModal">
                                    <i class="fas fa-search me-2"></i>New Search
                                </button>
                            </div>
                        @else
                            <p class="text-muted mb-4">We're working on adding more cookware products. Please check back
                                soon!</p>
                            <a href="{{ route('home') }}" class="btn btn-primary">
                                <i class="fas fa-home me-2"></i>Back to Home
                            </a>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Simple Pagination -->
        @if ($products->hasPages())
            <div class="pagination-container">
                <!-- Pagination Links -->
                <nav aria-label="Products pagination">
                    {{ $products->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        @endif
    </div>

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
                                        <small class="text-muted">Premium Tri-Ply Cookware</small>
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
                                placeholder="Tell us about your cookware requirements, delivery location, timeline, etc.">I am interested in Aloware cookware products. Please send me detailed quotation with best price.</textarea>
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
                        text: 'Check out this amazing product from Exvora Elights',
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
