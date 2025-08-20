<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="d-flex align-items-center mb-3">
                    <img class="shadow rounded m-1" src="{{ asset('assets/brand/logo.png') }}" alt="Exvora Elite" height="80" class="me-2 rounded">
                    <h5 class="mb-0">Exvora Elite</h5>
                </div>
                <p>Premium quality stailness steel products manufactured in India for the world. We specialize in traditional and modern stailness including pooja items, kitchen accessories, and decorative pieces.</p>
                <div class="social-links">
                    <a href="https://facebook.com/exoreElite" target="_blank" class="text-white me-3" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/exoreElite" target="_blank" class="text-white me-3" title="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://instagram.com/exoreElite" target="_blank" class="text-white me-3" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://linkedin.com/company/exoreElite" target="_blank" class="text-white" title="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h5>Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('products.index') }}">Products</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Product Categories</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('products.category', 'pooja-thali') }}">Pooja Thali Sets</a></li>
                    <li><a href="{{ route('products.category', 'incense-burners') }}">Incense Burners</a></li>
                    <li><a href="{{ route('products.category', 'copper-items') }}">Copper Items</a></li>
                    <li><a href="{{ route('products.category', 'steel-items') }}">Steel Items</a></li>
                    <li><a href="#">Wholesale</a></li>
                    <li><a href="#">Custom Manufacturing</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5>Contact Info</h5>
                <div class="contact-info">
                    <p><i class="fas fa-map-marker-alt me-2"></i> 1/403,Anand Darshan Building,Anand Vihar Complex,Kharegaon,<br>Kalwa (East), Thane 400605</p>
                    <p><i class="fas fa-phone me-2"></i> <a href="tel:+919876543210" class="text-white">+91 90044 32488</a></p>
                    <p><i class="fas fa-envelope me-2"></i> <a href="mailto:info@exoreelite.com" class="text-white">info.exvoraelite@gmail.com</a></p>
                    <p><i class="fas fa-globe me-2"></i> <a href="https://www.exoreelite.com" class="text-white">www.exvoraelite.com</a></p>
                    {{-- <p><i class="fas fa-certificate me-2"></i> GST: 09ABCDE1234F1Z5</p> --}}
                </div>
            </div>
        </div>
        
        <!-- Additional Footer Links -->
        <div class="row border-top pt-4 mt-4">
            <div class="col-md-6">
                <div class="d-flex flex-wrap gap-3">
                    <a href="#" class="text-white text-decoration-none small">Privacy Policy</a>
                    <a href="#" class="text-white text-decoration-none small">Terms & Conditions</a>
                    <a href="#" class="text-white text-decoration-none small">FAQ</a>
                    <a href="#" class="text-white text-decoration-none small">Sitemap</a>
                </div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="d-flex flex-wrap justify-content-md-end gap-3">
                    <span class="text-white small">
                        <i class="fas fa-clock me-1"></i> Mon-Sat: 9AM-7PM
                    </span>
                    <a href="#" class="text-white text-decoration-none small">
                        <i class="fas fa-shipping-fast me-1"></i> Export Services
                    </a>
                </div>
            </div>
        </div>
        
        <div class="copyright">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; {{ date('Y') }} Exvora Elite. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                        <small>Designed with ❤️ for quality Exvora | 
                        <a href="mailto:support@exoreelite.com" class="text-white text-decoration-none">Support</a>
                        </small>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>