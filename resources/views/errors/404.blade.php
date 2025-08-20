@extends('layouts.app')

@section('title', $title ?? 'Page Not Found - Metal Krafts')

@section('content')
<!-- 404 Error Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="error-404">
                    <div class="mb-4">
                        <h1 class="display-1 text-primary-blue fw-bold">404</h1>
                        <h2 class="h4 text-dark mb-3">{{ $message ?? 'Oops! Page Not Found' }}</h2>
                        <p class="text-muted mb-4">
                            The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
                        </p>
                    </div>
                    
                    <div class="mb-4">
                        <img src="{{ asset('images/404-illustration.svg') }}" alt="Page Not Found" 
                             class="img-fluid" style="max-height: 300px;"
                             onerror="this.style.display='none'">
                    </div>
                    
                    <div class="error-actions">
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg me-3">
                            <i class="fas fa-home me-2"></i>Go to Home
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg me-3">
                            <i class="fas fa-shopping-bag me-2"></i>View Products
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-warning btn-lg">
                            <i class="fas fa-envelope me-2"></i>Contact Us
                        </a>
                    </div>
                    
                    <div class="mt-5">
                        <h5 class="mb-3">Quick Links</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><a href="{{ route('products.category', 'pooja-thali') }}" class="text-decoration-none">Pooja Thali Sets</a></li>
                                    <li class="mb-2"><a href="{{ route('products.category', 'incense-burners') }}" class="text-decoration-none">Incense Burners</a></li>
                                    <li class="mb-2"><a href="{{ route('products.category', 'copper-items') }}" class="text-decoration-none">Copper Items</a></li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><a href="{{ route('about') }}" class="text-decoration-none">About Us</a></li>
                                    <li class="mb-2"><a href="{{ route('contact') }}" class="text-decoration-none">Contact Us</a></li>
                                    <li class="mb-2"><a href="{{ route('products.search') }}" class="text-decoration-none">Search Products</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.error-404 {
    padding: 50px 0;
}

.error-404 .display-1 {
    font-size: 8rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
}

.error-actions .btn {
    margin-bottom: 10px;
}

@media (max-width: 768px) {
    .error-404 .display-1 {
        font-size: 6rem;
    }
    
    .error-actions .btn {
        display: block;
        width: 100%;
        margin-bottom: 15px;
    }
}
</style>
@endpush