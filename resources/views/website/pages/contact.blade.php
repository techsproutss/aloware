@extends('layouts.app')

@section('title', 'Contact Us - Aloware | Get in Touch')

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Contact Us</li>
            </ol>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="py-5 bg-primary-blue text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="mb-3 text-white">Contact Us</h1>
                    <p class="lead mb-0">Get in touch with us for any inquiries, cookware orders, or business partnerships</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <i class="fas fa-phone fa-4x text-gold"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Alert Container for Dynamic Alerts -->
    <div id="alert-container" class="container mt-3"></div>

    <!-- Contact Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Contact Form -->
                <div class="col-lg-8 mb-5">
                    <div class="contact-form">
                        <h3 class="mb-4">Send us a Message</h3>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="contact-form" id="contactForm">
                            @csrf
                            <input type="hidden" name="source" value="website_contact">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="contact_name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="contact_name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="contact_email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="contact_email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="contact_mobile" class="form-label">Mobile Number *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">🇮🇳 +91</span>
                                        <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                            id="contact_mobile" name="phone" value="{{ old('phone') }}"
                                            pattern="[6-9][0-9]{9}" placeholder="Enter Mobile No." required>
                                    </div>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="contact_company" class="form-label">Company Name</label>
                                    <input type="text" class="form-control @error('company') is-invalid @enderror"
                                        id="contact_company" name="company" value="{{ old('company') }}">
                                    @error('company')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="contact_subject" class="form-label">Subject *</label>
                                <select class="form-select @error('subject') is-invalid @enderror" id="contact_subject"
                                    name="subject" required>
                                    <option value="">Select Subject</option>
                                    <option value="Product Enquiry"
                                        {{ old('subject') == 'Product Enquiry' ? 'selected' : '' }}>Product Enquiry
                                    </option>
                                    <option value="Bulk Order" {{ old('subject') == 'Bulk Order' ? 'selected' : '' }}>Bulk
                                        Order</option>
                                    <option value="Cookware Consultation"
                                        {{ old('subject') == 'Cookware Consultation' ? 'selected' : '' }}>Cookware Consultation</option>
                                    <option value="Business Partnership"
                                        {{ old('subject') == 'Business Partnership' ? 'selected' : '' }}>Business
                                        Partnership</option>
                                    <option value="Dealer Enquiry"
                                        {{ old('subject') == 'Dealer Enquiry' ? 'selected' : '' }}>Dealer Enquiry</option>
                                    <option value="General Support"
                                        {{ old('subject') == 'General Support' ? 'selected' : '' }}>General Support
                                    </option>
                                    <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other
                                    </option>
                                </select>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="contact_message" class="form-label">Message *</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" id="contact_message" name="message"
                                    rows="6" placeholder="Tell us about your cookware requirements..." required>{{ old('message') }}</textarea>
                                <div class="form-text">Maximum 2000 characters</div>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="contact_newsletter"
                                        name="newsletter_subscription" value="1"
                                        {{ old('newsletter_subscription') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="contact_newsletter">
                                        Subscribe to our newsletter for latest updates and offers
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="col-lg-4">
                    <div class="contact-info-card">
                        <h4><i class="fas fa-info-circle me-2"></i>Contact Information</h4>

                        <div class="contact-info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Address</strong><br>
                                B - 6/7, Industrial Estate,<br>
                                Gorakhnath Road,<br>
                                Gorakhpur - 273015, Uttar Pradesh
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>Phone</strong><br>
                                <a href="tel:+917428862447" class="text-white">+91 74288 62447</a>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>Email</strong><br>
                                <a href="mailto:info@aloware.com"
                                    class="text-white">info@aloware.com</a>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <i class="fas fa-globe"></i>
                            <div>
                                <strong>Website</strong><br>
                                <a href="https://aloware.com" class="text-white">www.aloware.com</a>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Business Hours</strong><br>
                                Mon - Sat: 9:00 AM - 6:00 PM<br>
                                Sunday: Closed
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="text-white"><i class="fas fa-share-alt me-2"></i>Follow Us</h5>
                        <div class="social-links">
                            <a href="#" class="text-white me-3" title="Facebook">
                                <i class="fab fa-facebook-f fa-lg"></i>
                            </a>
                            <a href="#" class="text-white me-3" title="Twitter">
                                <i class="fab fa-twitter fa-lg"></i>
                            </a>
                            <a href="#" class="text-white me-3" title="Instagram">
                                <i class="fab fa-instagram fa-lg"></i>
                            </a>
                            <a href="#" class="text-white me-3" title="LinkedIn">
                                <i class="fab fa-linkedin-in fa-lg"></i>
                            </a>
                            <a href="https://wa.me/917428862447" class="text-white" title="WhatsApp" target="_blank">
                                <i class="fab fa-whatsapp fa-lg"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-title">
                <h2>Find <span>Our Location</span></h2>
                <p>Visit our manufacturing facility in Gorakhpur, Uttar Pradesh</p>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="map-container" style="height: 400px; border-radius: 15px; overflow: hidden;">
                        <!-- Google Maps Embed for Gorakhpur -->
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3563.123456789!2d83.36296!3d26.76004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjbCsDQ1JzM2LjEiTiA4M8KwMjEnNDYuNyJF!5e0!3m2!1sen!2sin!4v1634567890123"
                            width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5">
        <div class="container">
            <div class="section-title">
                <h2>Frequently Asked <span>Questions</span></h2>
                <p>Quick answers to common questions about our cookware products and services</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse1">
                                    What is tri-ply construction in Aloware cookware?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Tri-ply construction means our cookware has three layers: SS 304 food-grade interior, 
                                    pure aluminum core, and SS 430 magnetic exterior. This ensures even heat distribution, 
                                    faster cooking, and energy efficiency while being compatible with all cooktops including induction.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse2">
                                    Are Aloware products induction compatible?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, all Aloware cookware is induction compatible due to the SS 430 magnetic exterior. 
                                    Our products work seamlessly on gas, induction, and ceramic cooktops. The magnetic base 
                                    ensures efficient heat transfer on induction surfaces.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse3">
                                    What are your delivery timeframes?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Standard delivery time ranges from 3-7 days through Amazon and Flipkart. For bulk orders 
                                    or direct orders, delivery may take 7-15 days. We provide tracking information for all 
                                    shipments to keep you updated on your order status.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse4">
                                    Are Aloware products dishwasher safe?
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, all Aloware cookware is dishwasher safe. However, we recommend hand washing with 
                                    mild detergent to maintain the polish and extend the life of your cookware. Avoid harsh 
                                    abrasives that might scratch the surface.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse5">
                                    What payment methods do you accept?
                                </button>
                            </h2>
                            <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We accept various payment methods including UPI, net banking, credit/debit cards through 
                                    Amazon and Flipkart. For bulk orders, we accept bank transfers (NEFT/RTGS) and other 
                                    secure payment methods. Contact us for specific payment arrangements.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq6">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse6">
                                    Do you provide quality certifications?
                                </button>
                            </h2>
                            <div id="collapse6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, all our products are made with food-grade materials and meet quality standards. 
                                    We maintain ISO certifications and provide material certificates for our stainless steel. 
                                    All products undergo rigorous quality testing before dispatch.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq7">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse7">
                                    Can I visit your manufacturing facility?
                                </button>
                            </h2>
                            <div id="collapse7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Absolutely! We welcome visits from our customers and business partners. Please schedule an 
                                    appointment in advance by calling +91 74288 62447 so we can arrange a proper tour of our 
                                    facilities in Gorakhpur and discuss your cookware requirements in detail.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq8">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse8">
                                    What about product warranties and returns?
                                </button>
                            </h2>
                            <div id="collapse8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We stand behind the quality of our cookware products. We offer warranties against 
                                    manufacturing defects and have a clear return policy for any issues. Please contact us 
                                    within 7 days of delivery for any quality concerns. Amazon and Flipkart orders follow 
                                    their respective return policies.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact CTA Section -->
    <section class="py-5 bg-primary-blue text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="mb-3 text-white">Still Have Questions?</h3>
                    <p class="mb-0">Our team is here to help you with any queries about our cookware products, services, or
                        business opportunities.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="https://wa.me/917428862447" class="btn btn-success btn-lg" target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Contact form handling
            const contactForm = document.getElementById('contactForm');
            const mobileInput = document.getElementById('contact_mobile');
            const messageInput = document.getElementById('contact_message');
            const submitBtn = document.getElementById('submitBtn');

            let isSubmitting = false; // Flag to prevent double submission

            // Mobile number validation
            if (mobileInput) {
                mobileInput.addEventListener('input', function() {
                    const value = this.value.replace(/\D/g, '');
                    if (value.length > 10) {
                        this.value = value.slice(0, 10);
                    } else {
                        this.value = value;
                    }

                    // Validate Indian mobile number pattern
                    const isValid = /^[6-9]\d{9}$/.test(this.value);
                    if (this.value.length === 10 && !isValid) {
                        this.classList.add('is-invalid');
                        this.setCustomValidity(
                            'Please enter a valid Indian mobile number starting with 6, 7, 8, or 9');
                    } else {
                        this.classList.remove('is-invalid');
                        this.setCustomValidity('');
                    }
                });
            }

            // Message character counter
            if (messageInput) {
                const maxLength = 2000;
                const counter = document.createElement('div');
                counter.className = 'form-text text-end';
                counter.innerHTML = `<span id="charCount">0</span>/${maxLength} characters`;
                messageInput.parentNode.appendChild(counter);

                messageInput.addEventListener('input', function() {
                    const currentLength = this.value.length;
                    document.getElementById('charCount').textContent = currentLength;

                    if (currentLength > maxLength) {
                        this.value = this.value.substring(0, maxLength);
                        document.getElementById('charCount').textContent = maxLength;
                    }

                    if (currentLength > maxLength * 0.9) {
                        counter.classList.add('text-warning');
                    } else {
                        counter.classList.remove('text-warning');
                    }
                });

                // Initialize counter
                const initialLength = messageInput.value.length;
                document.getElementById('charCount').textContent = initialLength;
            }

            // Form submission handling with duplicate prevention
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    // Prevent double submission
                    if (isSubmitting) {
                        e.preventDefault();
                        return false;
                    }

                    // Validate form before submitting
                    if (!this.checkValidity()) {
                        e.preventDefault();
                        e.stopPropagation();
                        this.classList.add('was-validated');
                        return false;
                    }

                    // Set submitting flag
                    isSubmitting = true;

                    // Show loading state
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';
                    submitBtn.disabled = true;

                    // Re-enable button after timeout and reset flag (in case of network issues)
                    setTimeout(() => {
                        if (isSubmitting) {
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                            isSubmitting = false;
                        }
                    }, 30000);
                });
            }

            // Reset submission flag on page unload/reload
            window.addEventListener('beforeunload', function() {
                isSubmitting = false;
            });

            // Auto-hide success messages
            setTimeout(function() {
                const successAlert = document.querySelector('.alert-success');
                if (successAlert) {
                    const bsAlert = new bootstrap.Alert(successAlert);
                    bsAlert.close();
                }
            }, 8000);

            // Smooth scroll to form if there are validation errors
            @if ($errors->any())
                document.querySelector('.contact-form').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            @endif
        });
    </script>
@endpush