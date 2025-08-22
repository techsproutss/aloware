<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aloware - Premium Tri-Ply Stainless Steel Cookware')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/website/css/style.css') }}">

    @stack('styles')
</head>

<body>
    <!-- Navigation -->
    @include('website.components.navbar')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('website.components.footer')

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/917428862447" class="whatsapp-float" target="_blank" title="WhatsApp Us">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Search Modal -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Search Aloware Products</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('products.search') }}" method="GET">
                        <div class="mb-3">
                            <input type="text" class="form-control form-control-lg search-input" name="q"
                                placeholder="Search for cookware, pressure cookers, kadhai, fry pans..." autocomplete="off"
                                required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label small">Category</label>
                                <select class="form-select" name="category">
                                    <option value="">All Categories</option>
                                    @php
                                        $searchCategories = \App\Models\ProductCategory::where('status', true)
                                            ->withCount('products')
                                            ->having('products_count', '>', 0)
                                            ->orderBy('name')
                                            ->get();
                                    @endphp

                                    @forelse($searchCategories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}
                                            ({{ $category->products_count }})</option>
                                    @empty
                                        <option value="classic-cookers">Classic Cookers</option>
                                        <option value="contura-cookers">Contura Cookers</option>
                                        <option value="kadhai-collection">Kadhai Collection</option>
                                        <option value="fry-pans">Fry Pans</option>
                                        <option value="sauce-pans">Sauce Pans</option>
                                        <option value="tope-collection">Tope Collection</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Construction Type</label>
                                <select class="form-select" name="material">
                                    <option value="">All Types</option>
                                    <option value="tri-ply">Tri-Ply Stainless Steel</option>
                                    <option value="pressure-cooker">Pressure Cooker</option>
                                    <option value="aluminum-core">Aluminum Core</option>
                                    <option value="stainless-steel">Stainless Steel</option>
                                    <option value="induction-compatible">Induction Compatible</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-search me-2"></i>Search Cookware
                        </button>
                    </form>

                    <!-- Popular Searches -->
                    <div class="mt-4">
                        <h6 class="text-muted mb-3">Popular Searches</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @if ($searchCategories->count() > 0)
                                @foreach ($searchCategories->take(6) as $category)
                                    <a href="{{ route('products.search') }}?category={{ $category->id }}"
                                        class="btn btn-outline-secondary btn-sm">
                                        {{ $category->name }}
                                    </a>
                                @endforeach
                            @else
                                <a href="{{ route('products.search') }}?q=pressure cooker"
                                    class="btn btn-outline-secondary btn-sm">Pressure Cookers</a>
                                <a href="{{ route('products.search') }}?q=kadhai"
                                    class="btn btn-outline-secondary btn-sm">Kadhai</a>
                                <a href="{{ route('products.search') }}?q=fry pan"
                                    class="btn btn-outline-secondary btn-sm">Fry Pans</a>
                                <a href="{{ route('products.search') }}?q=tri-ply"
                                    class="btn btn-outline-secondary btn-sm">Tri-Ply</a>
                                <a href="{{ route('products.search') }}?q=tope"
                                    class="btn btn-outline-secondary btn-sm">Tope</a>
                                <a href="{{ route('products.search') }}?q=sauce pan"
                                    class="btn btn-outline-secondary btn-sm">Sauce Pans</a>
                            @endif
                        </div>
                    </div>

                    <!-- Quick Filter Tags -->
                    <div class="mt-3">
                        <h6 class="text-muted mb-3">Quick Filters</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('products.search') }}?material=tri-ply"
                                class="btn btn-outline-info btn-sm">
                                <i class="fas fa-layer-group me-1"></i>Tri-Ply
                            </a>
                            <a href="{{ route('products.search') }}?material=induction-compatible"
                                class="btn btn-outline-success btn-sm">
                                <i class="fas fa-fire me-1"></i>Induction Compatible
                            </a>
                            <a href="{{ route('products.search') }}?q=dishwasher safe"
                                class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-tint me-1"></i>Dishwasher Safe
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Enquiry Modals -->
    {{-- @include('partials.enquiry-modals') --}}

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    {{-- <script src="{{ asset('assets/website/js/main.js') }}"></script> --}}

    <!-- Essential JavaScript -->
    <script>
        // CSRF Token Setup
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}'
        };

        // Auto-hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert-success, .alert-info');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                if (bsAlert) bsAlert.close();
            });
        }, 5000);

        // Search form loading state
        document.addEventListener('DOMContentLoaded', function() {
            const searchForm = document.querySelector('#searchModal form');
            if (searchForm) {
                searchForm.addEventListener('submit', function() {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2"></span>Searching...';
                    submitBtn.disabled = true;
                });
            }

            // Add search suggestions functionality
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const query = this.value.toLowerCase();
                    if (query.length > 2) {
                        // Add real-time search suggestions here if needed
                        console.log('Searching for:', query);
                    }
                });
            }
        });

        // Enhanced search tracking
        function trackSearch(query, category = '', material = '') {
            if (typeof gtag !== 'undefined') {
                gtag('event', 'search', {
                    'search_term': query,
                    'category': category,
                    'material': material
                });
            }
            console.log('Search tracked:', { query, category, material });
        }
    </script>

    @stack('scripts')
</body>

</html>