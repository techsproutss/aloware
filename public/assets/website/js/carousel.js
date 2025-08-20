// Bootstrap Hero Carousel Enhancement
document.addEventListener('DOMContentLoaded', function() {
    const heroCarousel = document.querySelector('#heroProductCarousel');
    
    if (heroCarousel) {
        // Initialize Bootstrap carousel
        const carousel = new bootstrap.Carousel(heroCarousel, {
            interval: 4000, // 4 seconds
            wrap: true,
            touch: true,
            pause: 'hover'
        });
        
        // Handle responsive behavior
        handleResponsiveCarousel();
        
        // Add window resize listener
        window.addEventListener('resize', debounce(handleResponsiveCarousel, 250));
        
        // Add keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft') {
                carousel.prev();
            } else if (e.key === 'ArrowRight') {
                carousel.next();
            }
        });
        
        // Add touch/swipe enhancements for mobile
        if (window.innerWidth <= 768) {
            addTouchEnhancements(heroCarousel, carousel);
        }
        
        // Pause carousel when page is not visible
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                carousel.pause();
            } else {
                carousel.cycle();
            }
        });
        
        // Add product card hover effects
        addProductCardEffects();
    }
});

function handleResponsiveCarousel() {
    const heroCarousel = document.querySelector('#heroProductCarousel');
    const isMobile = window.innerWidth <= 768;
    const isTablet = window.innerWidth > 768 && window.innerWidth <= 1024;
    
    if (!heroCarousel) return;
    
    // Show/hide appropriate slides based on screen size
    const desktopSlides = heroCarousel.querySelectorAll('.carousel-item .d-none.d-md-flex');
    const mobileSlides = heroCarousel.querySelectorAll('.carousel-item .d-md-none');
    const indicators = heroCarousel.querySelectorAll('.custom-indicators button');
    
    if (isMobile) {
        // Mobile: Show mobile slides, hide desktop slides
        desktopSlides.forEach(slide => {
            slide.closest('.carousel-item').style.display = 'none';
        });
        mobileSlides.forEach(slide => {
            slide.closest('.carousel-item').style.display = 'block';
        });
        
        // Show mobile indicators
        indicators.forEach(indicator => {
            if (indicator.classList.contains('d-md-none')) {
                indicator.style.display = 'block';
            } else {
                indicator.style.display = 'none';
            }
        });
    } else {
        // Desktop/Tablet: Show desktop slides, hide mobile slides
        desktopSlides.forEach(slide => {
            slide.closest('.carousel-item').style.display = 'block';
        });
        mobileSlides.forEach(slide => {
            slide.closest('.carousel-item').style.display = 'none';
        });
        
        // Show desktop indicators
        indicators.forEach(indicator => {
            if (indicator.classList.contains('d-none.d-md-block')) {
                indicator.style.display = 'block';
            } else {
                indicator.style.display = 'none';
            }
        });
    }
    
    // Reinitialize carousel with updated slides
    const carousel = bootstrap.Carousel.getInstance(heroCarousel);
    if (carousel) {
        carousel.dispose();
        new bootstrap.Carousel(heroCarousel, {
            interval: 4000,
            wrap: true,
            touch: true,
            pause: 'hover'
        });
    }
}

function addTouchEnhancements(carouselElement, carousel) {
    let touchStartX = 0;
    let touchEndX = 0;
    let touchStartY = 0;
    let touchEndY = 0;
    
    carouselElement.addEventListener('touchstart', function(e) {
        touchStartX = e.changedTouches[0].screenX;
        touchStartY = e.changedTouches[0].screenY;
    }, { passive: true });
    
    carouselElement.addEventListener('touchend', function(e) {
        touchEndX = e.changedTouches[0].screenX;
        touchEndY = e.changedTouches[0].screenY;
        handleSwipe(carousel);
    }, { passive: true });
    
    function handleSwipe(carousel) {
        const deltaX = touchStartX - touchEndX;
        const deltaY = touchStartY - touchEndY;
        const minSwipeDistance = 50;
        
        // Only handle horizontal swipes (ignore vertical scrolling)
        if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > minSwipeDistance) {
            if (deltaX > 0) {
                // Swipe left - next slide
                carousel.next();
            } else {
                // Swipe right - previous slide
                carousel.prev();
            }
        }
    }
}

function addProductCardEffects() {
    const productCards = document.querySelectorAll('.hero-product-card');
    
    productCards.forEach(card => {
        // Add entrance animation
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        
        // Animate in with delay
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, Math.random() * 300);
        
        // Enhanced hover effects
        card.addEventListener('mouseenter', function() {
            if (window.innerWidth > 768) {
                this.style.transform = 'translateY(-15px) scale(1.05)';
                this.style.zIndex = '10';
                
                const img = this.querySelector('img');
                if (img) {
                    img.style.transform = 'scale(1.1)';
                }
            }
        });
        
        card.addEventListener('mouseleave', function() {
            if (window.innerWidth > 768) {
                this.style.transform = 'translateY(0) scale(1)';
                this.style.zIndex = '1';
                
                const img = this.querySelector('img');
                if (img) {
                    img.style.transform = 'scale(1)';
                }
            }
        });
    });
}

// Enquiry modal function (keeping your existing function)
function showEnquiryModal(productId, productName, price) {
    const modal = document.getElementById('enquiryModal');
    if (!modal) {
        console.error('Enquiry modal not found');
        return;
    }
    
    const productIdInput = document.getElementById('enquiry_product_id');
    const productNameSpan = document.getElementById('enquiry_product_name');
    const priceSpan = document.getElementById('enquiry_price');
    
    if (productIdInput) productIdInput.value = productId;
    if (productNameSpan) productNameSpan.textContent = productName;
    if (priceSpan) priceSpan.textContent = price;
    
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
}

// Utility function for debouncing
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

// Enhanced carousel events
document.addEventListener('DOMContentLoaded', function() {
    const heroCarousel = document.querySelector('#heroProductCarousel');
    
    if (heroCarousel) {
        heroCarousel.addEventListener('slide.bs.carousel', function(event) {
            // Add slide transition effects
            const activeSlide = event.relatedTarget;
            const cards = activeSlide.querySelectorAll('.hero-product-card');
            
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.4s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
        
        heroCarousel.addEventListener('slid.bs.carousel', function(event) {
            // Reset animations after slide transition
            const activeSlide = event.relatedTarget;
            const cards = activeSlide.querySelectorAll('.hero-product-card');
            
            cards.forEach(card => {
                card.style.transition = 'all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
            });
        });
    }
});

// Performance optimization
function optimizeCarousel() {
    const heroCarousel = document.querySelector('#heroProductCarousel');
    if (!heroCarousel) return;
    
    // Preload next slide images
    const carousel = bootstrap.Carousel.getInstance(heroCarousel);
    if (carousel) {
        heroCarousel.addEventListener('slide.bs.carousel', function(event) {
            const nextSlide = event.relatedTarget;
            const images = nextSlide.querySelectorAll('img[data-src]');
            
            images.forEach(img => {
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                }
            });
        });
    }
}

// Initialize optimizations
document.addEventListener('DOMContentLoaded', optimizeCarousel);

// Export functions to global scope
window.showEnquiryModal = showEnquiryModal;