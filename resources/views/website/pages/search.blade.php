@extends('layouts.app')

@section('title', 'Search Results for "{{ $query }}" - Aloware')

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
                        <p class="lead mb-0">Enter a search term to find cookware products</p>
                    @endif
                </div>
                <div class="col-lg-4">
                    <div class="search-box position-relative">
                        <form action="{{ route('products.search') }}" method="GET" class="d-flex">
                            <input type="text" class="form-control search-input" name="q"
                                placeholder="Search cookware..." value="{{ $query }}">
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
                                        <div class="price">₹ 1,200 - 3,500 / Piece</div>
                                        <div class="moq">1 Piece (MOQ)</div>
                                        <div class="mb-2">
                                            <span class="business-type">Manufacturer</span>
                                            <span class="badge bg-success ms-2">Tri-Ply</span>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button class="btn btn-primary btn-sm flex-fill"
                                                onclick="showEnquiryModal(1, '{{ $product->name }}', '₹ 1,200 - 3,500')">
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
                        <p>We couldn't find any cookware products matching "<strong>{{ $query }}</strong>"</p>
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
                                <h4 class="mb-4">Search Our Cookware Collection</h4>
                                <p class="text-muted mb-4">Enter keywords to find the premium tri-ply cookware you're looking for</p>
                            </div>

                            <div class="bg-light p-4 rounded">
                                <h5 class="mb-3">Search Tips:</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Try product names like
                                        "Pressure Cooker", "Kadhai", "Fry Pan"</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Search by type like
                                        "Classic Cooker", "Contura", "Tri-Ply"</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Use features like
                                        "Induction", "Dishwasher Safe", "Stainless Steel"</li>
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
                            <a href="{{ route('products.search', ['q' => 'pressure cooker']) }}"
                                class="btn btn-outline-primary btn-sm">Pressure Cooker</a>
                            <a href="{{ route('products.search', ['q' => 'kadhai']) }}"
                                class="btn btn-outline-primary btn-sm">Kadhai</a>
                            <a href="{{ route('products.search', ['q' => 'fry pan']) }}"
                                class="btn btn-outline-primary btn-sm">Fry Pan</a>
                            <a href="{{ route('products.search', ['q' => 'sauce pan']) }}"
                                class="btn btn-outline-primary btn-sm">Sauce Pan</a>
                            <a href="{{ route('products.search', ['q' => 'tope']) }}"
                                class="btn btn-outline-primary btn-sm">Tope</a>
                            <a href="{{ route('products.search', ['q' => 'tri-ply']) }}"
                                class="btn btn-outline-primary btn-sm">Tri-Ply</a>
                            <a href="{{ route('products.search', ['q' => 'induction']) }}"
                                class="btn btn-outline-primary btn-sm">Induction Compatible</a>
                            <a href="{{ route('products.search', ['q' => 'contura']) }}"
                                class="btn btn-outline-primary btn-sm">Contura Series</a>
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
                <p>Explore our cookware categories to find exactly what you need</p>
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

        // Enhanced enquiry modal function
        function showEnquiryModal(productId, productName, price) {
            document.getElementById('enquiry_product_id').value = productId;
            document.getElementById('enquiry_product_name').textContent = productName;
            document.getElementById('enquiry_price').textContent = price;
            
            // Pre-fill some values for cookware
            document.getElementById('enquiry_quantity').value = 1;
            
            const modal = new bootstrap.Modal(document.getElementById('enquiryModal'));
            modal.show();
        }
    </script>
@endpush