<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center py-2" href="{{ route('home') }}">
            <img src="{{ asset('assets/brand/logo.png') }}" alt="Aloware" width="45" height="45" class="me-2">
            <div>
                <span class="fw-bold text-dark fs-5">Aloware</span>
                <small class="d-block text-muted" style="font-size: 0.75rem; line-height: 1;">Premium Cookware</small>
            </div>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0 p-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Main Navigation -->
            <ul class="navbar-nav me-auto ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link fw-medium px-3 py-2 {{ request()->routeIs('home') ? 'active text-primary' : 'text-dark' }}"
                        href="{{ route('home') }}">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium px-3 py-2 {{ request()->routeIs('about') ? 'active text-primary' : 'text-dark' }}"
                        href="{{ route('about') }}">
                        About Us
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-medium px-3 py-2 {{ request()->routeIs('products*') ? 'active text-primary' : 'text-dark' }}"
                        href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Products
                    </a>
                    <ul class="dropdown-menu border-0 shadow-lg mt-2" style="min-width: 280px;">
                        <li class="px-3 py-2">
                            <h6 class="dropdown-header text-primary fw-bold mb-2 px-0">
                                <i class="fas fa-utensils me-2"></i>Our Cookware Collection
                            </h6>
                        </li>
                        <li><a class="dropdown-item py-2 px-3 rounded mx-2" href="{{ route('products.index') }}">
                                <i class="fas fa-th-large me-2 text-primary"></i>
                                <span class="fw-medium">All Products</span>
                            </a></li>
                        <li><hr class="dropdown-divider my-2"></li>

                        @php
                            $navCategories = \App\Models\ProductCategory::where('status', true)
                                ->withCount('products')
                                ->having('products_count', '>', 0)
                                ->orderBy('name')
                                ->take(6)
                                ->get();
                        @endphp

                        @forelse($navCategories as $category)
                            <li><a class="dropdown-item py-2 px-3 rounded mx-2" href="{{ route('products.category', $category->id) }}">
                                    <i class="fas fa-utensils me-2 text-muted"></i>
                                    <span>{{ $category->name }}</span>
                                    <small class="text-muted ms-auto">({{ $category->products_count }})</small>
                                </a></li>
                        @empty
                            <li><a class="dropdown-item py-2 px-3 rounded mx-2" href="{{ route('products.index') }}?category=classic-cookers">
                                    <i class="fas fa-utensils me-2 text-muted"></i>Classic Cookers
                                </a></li>
                            <li><a class="dropdown-item py-2 px-3 rounded mx-2" href="{{ route('products.index') }}?category=contura-cookers">
                                    <i class="fas fa-utensils me-2 text-muted"></i>Contura Cookers
                                </a></li>
                            <li><a class="dropdown-item py-2 px-3 rounded mx-2" href="{{ route('products.index') }}?category=kadhai-collection">
                                    <i class="fas fa-circle me-2 text-muted"></i>Kadhai Collection
                                </a></li>
                            <li><a class="dropdown-item py-2 px-3 rounded mx-2" href="{{ route('products.index') }}?category=fry-pans">
                                    <i class="fas fa-circle me-2 text-muted"></i>Fry Pans
                                </a></li>
                            <li><a class="dropdown-item py-2 px-3 rounded mx-2" href="{{ route('products.index') }}?category=sauce-pans">
                                    <i class="fas fa-utensils me-2 text-muted"></i>Sauce Pans
                                </a></li>
                            <li><a class="dropdown-item py-2 px-3 rounded mx-2" href="{{ route('products.index') }}?category=tope-collection">
                                    <i class="fas fa-utensils me-2 text-muted"></i>Tope Collection
                                </a></li>
                        @endforelse

                        @if ($navCategories->count() >= 6)
                            <li><hr class="dropdown-divider my-2"></li>
                            <li><a class="dropdown-item py-2 px-3 rounded mx-2 text-primary fw-medium" href="{{ route('products.index') }}">
                                    <i class="fas fa-arrow-right me-2"></i>View All Categories
                                </a></li>
                        @endif
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium px-3 py-2 {{ request()->routeIs('contact') ? 'active text-primary' : 'text-dark' }}"
                        href="{{ route('contact') }}">
                        Contact Us
                    </a>
                </li>
            </ul>

            <!-- Right Side Actions -->
            <div class="d-flex align-items-center gap-2">
                <!-- Search Button -->
                <button class="btn btn-outline-secondary btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#searchModal"
                        title="Search Products">
                    <i class="fas fa-search"></i>
                    <span class="d-none d-md-inline ms-1">Search</span>
                </button>

                <!-- Contact Info (Desktop Only) -->
                <div class="d-none d-lg-flex align-items-center text-muted me-3">
                    <i class="fas fa-phone me-2 text-primary"></i>
                    <a href="tel:+917428862447" class="text-decoration-none text-dark fw-medium">
                        +91 74288 62447
                    </a>
                </div>

                <!-- Admin/Login Section -->
                @auth
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle px-3 py-2" type="button" id="adminDropdown"
                                data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i>
                            <span class="d-none d-md-inline">{{ Str::limit(Auth::user()->name, 15) }}</span>
                            <span class="d-md-none">Admin</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2" style="min-width: 200px;">
                            <li class="px-3 py-2">
                                <h6 class="dropdown-header text-primary fw-bold mb-2 px-0">
                                    <i class="fas fa-user-cog me-2"></i>Admin Panel
                                </h6>
                            </li>
                            <li><a class="dropdown-item py-2 px-3 rounded mx-2" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-2 text-muted"></i> Dashboard
                                </a></li>
                            <li><a class="dropdown-item py-2 px-3 rounded mx-2" href="{{ route('admin.products.index') }}">
                                    <i class="fas fa-utensils me-2 text-muted"></i> Products
                                </a></li>
                            <li><a class="dropdown-item py-2 px-3 rounded mx-2" href="{{ route('admin.prospects.index') }}">
                                    <i class="fas fa-users me-2 text-muted"></i> Prospects
                                </a></li>
                            <li><hr class="dropdown-divider my-2"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline w-100">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 px-3 rounded mx-2 text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary px-3 py-2">
                        <i class="fas fa-sign-in-alt me-1"></i>
                        <span class="d-none d-md-inline">Admin Login</span>
                        <span class="d-md-none">Login</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<style>
/* Professional Navbar Styles */
.navbar {
    border-bottom: 1px solid rgba(0,0,0,0.1);
    background: linear-gradient(180deg, #ffffff 0%, #fafafa 100%) !important;
}

.navbar-brand {
    transition: transform 0.2s ease;
}

.navbar-brand:hover {
    transform: translateY(-1px);
}

.nav-link {
    position: relative;
    transition: all 0.3s ease;
    border-radius: 6px;
}

.nav-link:hover {
    background-color: rgba(220, 38, 38, 0.1);
    color: #dc2626 !important;
}

.nav-link.active {
    background-color: rgba(220, 38, 38, 0.1);
    font-weight: 600;
}

/* Dropdown Enhancements */
.dropdown-menu {
    border-radius: 12px;
    padding: 0.5rem;
    background: white;
}

.dropdown-item {
    border-radius: 8px;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
}

.dropdown-item:hover {
    background-color: rgba(220, 38, 38, 0.1);
    color: #dc2626;
    transform: translateX(4px);
}

.dropdown-header {
    border-bottom: 1px solid rgba(0,0,0,0.1);
    margin-bottom: 0.5rem;
    padding-bottom: 0.5rem;
}

/* Button Styling */
.btn {
    border-radius: 8px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.btn-primary {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    border: none;
}

.btn-outline-primary {
    border-color: #dc2626;
    color: #dc2626;
}

.btn-outline-primary:hover {
    background: #dc2626;
    border-color: #dc2626;
}

.btn-outline-secondary {
    border-color: #e5e7eb;
    color: #6b7280;
}

.btn-outline-secondary:hover {
    background: #f3f4f6;
    border-color: #d1d5db;
    color: #374151;
}

/* Mobile Improvements */
@media (max-width: 991.98px) {
    .navbar-collapse {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(0,0,0,0.1);
    }
    
    .nav-link {
        margin: 0.25rem 0;
    }
    
    .dropdown-menu {
        border: none;
        box-shadow: none;
        background: #f8f9fa;
        margin-left: 1rem;
    }
}

/* Professional Touch */
.text-primary {
    color: #dc2626 !important;
}

.shadow-lg {
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.sticky-top {
    z-index: 1020;
}

/* Smooth Animations */
* {
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.navbar-toggler:focus {
    box-shadow: none;
}

.dropdown-toggle::after {
    transition: transform 0.3s ease;
}

.dropdown-toggle[aria-expanded="true"]::after {
    transform: rotate(180deg);
}
</style>