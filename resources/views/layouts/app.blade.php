<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Exvora Elights - Premium Stailness Steel Products')</title>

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
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img class="shadow rounded m-1" src="{{ asset('assets/brand/logo.png') }}" alt="Exvora Elights"
                    width="120">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                            href="{{ route('about') }}">About Us</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('products*') ? 'active' : '' }}"
                            href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown">
                            Products
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('products.index') }}">
                                    <i class="fas fa-th-large me-2"></i>All Products
                                </a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            @php
                                $navCategories = \App\Models\ProductCategory::where('status', true)
                                    ->withCount('products')
                                    ->having('products_count', '>', 0)
                                    ->orderBy('name')
                                    ->take(8)
                                    ->get();
                            @endphp

                            @forelse($navCategories as $category)
                                <li><a class="dropdown-item" href="{{ route('products.category', $category->id) }}">
                                        <i class="fas fa-tag me-2 text-muted"></i>{{ $category->name }}
                                        <small class="text-muted ms-2">({{ $category->products_count }})</small>
                                    </a></li>
                            @empty
                                <li><a class="dropdown-item" href="{{ route('products.index') }}?category=pooja-thali">
                                        <i class="fas fa-om me-2 text-muted"></i>Pooja Thali Sets
                                    </a></li>
                                <li><a class="dropdown-item"
                                        href="{{ route('products.index') }}?category=incense-burners">
                                        <i class="fas fa-fire me-2 text-muted"></i>Incense Burners
                                    </a></li>
                                <li><a class="dropdown-item"
                                        href="{{ route('products.index') }}?category=copper-items">
                                        <i class="fas fa-coins me-2 text-muted"></i>Copper Items
                                    </a></li>
                                <li><a class="dropdown-item" href="{{ route('products.index') }}?category=steel-items">
                                        <i class="fas fa-utensils me-2 text-muted"></i>Steel Items
                                    </a></li>
                            @endforelse

                            @if ($navCategories->count() >= 8)
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-primary" href="{{ route('products.index') }}">
                                        <i class="fas fa-arrow-right me-2"></i>View All Categories
                                    </a></li>
                            @endif
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                            href="{{ route('contact') }}">Contact Us</a>
                    </li>
                </ul>

                <div class="contact-buttons">
                    <a href="mailto:info.exvoraelite@gmail.com" class="btn btn-contact btn-email">
                        <i class="fas fa-envelope me-1"></i> Email
                    </a>
                    <a href="sms:+919004432488" class="btn btn-contact btn-sms">
                        <i class="fas fa-sms me-1"></i> SMS
                    </a>

                    {{-- @auth
                        <div class="dropdown">
                            <button class="btn btn-contact btn-admin dropdown-toggle" type="button" id="adminDropdown"
                                data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                                    </a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.products.index') }}">
                                        <i class="fas fa-box me-2"></i> Products
                                    </a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.prospects.index') }}">
                                        <i class="fas fa-users me-2"></i> Prospects
                                    </a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-contact btn-login">
                            <i class="fas fa-key me-1"></i> Login
                        </a>
                    @endauth --}}

                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#searchModal">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('website.components.footer')

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/919004432488" class="whatsapp-float" target="_blank" title="WhatsApp Us">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Search Modal -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Search Products</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('products.search') }}" method="GET">
                        <div class="mb-3">
                            <input type="text" class="form-control form-control-lg search-input" name="q"
                                placeholder="Search for products, categories, materials..." autocomplete="off"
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
                                        <option value="pooja-thali">Pooja Thali Sets</option>
                                        <option value="incense-burners">Incense Burners</option>
                                        <option value="copper-items">Copper Items</option>
                                        <option value="steel-items">Steel Items</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Material</label>
                                <select class="form-select" name="material">
                                    <option value="">All Materials</option>
                                    <option value="brass">Brass</option>
                                    <option value="copper">Copper</option>
                                    <option value="stainless-steel">Stainless Steel</option>
                                    <option value="german-silver">German Silver</option>
                                    <option value="iron">Iron</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-search me-2"></i>Search Products
                        </button>
                    </form>

                    <!-- Popular Searches -->
                    <div class="mt-4">
                        <h6 class="text-muted mb-3">Popular Searches</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @if ($searchCategories->count() > 0)
                                @foreach ($searchCategories->take(5) as $category)
                                    <a href="{{ route('products.search') }}?category={{ $category->id }}"
                                        class="btn btn-outline-secondary btn-sm">
                                        {{ $category->name }}
                                    </a>
                                @endforeach
                            @else
                                <a href="{{ route('products.search') }}?q=pooja"
                                    class="btn btn-outline-secondary btn-sm">Pooja Items</a>
                                <a href="{{ route('products.search') }}?q=copper"
                                    class="btn btn-outline-secondary btn-sm">Copper Items</a>
                                <a href="{{ route('products.search') }}?q=steel"
                                    class="btn btn-outline-secondary btn-sm">Steel Items</a>
                            @endif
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
        });
    </script>

    @stack('scripts')
</body>

</html>