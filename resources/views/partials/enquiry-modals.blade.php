{{-- Create this file as: resources/views/partials/enquiry-modals.blade.php --}}

<!-- Product Enquiry Modal -->
<div class="modal fade" id="productEnquiryModal" tabindex="-1" aria-labelledby="productEnquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productEnquiryModalLabel">Product Enquiry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <img id="enquiry-product-image" src="" alt="Product" class="img-fluid rounded">
                    </div>
                    <div class="col-md-8">
                        <h6 id="enquiry-product-name" class="text-primary"></h6>
                        <p id="enquiry-product-price" class="h5 text-danger mb-1"></p>
                        <small id="enquiry-product-moq" class="text-muted"></small>
                    </div>
                </div>
                
                <form id="productEnquiryForm" method="POST">
                    @csrf
                    <input type="hidden" id="enquiry-product-id" name="product_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="enquiry_name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="enquiry_name" name="name" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="enquiry_phone" class="form-label">Mobile Number *</label>
                            <div class="input-group">
                                <span class="input-group-text">🇮🇳 +91</span>
                                <input type="tel" class="form-control" id="enquiry_phone" name="phone" 
                                       pattern="[6-9][0-9]{9}" placeholder="Enter 10-digit mobile" required>
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="enquiry_email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="enquiry_email" name="email">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="enquiry_company" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="enquiry_company" name="company">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="enquiry_quantity" class="form-label">Required Quantity</label>
                            <input type="number" class="form-control" id="enquiry_quantity" name="quantity" min="1" placeholder="e.g., 100">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="enquiry_unit" class="form-label">Unit</label>
                            <select class="form-select" id="enquiry_unit" name="unit">
                                <option value="">Select Unit</option>
                                <option value="Pieces">Pieces</option>
                                <option value="Sets">Sets</option>
                                <option value="Dozens">Dozens</option>
                                <option value="Kg">Kg</option>
                                <option value="Grams">Grams</option>
                                <option value="Meters">Meters</option>
                                <option value="Boxes">Boxes</option>
                                <option value="Cartons">Cartons</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="enquiry_message" class="form-label">Additional Requirements</label>
                        <textarea class="form-control" id="enquiry_message" name="message" rows="4" 
                                  placeholder="Please describe your specific requirements, delivery location, timeline, etc."></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Send Enquiry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Quick Enquiry Modal -->
<div class="modal fade" id="quickEnquiryModal" tabindex="-1" aria-labelledby="quickEnquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickEnquiryModalLabel">Quick Enquiry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="quickEnquiryForm" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="quick_name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="quick_name" name="name" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quick_phone" class="form-label">Mobile Number *</label>
                        <div class="input-group">
                            <span class="input-group-text">🇮🇳 +91</span>
                            <input type="tel" class="form-control" id="quick_phone" name="phone" 
                                   pattern="[6-9][0-9]{9}" placeholder="Enter 10-digit mobile" required>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quick_email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="quick_email" name="email">
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quick_requirement" class="form-label">Your Requirement *</label>
                        <textarea class="form-control" id="quick_requirement" name="requirement" rows="4" 
                                  placeholder="Tell us what you're looking for..." required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Send Enquiry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Quick Contact Modal (Enhanced) -->
<div class="modal fade" id="quickContactModal" tabindex="-1" aria-labelledby="quickContactModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickContactModalLabel">Get in Touch</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row text-center mb-4">
                    <div class="col-6 mb-3">
                        <a href="tel:+919004432488" class="btn btn-primary w-100 h-100 d-flex flex-column justify-content-center">
                            <i class="fas fa-phone fa-2x mb-2"></i>
                            <span>Call Now</span>
                            <small class="text-light">+91 90044 32488</small>
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="https://wa.me/919004432488?text=Hi%20Exvora%20Elights,%20I%20am%20interested%20in%20your%20products" 
                           target="_blank" class="btn btn-success w-100 h-100 d-flex flex-column justify-content-center">
                            <i class="fab fa-whatsapp fa-2x mb-2"></i>
                            <span>WhatsApp</span>
                            <small class="text-light">Chat Now</small>
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="mailto:info.exvoraelite@gmail.com?subject=Product%20Enquiry" 
                           class="btn btn-info w-100 h-100 d-flex flex-column justify-content-center">
                            <i class="fas fa-envelope fa-2x mb-2"></i>
                            <span>Email</span>
                            <small class="text-light">Send Email</small>
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <button type="button" class="btn btn-warning w-100 h-100 d-flex flex-column justify-content-center"
                                data-bs-toggle="modal" data-bs-target="#quickEnquiryModal" data-bs-dismiss="modal">
                            <i class="fas fa-edit fa-2x mb-2"></i>
                            <span>Quick Form</span>
                            <small class="text-dark">Fill Details</small>
                        </button>
                    </div>
                </div>
                
                <div class="text-center">
                    <h6 class="mb-2">Business Hours</h6>
                    <p class="text-muted mb-0">Monday - Saturday: 9:00 AM - 7:00 PM</p>
                    <p class="text-muted">Sunday: Closed</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Callback Request Modal -->
<div class="modal fade" id="callbackModal" tabindex="-1" aria-labelledby="callbackModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="callbackModalLabel">Request a Callback</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="callbackForm" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="callback_name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="callback_name" name="name" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="callback_phone" class="form-label">Mobile Number *</label>
                        <div class="input-group">
                            <span class="input-group-text">🇮🇳 +91</span>
                            <input type="tel" class="form-control" id="callback_phone" name="phone" 
                                   pattern="[6-9][0-9]{9}" placeholder="Enter 10-digit mobile" required>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="callback_time" class="form-label">Preferred Callback Time</label>
                        <select class="form-select" id="callback_time" name="preferred_time">
                            <option value="">Select Time</option>
                            <option value="Morning (9 AM - 12 PM)">Morning (9 AM - 12 PM)</option>
                            <option value="Afternoon (12 PM - 4 PM)">Afternoon (12 PM - 4 PM)</option>
                            <option value="Evening (4 PM - 7 PM)">Evening (4 PM - 7 PM)</option>
                            <option value="Anytime">Anytime</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="callback_purpose" class="form-label">Purpose of Call *</label>
                        <select class="form-select" id="callback_purpose" name="purpose" required>
                            <option value="">Select Purpose</option>
                            <option value="Product Information">Product Information</option>
                            <option value="Price Quotation">Price Quotation</option>
                            <option value="Bulk Order">Bulk Order</option>
                            <option value="Custom Manufacturing">Custom Manufacturing</option>
                            <option value="Export Enquiry">Export Enquiry</option>
                            <option value="General Discussion">General Discussion</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <input type="hidden" name="subject" value="Callback Request">
                    <input type="hidden" name="source" value="callback_request">
                    
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-phone me-2"></i>Request Callback
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Prospect Manager JavaScript - Updated with correct URLs
window.ProspectManager = {
    // Initialize all modals and forms
    init: function() {
        this.initProductEnquiry();
        this.initQuickEnquiry();
        this.initCallbackRequest();
        this.setupFormValidation();
    },
    
    // Product Enquiry Modal Functions
    initProductEnquiry: function() {
        const form = document.getElementById('productEnquiryForm');
        if (form) {
            form.addEventListener('submit', this.handleProductEnquiry.bind(this));
        }
        this.setupPhoneValidation('enquiry_phone');
    },
    
    showProductEnquiry: function(productId, productName, productImage, productPrice, productMoq) {
        const modal = document.getElementById('productEnquiryModal');
        if (modal) {
            // Populate product details
            document.getElementById('enquiry-product-id').value = productId;
            document.getElementById('enquiry-product-name').textContent = productName;
            document.getElementById('enquiry-product-image').src = productImage;
            document.getElementById('enquiry-product-price').textContent = productPrice;
            document.getElementById('enquiry-product-moq').textContent = productMoq || '';
            
            // Clear form
            document.getElementById('productEnquiryForm').reset();
            document.getElementById('enquiry-product-id').value = productId;
            
            // Show modal
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        }
    },
    
    handleProductEnquiry: function(e) {
        e.preventDefault();
        const form = e.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        
        if (!this.validateForm(form)) {
            return;
        }
        
        this.setLoadingState(submitBtn, true);
        
        const formData = new FormData(form);
        
        fetch('/api/prospects/product-enquiry', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.showAlert('success', data.message);
                form.reset();
                bootstrap.Modal.getInstance(document.getElementById('productEnquiryModal')).hide();
            } else {
                this.handleFormErrors(data.errors, form);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            this.showAlert('danger', 'Network error. Please try again.');
        })
        .finally(() => {
            this.setLoadingState(submitBtn, false);
        });
    },
    
    // Quick Enquiry Functions
    initQuickEnquiry: function() {
        const form = document.getElementById('quickEnquiryForm');
        if (form) {
            form.addEventListener('submit', this.handleQuickEnquiry.bind(this));
        }
        this.setupPhoneValidation('quick_phone');
    },
    
    handleQuickEnquiry: function(e) {
        e.preventDefault();
        const form = e.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        
        if (!this.validateForm(form)) {
            return;
        }
        
        this.setLoadingState(submitBtn, true);
        
        const formData = new FormData(form);
        
        fetch('/api/prospects/quick-enquiry', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.showAlert('success', data.message);
                form.reset();
                bootstrap.Modal.getInstance(document.getElementById('quickEnquiryModal')).hide();
            } else {
                this.handleFormErrors(data.errors, form);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            this.showAlert('danger', 'Network error. Please try again.');
        })
        .finally(() => {
            this.setLoadingState(submitBtn, false);
        });
    },
    
    // Callback Request Functions
    initCallbackRequest: function() {
        const form = document.getElementById('callbackForm');
        if (form) {
            form.addEventListener('submit', this.handleCallbackRequest.bind(this));
        }
        this.setupPhoneValidation('callback_phone');
    },
    
    handleCallbackRequest: function(e) {
        e.preventDefault();
        const form = e.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        
        if (!this.validateForm(form)) {
            return;
        }
        
        this.setLoadingState(submitBtn, true);
        
        const formData = new FormData(form);
        
        // Add callback-specific message
        const purpose = formData.get('purpose');
        const preferredTime = formData.get('preferred_time');
        let message = `Callback Request - Purpose: ${purpose}`;
        if (preferredTime) {
            message += `\nPreferred Time: ${preferredTime}`;
        }
        formData.set('message', message);
        
        fetch('/api/prospects/store', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.showAlert('success', 'Callback request submitted! We will call you soon.');
                form.reset();
                bootstrap.Modal.getInstance(document.getElementById('callbackModal')).hide();
            } else {
                this.handleFormErrors(data.errors, form);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            this.showAlert('danger', 'Network error. Please try again.');
        })
        .finally(() => {
            this.setLoadingState(submitBtn, false);
        });
    },
    
    // Utility Functions
    setupPhoneValidation: function(inputId) {
        const phoneInput = document.getElementById(inputId);
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.length > 10) {
                    value = value.slice(0, 10);
                }
                this.value = value;
                
                // Validate Indian mobile number pattern
                const isValid = /^[6-9]\d{9}$/.test(value);
                if (value.length === 10 && !isValid) {
                    this.classList.add('is-invalid');
                    this.setCustomValidity('Please enter a valid Indian mobile number starting with 6, 7, 8, or 9');
                } else {
                    this.classList.remove('is-invalid');
                    this.setCustomValidity('');
                }
            });
        }
    },
    
    setupFormValidation: function() {
        // Email validation
        document.querySelectorAll('input[type="email"]').forEach(emailInput => {
            emailInput.addEventListener('blur', function() {
                if (this.value && !this.checkValidity()) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
        });
        
        // Required field validation
        document.querySelectorAll('input[required], select[required], textarea[required]').forEach(field => {
            field.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
        });
    },
    
    validateForm: function(form) {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('is-invalid');
                const feedback = field.closest('.mb-3').querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.textContent = 'This field is required.';
                }
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        // Validate phone number if present
        const phoneFields = form.querySelectorAll('input[type="tel"]');
        phoneFields.forEach(phone => {
            if (phone.value && !/^[6-9]\d{9}$/.test(phone.value)) {
                isValid = false;
                phone.classList.add('is-invalid');
                const feedback = phone.closest('.input-group').parentElement.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.textContent = 'Please enter a valid 10-digit mobile number.';
                }
            }
        });
        
        // Validate email if present
        const emailFields = form.querySelectorAll('input[type="email"]');
        emailFields.forEach(email => {
            if (email.value && !email.checkValidity()) {
                isValid = false;
                email.classList.add('is-invalid');
                const feedback = email.closest('.mb-3').querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.textContent = 'Please enter a valid email address.';
                }
            }
        });
        
        return isValid;
    },
    
    handleFormErrors: function(errors, form) {
        if (errors) {
            Object.keys(errors).forEach(fieldName => {
                const field = form.querySelector(`[name="${fieldName}"]`);
                if (field) {
                    field.classList.add('is-invalid');
                    const feedback = field.closest('.mb-3').querySelector('.invalid-feedback');
                    if (feedback) {
                        feedback.textContent = errors[fieldName][0];
                    }
                }
            });
        } else {
            this.showAlert('danger', 'Please check your input and try again.');
        }
    },
    
    setLoadingState: function(button, loading) {
        if (loading) {
            button.dataset.originalText = button.innerHTML;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';
            button.disabled = true;
        } else {
            button.innerHTML = button.dataset.originalText;
            button.disabled = false;
        }
    },
    
    showAlert: function(type, message) {
        const alertContainer = document.getElementById('alert-container') || this.createAlertContainer();
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        alertContainer.appendChild(alertDiv);
        
        // Auto-hide success and info alerts
        if (type === 'success' || type === 'info') {
            setTimeout(() => {
                const bsAlert = bootstrap.Alert.getInstance(alertDiv);
                if (bsAlert) bsAlert.close();
            }, 5000);
        }
        
        // Scroll to alert
        alertDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    },
    
    createAlertContainer: function() {
        let container = document.getElementById('alert-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'alert-container';
            container.className = 'position-fixed top-0 end-0 p-3';
            container.style.zIndex = '9999';
            document.body.appendChild(container);
        }
        return container;
    }
};

// Global functions for easy access
function showProductEnquiry(productId, productName, productImage, productPrice, productMoq) {
    ProspectManager.showProductEnquiry(productId, productName, productImage, productPrice, productMoq);
}

function showQuickEnquiry() {
    const modal = new bootstrap.Modal(document.getElementById('quickEnquiryModal'));
    modal.show();
}

function showCallbackRequest() {
    const modal = new bootstrap.Modal(document.getElementById('callbackModal'));
    modal.show();
}

function showQuickContact() {
    const modal = new bootstrap.Modal(document.getElementById('quickContactModal'));
    modal.show();
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    ProspectManager.init();
});
</script>
@endpush