/**
 * e-digital-categlogue - Custom JavaScript Functions
 */

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

// Main initialization function
function initializeApp() {
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize image lazy loading
    initializeLazyLoading();
    
    // Initialize smooth scrolling
    initializeSmoothScrolling();
    
    // Initialize form handlers
    initializeFormHandlers();
    
    // Initialize search functionality
    initializeSearch();
    
    // Initialize product features
    initializeProductFeatures();
    
    // Auto-hide alerts
    autoHideAlerts();
    
    // Initialize animations
    initializeAnimations();
}

// CSRF Token Setup for AJAX requests
function setupCSRF() {
    const token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        window.Laravel = {
            csrfToken: token.getAttribute('content')
        };
        
        // Set up default headers for fetch requests
        const originalFetch = window.fetch;
        window.fetch = function(url, options = {}) {
            options.headers = options.headers || {};
            options.headers['X-CSRF-TOKEN'] = window.Laravel.csrfToken;
            options.headers['X-Requested-With'] = 'XMLHttpRequest';
            return originalFetch(url, options);
        };
    }
}

// Initialize tooltips
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Initialize image lazy loading
function initializeLazyLoading() {
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    img.classList.add('loaded');
                    imageObserver.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
}

// Initialize smooth scrolling for anchor links
function initializeSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Initialize form handlers
function initializeFormHandlers() {
    // Enquiry form handler
    const enquiryForms = document.querySelectorAll('.enquiry-form');
    enquiryForms.forEach(form => {
        form.addEventListener('submit', handleEnquirySubmission);
    });
    
    // Contact form handler
    const contactForms = document.querySelectorAll('.contact-form');
    contactForms.forEach(form => {
        form.addEventListener('submit', handleContactSubmission);
    });
    
    // Search form handler
    const searchForms = document.querySelectorAll('.search-form');
    searchForms.forEach(form => {
        form.addEventListener('submit', handleSearchSubmission);
    });
}

// Handle enquiry form submission
function handleEnquirySubmission(e) {
    e.preventDefault();
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    
    if (!validateEnquiryForm(form)) {
        return;
    }
    
    setLoadingState(submitBtn, true);
    
    const formData = new FormData(form);
    
    fetch(form.action, {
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
            showAlert('success', 'Enquiry sent successfully! We will contact you soon.');
            form.reset();
            
            // Close modal if it's in one
            const modal = form.closest('.modal');
            if (modal) {
                const bsModal = bootstrap.Modal.getInstance(modal);
                if (bsModal) bsModal.hide();
            }
        } else {
            showAlert('danger', data.message || 'Something went wrong. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Network error. Please check your connection and try again.');
    })
    .finally(() => {
        setLoadingState(submitBtn, false);
    });
}

// Handle contact form submission
function handleContactSubmission(e) {
    e.preventDefault();
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    
    if (!validateContactForm(form)) {
        return;
    }
    
    setLoadingState(submitBtn, true);
    
    const formData = new FormData(form);
    
    fetch(form.action, {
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
            showAlert('success', 'Message sent successfully! We will get back to you soon.');
            form.reset();
        } else {
            showAlert('danger', data.message || 'Something went wrong. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Network error. Please check your connection and try again.');
    })
    .finally(() => {
        setLoadingState(submitBtn, false);
    });
}

// Handle search form submission
function handleSearchSubmission(e) {
    const form = e.target;
    const searchInput = form.querySelector('input[name="q"]');
    
    if (!searchInput.value.trim()) {
        e.preventDefault();
        showAlert('warning', 'Please enter a search term.');
        searchInput.focus();
    }
}

// Validate enquiry form
function validateEnquiryForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('is-invalid');
            field.addEventListener('input', function() {
                this.classList.remove('is-invalid');
            }, { once: true });
        }
    });
    
    // Validate mobile number
    const mobileField = form.querySelector('input[name="mobile"]');
    if (mobileField && mobileField.value) {
        const mobilePattern = /^[6-9]\d{9}$/;
        if (!mobilePattern.test(mobileField.value)) {
            isValid = false;
            mobileField.classList.add('is-invalid');
            showAlert('warning', 'Please enter a valid 10-digit mobile number.');
        }
    }
    
    // Validate email
    const emailField = form.querySelector('input[name="email"]');
    if (emailField && emailField.value) {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(emailField.value)) {
            isValid = false;
            emailField.classList.add('is-invalid');
            showAlert('warning', 'Please enter a valid email address.');
        }
    }
    
    return isValid;
}

// Validate contact form
function validateContactForm(form) {
    return validateEnquiryForm(form); // Same validation rules
}

// Set loading state for buttons
function setLoadingState(button, loading) {
    if (loading) {
        button.dataset.originalText = button.innerHTML;
        button.innerHTML = '<span class="loading me-2"></span>Sending...';
        button.disabled = true;
    } else {
        button.innerHTML = button.dataset.originalText;
        button.disabled = false;
    }
}

// Show alert messages
function showAlert(type, message) {
    const alertContainer = document.getElementById('alert-container') || createAlertContainer();
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    alertContainer.appendChild(alertDiv);
    
    // Auto-hide success and info alerts after 5 seconds
    if (type === 'success' || type === 'info') {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alertDiv);
            bsAlert.close();
        }, 5000);
    }
    
    // Scroll to alert
    alertDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// Create alert container if it doesn't exist
function createAlertContainer() {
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

// Initialize search functionality
function initializeSearch() {
    const searchInputs = document.querySelectorAll('.search-input');
    
    searchInputs.forEach(input => {
        // Add search suggestions functionality
        input.addEventListener('input', debounce(function() {
            const query = this.value.trim();
            if (query.length >= 2) {
                fetchSearchSuggestions(query, this);
            } else {
                hideSearchSuggestions(this);
            }
        }, 300));
    });
}

// Fetch search suggestions
function fetchSearchSuggestions(query, inputElement) {
    fetch(`/api/search-suggestions?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            showSearchSuggestions(data.suggestions, inputElement);
        })
        .catch(error => {
            console.error('Search suggestions error:', error);
        });
}

// Show search suggestions
function showSearchSuggestions(suggestions, inputElement) {
    hideSearchSuggestions(inputElement);
    
    if (suggestions.length === 0) return;
    
    const suggestionsContainer = document.createElement('div');
    suggestionsContainer.className = 'search-suggestions position-absolute bg-white border rounded shadow-sm';
    suggestionsContainer.style.top = '100%';
    suggestionsContainer.style.left = '0';
    suggestionsContainer.style.right = '0';
    suggestionsContainer.style.zIndex = '1000';
    suggestionsContainer.style.maxHeight = '200px';
    suggestionsContainer.style.overflowY = 'auto';
    
    suggestions.forEach(suggestion => {
        const item = document.createElement('div');
        item.className = 'search-suggestion-item p-2 cursor-pointer';
        item.textContent = suggestion;
        item.addEventListener('click', function() {
            inputElement.value = suggestion;
            hideSearchSuggestions(inputElement);
            inputElement.closest('form').submit();
        });
        item.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f8f9fa';
        });
        item.addEventListener('mouseleave', function() {
            this.style.backgroundColor = 'white';
        });
        suggestionsContainer.appendChild(item);
    });
    
    const wrapper = inputElement.closest('.position-relative') || inputElement.parentElement;
    wrapper.style.position = 'relative';
    wrapper.appendChild(suggestionsContainer);
}

// Hide search suggestions
function hideSearchSuggestions(inputElement) {
    const wrapper = inputElement.closest('.position-relative') || inputElement.parentElement;
    const existingSuggestions = wrapper.querySelector('.search-suggestions');
    if (existingSuggestions) {
        existingSuggestions.remove();
    }
}

// Initialize product features
function initializeProductFeatures() {
    // Product image gallery
    initializeImageGallery();
    
    // Product quick view
    initializeQuickView();
    
    // Product comparison
    initializeProductComparison();
    
    // Quantity selectors
    initializeQuantitySelectors();
}

// Initialize image gallery
function initializeImageGallery() {
    const galleries = document.querySelectorAll('.product-gallery');
    
    galleries.forEach(gallery => {
        const mainImage = gallery.querySelector('.main-image');
        const thumbnails = gallery.querySelectorAll('.thumbnail-image');
        
        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                const newSrc = this.dataset.fullsize || this.src;
                
                // Remove active class from all thumbnails
                thumbnails.forEach(thumb => thumb.classList.remove('active'));
                
                // Add active class to clicked thumbnail
                this.classList.add('active');
                
                // Change main image with fade effect
                mainImage.style.opacity = '0.5';
                setTimeout(() => {
                    mainImage.src = newSrc;
                    mainImage.style.opacity = '1';
                }, 150);
            });
        });
        
        // Add zoom functionality to main image
        if (mainImage) {
            mainImage.addEventListener('click', function() {
                openImageLightbox(this.src);
            });
        }
    });
}

// Open image lightbox
function openImageLightbox(imageSrc) {
    const lightbox = document.createElement('div');
    lightbox.className = 'image-lightbox position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center';
    lightbox.style.backgroundColor = 'rgba(0,0,0,0.8)';
    lightbox.style.zIndex = '9999';
    lightbox.style.cursor = 'zoom-out';
    
    const img = document.createElement('img');
    img.src = imageSrc;
    img.className = 'img-fluid';
    img.style.maxWidth = '90%';
    img.style.maxHeight = '90%';
    img.style.objectFit = 'contain';
    
    lightbox.appendChild(img);
    document.body.appendChild(lightbox);
    
    // Close on click
    lightbox.addEventListener('click', function() {
        document.body.removeChild(lightbox);
    });
    
    // Close on escape key
    document.addEventListener('keydown', function closeOnEscape(e) {
        if (e.key === 'Escape') {
            if (document.body.contains(lightbox)) {
                document.body.removeChild(lightbox);
            }
            document.removeEventListener('keydown', closeOnEscape);
        }
    });
}

// Initialize quick view
function initializeQuickView() {
    const quickViewBtns = document.querySelectorAll('.quick-view-btn');
    
    quickViewBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            loadQuickView(productId);
        });
    });
}

// Load quick view modal
function loadQuickView(productId) {
    showAlert('info', 'Loading product details...');
    
    fetch(`/api/products/${productId}/quick-view`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showQuickViewModal(data.product);
            } else {
                showAlert('danger', 'Failed to load product details.');
            }
        })
        .catch(error => {
            console.error('Quick view error:', error);
            showAlert('danger', 'Network error. Please try again.');
        });
}

// Show quick view modal
function showQuickViewModal(product) {
    const modalHtml = `
        <div class="modal fade" id="quickViewModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${product.name}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <img src="${product.image}" alt="${product.name}" class="img-fluid rounded">
                            </div>
                            <div class="col-md-6">
                                <div class="product-price mb-3">${product.price}</div>
                                <div class="product-moq mb-3">${product.moq}</div>
                                <p class="product-description">${product.description || ''}</p>
                                <button class="btn btn-primary" onclick="showEnquiryModal(${product.id}, '${product.name}', '${product.price}')">
                                    Send Enquiry
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if any
    const existingModal = document.getElementById('quickViewModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Add new modal to body
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('quickViewModal'));
    modal.show();
}

// Initialize product comparison
function initializeProductComparison() {
    const compareCheckboxes = document.querySelectorAll('.compare-checkbox');
    const compareBtn = document.getElementById('compare-products-btn');
    let comparedProducts = [];
    
    compareCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const productId = this.dataset.productId;
            
            if (this.checked) {
                if (comparedProducts.length < 3) {
                    comparedProducts.push(productId);
                } else {
                    this.checked = false;
                    showAlert('warning', 'You can compare maximum 3 products at a time.');
                }
            } else {
                comparedProducts = comparedProducts.filter(id => id !== productId);
            }
            
            updateCompareButton();
        });
    });
    
    function updateCompareButton() {
        if (compareBtn) {
            if (comparedProducts.length >= 2) {
                compareBtn.style.display = 'block';
                compareBtn.textContent = `Compare ${comparedProducts.length} Products`;
            } else {
                compareBtn.style.display = 'none';
            }
        }
    }
    
    if (compareBtn) {
        compareBtn.addEventListener('click', function() {
            window.open(`/products/compare?ids=${comparedProducts.join(',')}`, '_blank');
        });
    }
}

// Initialize quantity selectors
function initializeQuantitySelectors() {
    const quantitySelectors = document.querySelectorAll('.quantity-selector');
    
    quantitySelectors.forEach(selector => {
        const decreaseBtn = selector.querySelector('.quantity-decrease');
        const increaseBtn = selector.querySelector('.quantity-increase');
        const input = selector.querySelector('.quantity-input');
        
        if (decreaseBtn) {
            decreaseBtn.addEventListener('click', function() {
                let value = parseInt(input.value) || 1;
                if (value > 1) {
                    input.value = value - 1;
                    input.dispatchEvent(new Event('change'));
                }
            });
        }
        
        if (increaseBtn) {
            increaseBtn.addEventListener('click', function() {
                let value = parseInt(input.value) || 1;
                input.value = value + 1;
                input.dispatchEvent(new Event('change'));
            });
        }
        
        if (input) {
            input.addEventListener('input', function() {
                let value = parseInt(this.value) || 1;
                if (value < 1) value = 1;
                this.value = value;
            });
        }
    });
}

// Auto-hide alerts
function autoHideAlerts() {
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert-success, .alert-info');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            if (bsAlert) {
                bsAlert.close();
            }
        });
    }, 5000);
}

// Initialize animations
function initializeAnimations() {
    // Animate elements on scroll
    const animateOnScroll = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        animateOnScroll.observe(el);
    });
    
    // Add CSS for animations
    if (!document.getElementById('animation-styles')) {
        const style = document.createElement('style');
        style.id = 'animation-styles';
        style.textContent = `
            .animate-on-scroll {
                opacity: 0;
                transform: translateY(30px);
                transition: opacity 0.6s ease, transform 0.6s ease;
            }
            .animate-on-scroll.animate-in {
                opacity: 1;
                transform: translateY(0);
            }
        `;
        document.head.appendChild(style);
    }
}

// Product enquiry modal functions
function showEnquiryModal(productId, productName, price) {
    const modal = document.getElementById('enquiryModal');
    if (modal) {
        // Fill form with product details
        const productIdInput = modal.querySelector('#enquiry_product_id');
        const productNameSpan = modal.querySelector('#enquiry_product_name');
        const priceSpan = modal.querySelector('#enquiry_price');
        
        if (productIdInput) productIdInput.value = productId;
        if (productNameSpan) productNameSpan.textContent = productName;
        if (priceSpan) priceSpan.textContent = price;
        
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
    }
}

// Utility functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Performance optimization
function optimizeImages() {
    // Convert images to WebP if supported
    if (window.createImageBitmap) {
        const images = document.querySelectorAll('img[data-webp]');
        images.forEach(img => {
            if (supportsWebP()) {
                img.src = img.dataset.webp;
            }
        });
    }
}

function supportsWebP() {
    const canvas = document.createElement('canvas');
    canvas.width = 1;
    canvas.height = 1;
    return canvas.toDataURL('image/webp').indexOf('webp') > -1;
}

// Initialize performance optimizations
document.addEventListener('DOMContentLoaded', function() {
    optimizeImages();
    setupCSRF();
});

// Export functions for global use
window.MetalKrafts = {
    showEnquiryModal,
    showAlert,
    setLoadingState,
    debounce,
    throttle
};
// CSRF Token Setup
window.Laravel = {
    csrfToken: '{{ csrf_token() }}'
};

// Set CSRF token for all AJAX requests
if (typeof $ !== 'undefined') {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Form submission with loading state
function submitForm(form, button) {
    const originalText = button.innerHTML;
    button.innerHTML = '<span class="loading"></span> Sending...';
    button.disabled = true;
    
    // Re-enable button after 10 seconds (in case of network issues)
    setTimeout(() => {
        button.innerHTML = originalText;
        button.disabled = false;
    }, 10000);
}

// Product enquiry modal
function showEnquiryModal(productId, productName, price) {
    const modal = document.getElementById('enquiryModal');
    if (modal) {
        document.getElementById('enquiry_product_id').value = productId;
        document.getElementById('enquiry_product_name').textContent = productName;
        document.getElementById('enquiry_price').textContent = price;
        
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
    }
}

// Image lazy loading
const images = document.querySelectorAll('img[data-src]');
if (images.length > 0) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                img.classList.add('loaded');
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));
}

// Auto-hide alerts after 5 seconds
setTimeout(() => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        if (alert.classList.contains('alert-success') || alert.classList.contains('alert-info')) {
            const bsAlert = new bootstrap.Alert(alert);
            if (bsAlert) bsAlert.close();
        }
    });
}, 5000);

// Initialize tooltips
const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
});

// Enhanced search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            if (query.length >= 2) {
                // You can implement search suggestions here
                console.log('Searching for:', query);
            }
        });
    }
});

// // Quick contact button
// function showQuickContact() {
//     const modal = new bootstrap.Modal(document.getElementById('quickContactModal'));
//     modal.show();
// }

// // Add quick contact button to page
// document.addEventListener('DOMContentLoaded', function() {
//     // Add a floating quick contact button
//     const quickContactBtn = document.createElement('div');
//     quickContactBtn.innerHTML = `
//         <button class="btn btn-warning position-fixed" 
//                 style="bottom: 100px; right: 20px; z-index: 1000; border-radius: 50px; padding: 12px 20px;"
//                 onclick="showQuickContact()" title="Quick Contact">
//             <i class="fas fa-headset me-2"></i> Contact
//         </button>
//     `;
//     document.body.appendChild(quickContactBtn);
// });