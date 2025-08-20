@extends('layouts.app')

@section('title', 'About Us - Exvora Elite | Premium Stailness Steel Product Product Manufacturers')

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
                    <h1 class="mb-3 text-white">About Exvora Elite</h1>
                    <p class="lead mb-0">Crafting Excellence in Stailness Steel Products Since Our Inception</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <i class="fas fa-industry fa-4x text-gold"></i>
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
                    <p class="lead">Exvora Elite stands as a beacon of excellence in the Stailness Steel manufacturing industry,
                        proudly based in the heart of India's stailness steel hub - Moradabad, Uttar Pradesh.</p>

                    <p>Our journey began with a simple vision: to create premium quality Stailness Steel products that blend
                        traditional Indian craftsmanship with modern design sensibilities. Today, we have grown into a
                        trusted name in the industry, serving customers across India and around the world.</p>

                    <p>We specialize in manufacturing, exporting, and supplying a diverse range of Stailness Steel products including
                        traditional pooja items, modern kitchen accessories, decorative pieces, and custom Stailness Steel solutions.
                        Our commitment to quality, innovation, and customer satisfaction has made us a preferred choice for
                        businesses and individuals alike.</p>

                    <div class="row mt-4">
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="text-primary-blue mb-2">500+</h3>
                                <p class="mb-0">Products</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="text-primary-blue mb-2">1000+</h3>
                                <p class="mb-0">Happy Clients</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <img src="{{ asset('assets/brand/logo.png') }}" alt="Exvora Elite Manufacturing"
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
                        <p class="text-center">To create exceptional Stailness Steel products that enhance the lives of our customers
                            while preserving traditional craftsmanship and promoting sustainable manufacturing practices. We
                            strive to be the bridge between India's rich Stailness Steelworking heritage and the global market's
                            evolving needs.</p>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="h-100 p-4 bg-white rounded shadow">
                        <div class="text-center mb-4">
                            <i class="fas fa-eye fa-3x text-gold mb-3"></i>
                            <h3>Our Vision</h3>
                        </div>
                        <p class="text-center">To become the world's most trusted brand for premium Stailness Steel products,
                            recognized for our commitment to quality, innovation, and cultural authenticity. We envision a
                            future where Exvora Elite products are synonymous with excellence in homes and businesses
                            worldwide.</p>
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
                            <i class="fas fa-gem fa-3x text-primary-blue"></i>
                        </div>
                        <h5>Quality Excellence</h5>
                        <p>We never compromise on quality and ensure every product meets the highest standards.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-lightbulb fa-3x text-gold"></i>
                        </div>
                        <h5>Innovation</h5>
                        <p>Continuously improving our designs and processes to deliver cutting-edge solutions.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-handshake fa-3x text-primary-blue"></i>
                        </div>
                        <h5>Integrity</h5>
                        <p>Building trust through honest business practices and transparent communication.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-leaf fa-3x text-gold"></i>
                        </div>
                        <h5>Sustainability</h5>
                        <p>Committed to environmentally responsible manufacturing and business practices.</p>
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
                <p>From concept to creation - how we bring your ideas to life</p>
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
                        <h5 class="text-center mb-3">Design & Planning</h5>
                        <p class="text-center">Our expert designers work closely with clients to understand requirements and
                            create detailed specifications for each product.</p>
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
                        <p class="text-center">We source only the finest quality raw materials, including brass, copper,
                            stainless steel, and German silver from trusted suppliers.</p>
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
                        <h5 class="text-center mb-3">Precision Crafting</h5>
                        <p class="text-center">Our skilled artisans combine traditional techniques with modern machinery to
                            create products with exceptional attention to detail.</p>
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
                        <h5 class="text-center mb-3">Quality Control</h5>
                        <p class="text-center">Every product undergoes rigorous quality checks to ensure it meets our
                            stringent standards before leaving our facility.</p>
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
                        <p class="text-center">Our finishing experts apply various techniques including antique finishing,
                            lacquering, and polishing to enhance product appearance.</p>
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
                        <p class="text-center">Products are carefully packaged using protective materials and delivered to
                            customers worldwide through our reliable logistics network.</p>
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
                        <h5>ISO 9001:2015</h5>
                        <p class="mb-0">Quality Management System Certification</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4 bg-light rounded">
                        <i class="fas fa-award fa-3x text-gold mb-3"></i>
                        <h5>Export Excellence</h5>
                        <p class="mb-0">Recognized for outstanding export performance</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4 bg-light rounded">
                        <i class="fas fa-shield-alt fa-3x text-primary-blue mb-3"></i>
                        <h5>GST Registered</h5>
                        <p class="mb-0">GST No: 09EOIPA7259K1ZG</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center p-4 bg-light rounded">
                        <i class="fas fa-star fa-3x text-gold mb-3"></i>
                        <h5>5-Star Rating</h5>
                        <p class="mb-0">Consistently rated 5 stars by our customers</p>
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
                <p>The passionate professionals behind Exvora Elite</p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="text-center p-4 bg-white rounded shadow">
                        <img src="{{ asset('images/team/founder.jpg') }}" alt="Founder" class="rounded-circle mb-3"
                            style="width: 120px; height: 120px; object-fit: cover;">
                        <h5>Rajesh Kumar</h5>
                        <p class="text-muted">Founder & CEO</p>
                        <p class="small">With over 20 years of experience in Stailness Steel manufacturing, Rajesh leads our company
                            with vision and dedication to quality.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="text-center p-4 bg-white rounded shadow">
                        <img src="{{ asset('images/team/designer.jpg') }}" alt="Head Designer"
                            class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                        <h5>Priya Sharma</h5>
                        <p class="text-muted">Head Designer</p>
                        <p class="small">Priya brings creative excellence to our products, blending traditional motifs
                            with contemporary design trends.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="text-center p-4 bg-white rounded shadow">
                        <img src="{{ asset('images/team/production.jpg') }}" alt="Production Manager"
                            class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                        <h5>Amit Singh</h5>
                        <p class="text-muted">Production Manager</p>
                        <p class="small">Amit ensures smooth production operations and maintains our high quality
                            standards throughout the manufacturing process.</p>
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
                    <h2 class="mb-2 text-white">15+</h2>
                    <p class="mb-0">Years of Experience</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h2 class="mb-2 text-white">500+</h2>
                    <p class="mb-0">Product Varieties</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h2 class="mb-2 text-white">25+</h2>
                    <p class="mb-0">Countries Served</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h2 class="mb-2 text-white">50+</h2>
                    <p class="mb-0">Skilled Artisans</p>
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
                    <p class="mb-0">Whether you need custom manufacturing, bulk orders, or want to explore our product
                        range, we're here to help you find the perfect Stailness Steel solutions for your needs.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-envelope me-2"></i>Contact Us
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>View Products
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
