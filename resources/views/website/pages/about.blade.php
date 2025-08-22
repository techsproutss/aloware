@extends('layouts.app')

@section('title', 'About Us - Aloware | Premium Tri-Ply Stainless Steel Cookware Manufacturers')

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">About Us</li>
            </ol>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="py-5 bg-primary-blue text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="mb-3 text-white">About Aloware</h1>
                    <p class="lead mb-0">Crafting Excellence in Every Kitchen with Premium Tri-Ply Cookware</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <i class="fas fa-utensils fa-4x text-gold"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Company Overview -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4">
                    <h2 class="mb-4">Our <span class="text-gold">Story</span></h2>
                    <p class="lead">At Aloware, we redefine kitchen experiences with cookware that blends innovation, 
                        durability and style. Based in Gorakhpur, Uttar Pradesh, we are proud manufacturers of premium 
                        tri-ply stainless steel cookware.</p>

                    <p>Our journey began with a simple vision: to create exceptional cookware that ensures effortless 
                        cooking, combining safety, efficiency and aesthetic appeal to bring joy to every meal. Today, 
                        we have established ourselves as a trusted name in the cookware industry, designed for modern 
                        homes and professional kitchens alike.</p>

                    <p>We specialize in manufacturing premium tri-ply stainless steel cookware including pressure cookers 
                        (Classic and Contura series), kadhai collections, fry pans, sauce pans, and tope collections. 
                        Our products ensure effortless cooking with 3-layer construction featuring stainless steel + 
                        aluminum core for faster, even heating.</p>

                    <div class="row mt-4">
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="text-primary-blue mb-2">20+</h3>
                                <p class="mb-0">Products</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="text-primary-blue mb-2">1000+</h3>
                                <p class="mb-0">Happy Customers</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <img src="{{ asset('assets/brand/logo.png') }}" alt="Aloware Cookware Manufacturing"
                        class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="h-100 p-4 bg-white rounded shadow">
                        <div class="text-center mb-4">
                            <i class="fas fa-bullseye fa-3x text-primary-blue mb-3"></i>
                            <h3>Our Mission</h3>
                        </div>
                        <p class="text-center">To create exceptional tri-ply stainless steel cookware that enhances cooking 
                            experiences while maintaining the highest standards of quality, safety, and innovation. We strive 
                            to bring joy to every meal through cookware that combines premium craftsmanship with modern 
                            technology for effortless cooking.</p>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="h-100 p-4 bg-white rounded shadow">
                        <div class="text-center mb-4">
                            <i class="fas fa-eye fa-3x text-gold mb-3"></i>
                            <h3>Our Vision</h3>
                        </div>
                        <p class="text-center">To become the world's most trusted brand for premium tri-ply cookware, 
                            recognized for our commitment to quality, innovation, and customer satisfaction. We envision 
                            Aloware products in every modern kitchen, enabling home cooks and professional chefs to create 
                            culinary masterpieces with confidence and ease.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="py-5">
        <div class="container">
            <div class="section-title">
                <h2>Our Core <span>Values</span></h2>
                <p>The principles that guide everything we do</p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-award fa-3x text-primary-blue"></i>
                        </div>
                        <h5>Premium Quality</h5>
                        <p>Made with precision and high-quality materials for exceptional performance and durability.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-layer-group fa-3x text-gold"></i>
                        </div>
                        <h5>Innovative Design</h5>
                        <p>Engineered for performance and durability with tri-ply construction for even heat distribution.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-shield-alt fa-3x text-primary-blue"></i>
                        </div>
                        <h5>Sustainable & Safe</h5>
                        <p>Non-toxic, food-grade materials for a healthier kitchen and environmentally responsible practices.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-handshake fa-3x text-gold"></i>
                        </div>
                        <h5>Customer First</h5>
                        <p>Building trust through honest business practices and exceptional customer service.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Manufacturing Process -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-title">
                <h2>Our Manufacturing <span>Process</span></h2>
                <p>From concept to creation - how we craft premium tri-ply cookware</p>
            </div>

            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="bg-white p-4 rounded shadow h-100">
                        <div class="text-center mb-3">
                            <div class="bg-primary-blue text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px;">
                                <span class="h4 mb-0">1</span>
                            </div>
                        </div>
                        <h5 class="text-center mb-3">Design & Engineering</h5>
                        <p class="text-center">Our expert engineers design cookware with ergonomic features and optimal 
                            heat distribution patterns for superior cooking performance.</p>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="bg-white p-4 rounded shadow h-100">
                        <div class="text-center mb-3">
                            <div class="bg-gold text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px;">
                                <span class="h4 mb-0">2</span>
                            </div>
                        </div>
                        <h5 class="text-center mb-3">Material Selection</h5>
                        <p class="text-center">We use only premium SS 304 food-grade stainless steel interior with 
                            pure aluminum core and SS 430 magnetic exterior for optimal performance.</p>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="bg-white p-4 rounded shadow h-100">
                        <div class="text-center mb-3">
                            <div class="bg-primary-blue text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px;">
                                <span class="h4 mb-0">3</span>
                            </div>
                        </div>
                        <h5 class="text-center mb-3">Tri-Ply Construction</h5>
                        <p class="text-center">Our advanced tri-ply technology bonds three layers together for 
                            uniform heat distribution without hotspots and energy-efficient cooking.</p>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="bg-white p-4 rounded shadow h-100">
                        <div class="text-center mb-3">
                            <div class="bg-gold text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px;">
                                <span class="h4 mb-0">4</span>
                            </div>
                        </div>
                        <h5 class="text-center mb-3">Quality Testing</h5>
                        <p class="text-center">Every product undergoes rigorous quality checks including heat distribution 
                            tests, safety valve testing for cookers, and finish quality inspection.</p>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="bg-white p-4 rounded shadow h-100">
                        <div class="text-center mb-3">
                            <div class="bg-primary-blue text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px;">
                                <span class="h4 mb-0">5</span>
                            </div>
                        </div>
                        <h5 class="text-center mb-3">Finishing & Polish</h5>
                        <p class="text-center">Professional mirror polishing and brushed finishes enhance both 
                            appearance and functionality while ensuring easy maintenance.</p>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="bg-white p-4 rounded shadow h-100">
                        <div class="text-center mb-3">
                            <div class="bg-gold text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px;">
                                <span class="h4 mb-0">6</span>
                            </div>
                        </div>
                        <h5 class="text-center mb-3">Packaging & Delivery</h5>
                        <p class="text-center">Products are carefully packaged with protective materials and 
                            delivered through our reliable network including Amazon and Flipkart.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Certifications & Achievements -->
    <section class="py-5">
        <div class="container">
            <div class="section-title">
                <h2>Certifications & <span>Achievements</span></h2>
                <p>Recognition of our commitment to quality and excellence</p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4 bg-light rounded">
                        <i class="fas fa-certificate fa-3x text-primary-blue mb-3"></i>
                        <h5>ISO Certified</h5>
                        <p class="mb-0">Quality Management System Certification</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4 bg-light rounded">
                        <i class="fas fa-award fa-3x text-gold mb-3"></i>
                        <h5>Premium Quality</h5>
                        <p class="mb-0">Recognized for outstanding product quality</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4 bg-light rounded">
                        <i class="fas fa-shield-alt fa-3x text-primary-blue mb-3"></i>
                        <h5>Food Grade Safe</h5>
                        <p class="mb-0">Certified food-grade stainless steel materials</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4 bg-light rounded">
                        <i class="fas fa-star fa-3x text-gold mb-3"></i>
                        <h5>Customer Trusted</h5>
                        <p class="mb-0">Consistently high customer satisfaction ratings</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-title">
                <h2>Meet Our <span>Team</span></h2>
                <p>The passionate professionals behind Aloware</p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="text-center p-4 bg-white rounded shadow">
                        <img src="{{ asset('images/team/founder.jpg') }}" alt="Founder" class="rounded-circle mb-3"
                            style="width: 120px; height: 120px; object-fit: cover;">
                        <h5>Rakesh Kumar</h5>
                        <p class="text-muted">Founder & CEO</p>
                        <p class="small">With over 15 years of experience in cookware manufacturing, Rakesh leads Aloware 
                            with vision and dedication to premium quality tri-ply cookware.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="text-center p-4 bg-white rounded shadow">
                        <img src="{{ asset('images/team/engineer.jpg') }}" alt="Head Engineer"
                            class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                        <h5>Anita Sharma</h5>
                        <p class="text-muted">Chief Engineer</p>
                        <p class="small">Anita specializes in tri-ply technology and ensures our cookware meets the 
                            highest performance standards for modern kitchens.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="text-center p-4 bg-white rounded shadow">
                        <img src="{{ asset('images/team/quality.jpg') }}" alt="Quality Manager"
                            class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                        <h5>Suresh Singh</h5>
                        <p class="text-muted">Quality Assurance Manager</p>
                        <p class="small">Suresh ensures every Aloware product meets our stringent quality standards 
                            through comprehensive testing and quality control processes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Company Stats -->
    <section class="py-5 bg-primary-blue text-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <h2 class="mb-2 text-white">10+</h2>
                    <p class="mb-0">Years of Experience</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h2 class="mb-2 text-white">20+</h2>
                    <p class="mb-0">Product Varieties</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h2 class="mb-2 text-white">6</h2>
                    <p class="mb-0">Product Categories</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h2 class="mb-2 text-white">25+</h2>
                    <p class="mb-0">Skilled Craftsmen</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="mb-3">Ready to Work With Us?</h3>
                    <p class="mb-0">Whether you need premium cookware for your home kitchen or bulk orders for your 
                        business, we're here to help you find the perfect tri-ply stainless steel solutions.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-envelope me-2"></i>Contact Us
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-utensils me-2"></i>View Products
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Counter animation for stats
        document.addEventListener('DOMContentLoaded', function() {
            const stats = document.querySelectorAll('.bg-primary-blue h2');

            const animateCounter = (element) => {
                const target = parseInt(element.textContent.replace(/\D/g, ''));
                const increment = target / 100;
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    element.textContent = Math.floor(current) + '+';
                }, 20);
            };

            // Intersection Observer for stats animation
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            });

            stats.forEach(stat => observer.observe(stat));
        });

        // Smooth reveal animations
        const revealElements = document.querySelectorAll('.section-title, .p-4');
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '0';
                    entry.target.style.transform = 'translateY(30px)';
                    entry.target.style.transition = 'opacity 0.6s ease, transform 0.6s ease';

                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, 100);

                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });

        revealElements.forEach(el => revealObserver.observe(el));
    </script>
@endpush