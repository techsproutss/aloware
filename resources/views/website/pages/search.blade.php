@extends('layouts.app')

@section('title', 'Search Results for "{{ $query }}" - Exvora Elite')

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                <li class="breadcrumb-item active">Search Results</li>
            </ol>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="py-5 bg-primary-blue text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="mb-3">Search Results</h1>
                    @if ($query)
                        <p class="lead mb-0">Results for "<span class="search-term text-gold">{{ $query }}</span>"
                        </p>
                    @else
                        <p class="lead mb-0">Enter a search term to find products</p>
                    @endif
                </div>
                <div class="col-lg-4">
                    <div class="search-box position-relative">
                        <form action="{{ route('products.search') }}" method="GET" class="d-flex">
                            <input type="text" class="form-control search-input" name="q"
                                placeholder="Search products..." value="{{ $query }}">
                            <button class="btn btn-warning ms-2" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Results -->
    <section class="py-5">
        <div class="container">
            @if ($query && $results->count() > 0)
                <div class="search-results">
                    <div class="row mb-4">
                        <div class="col-12">
                            <h4>Found {{ $results->count() }} result{{ $results->count() > 1 ? 's' : '' }} for
                                "{{ $query }}"</h4>
                        </div>
                    </div>

                    <div class="row">
                        @foreach ($results as $product)
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="product-card">
                                    <img src="{{ asset('images/products/' . $product->slug . '.jpg') }}"
                                        class="card-img-top" alt="{{ $product->name }}"
                                        onerror="this.src='{{ asset('images/products/placeholder.jpg') }}'">

                                    <div class="card-body">
                                        <h5 class="card-title">{{ $product->name }}</h5>
                                        <div class="price">₹ 500 - 1,500 / Piece</div>
                                        <div class="moq">25 Piece (MOQ)</div>
                                        <div class="mb-2">
                                            <span class="business-type">Manufacturer</span>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button class="btn btn-primary btn-sm flex-fill"
                                                onclick="showEnquiryModal(1, '{{ $product->name }}', '₹ 500 - 1,500')">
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
                </div>
            @elseif($query)
                <!-- No Results Found -->
                <div class="search-results">
                    <div class="no-results">
                        <i class="fas fa-search"></i>
                        <h4>No Results Found</h4>
                        <p>We couldn't find any products matching "<strong>{{ $query }}</strong>"</p>
                        <p class="text-muted">Try searching with different keywords or browse our categories below.</p>

                        <div class="mt-4">
                            <a href="{{ route('products.index') }}" class="btn btn-primary me-3">
                                <i class="fas fa-th-large me-2"></i>View All Products
                            </a>
                            <button class="btn btn-outline-primary"
                                onclick="document.querySelector('input[name=q]').focus()">
                                <i class="fas fa-search me-2"></i>Try Another Search
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <!-- Search Tips -->
                <div class="search-results">
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <div class="text-center">
                                <h4 class="mb-4">Search Our Products</h4>
                                <p class="text-muted mb-4">Enter keywords to find the products you're looking for</p>
                            </div>

                            <div class="bg-light p-4 rounded">
                                <h5 class="mb-3">Search Tips:</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Try product names like
                                        "Pooja Thali", "Incense Burner"</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Search by material like
                                        "Brass", "Copper", "Steel"</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Use categories like
                                        "Kitchen", "Religious", "Decorative"</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Try shorter, more
                                        general terms for better results</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Popular Searches -->
    @if (!$query || $results->count() == 0)
        <section class="py-5 bg-light">
            <div class="container">
                <div class="section-title">
                    <h2>Popular <span>Searches</span></h2>
                    <p>Discover what other customers are looking for</p>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                            <a href="{{ route('products.search', ['q' => 'pooja thali']) }}"
                                class="btn btn-outline-primary btn-sm">Pooja Thali</a>
                            <a href="{{ route('products.search', ['q' => 'incense burner']) }}"
                                class="btn btn-outline-primary btn-sm">Incense Burner</a>
                            <a href="{{ route('products.search', ['q' => 'copper items']) }}"
                                class="btn btn-outline-primary btn-sm">Copper Items</a>
                            <a href="{{ route('products.search', ['q' => 'brass items']) }}"
                                class="btn btn-outline-primary btn-sm">Brass Items</a>
                            <a href="{{ route('products.search', ['q' => 'steel kadai']) }}"
                                class="btn btn-outline-primary btn-sm">Steel Kadai</a>
                            <a href="{{ route('products.search', ['q' => 'gift set']) }}"
                                class="btn btn-outline-primary btn-sm">Gift Set</a>
                            <a href="{{ route('products.search', ['q' => 'masala box']) }}"
                                class="btn btn-outline-primary btn-sm">Masala Box</a>
                            <a href="{{ route('products.search', ['q' => 'tea light']) }}"
                                class="btn btn-outline-primary btn-sm">Tea Light</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Product Categories -->
    <section class="py-5">
        <div class="container">
            <div class="section-title">
                <h2>Browse by <span>Category</span></h2>
                <p>Explore our product categories to find exactly what you need</p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/pooja-thali.jpg') }}" alt="Pooja Thali Sets">
                        <div class="card-body">
                            <h6>Pooja Thali Sets</h6>
                            <p class="small text-muted mb-3">Traditional and modern designs</p>
                            <a href="{{ route('products.category', 'pooja-thali') }}"
                                class="btn btn-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/incense-burners.jpg') }}" alt="Incense Burners">
                        <div class="card-body">
                            <h6>Incense Burners</h6>
                            <p class="small text-muted mb-3">Dhoop burners and holders</p>
                            <a href="{{ route('products.category', 'incense-burners') }}"
                                class="btn btn-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/copper-items.jpg') }}" alt="Copper Items">
                        <div class="card-body">
                            <h6>Copper Items</h6>
                            <p class="small text-muted mb-3">Health and traditional products</p>
                            <a href="{{ route('products.category', 'copper-items') }}"
                                class="btn btn-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/steel-items.jpg') }}" alt="Steel Items">
                        <div class="card-body">
                            <h6>Steel Items</h6>
                            <p class="small text-muted mb-3">Modern kitchen accessories</p>
                            <a href="{{ route('products.category', 'steel-items') }}"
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
                                    <option value="Kg">Kg</option>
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
                                placeholder="Tell us about your specific requirements..."></textarea>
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

@push('scripts')
    <script>
        // Highlight search terms in results
        document.addEventListener('DOMContentLoaded', function() {
            const searchTerm = '{{ $query }}';
            if (searchTerm) {
                highlightSearchTerms(searchTerm);
            }
        });

        function highlightSearchTerms(term) {
            const productTitles = document.querySelectorAll('.product-card .card-title');
            productTitles.forEach(title => {
                const regex = new RegExp(`(${term})`, 'gi');
                title.innerHTML = title.innerHTML.replace(regex, '<mark>$1</mark>');
            });
        }

        // Auto-focus search input on page load if no query
        @if (!$query)
            document.addEventListener('DOMContentLoaded', function() {
                const searchInput = document.querySelector('input[name="q"]');
                if (searchInput) {
                    searchInput.focus();
                }
            });
        @endif
    </script>
@endpush
