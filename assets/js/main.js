/**
 * ConstructPro Main JavaScript
 * 
 * @author ConstructPro Development Team
 * @version 1.0.0
 * @since 2025-12-12
 */

(function() {
    'use strict';

    // Configuration
    const CONFIG = {
        animationDuration: 300,
        toastTimeout: 5000,
        debounceDelay: 300,
        endpoints: {
            contact: window.location.href,
            newsletter: window.location.href
        }
    };

    // State management
    const state = {
        cart: [],
        isLoading: false,
        mobileMenuOpen: false
    };

    // DOM elements cache
    const elements = {
        body: document.body,
        mobileMenuBtn: document.getElementById('mobile-menu-btn'),
        mobileMenu: document.getElementById('mobile-menu'),
        cartBtn: document.getElementById('cart-btn'),
        cartCount: document.getElementById('cart-count'),
        quoteBtn: document.getElementById('quote-btn'),
        contactForm: document.getElementById('contact-form'),
        newsletterForm: document.getElementById('newsletter-form'),
        footerNewsletterForm: document.getElementById('footer-newsletter-form'),
        loadingIndicator: document.getElementById('loading-indicator'),
        toastContainer: document.getElementById('toast-container')
    };

    /**
     * Initialize the application
     */
    function init() {
        console.log('ConstructPro application initializing...');
        
        // Load cart from localStorage
        loadCartFromStorage();
        
        // Set up event listeners
        setupEventListeners();
        
        // Initialize smooth scrolling
        initSmoothScrolling();
        
        // Initialize intersection observer for animations
        initScrollAnimations();
        
        // Initialize accessibility features
        initAccessibility();
        
        console.log('ConstructPro application initialized successfully');
    }

    /**
     * Set up all event listeners
     */
    function setupEventListeners() {
        // Mobile menu toggle
        if (elements.mobileMenuBtn && elements.mobileMenu) {
            elements.mobileMenuBtn.addEventListener('click', toggleMobileMenu);
        }

        // Navigation link clicks
        document.addEventListener('click', function(e) {
            if (e.target.matches('a[href^="#"]')) {
                handleAnchorClick(e);
            }
        });

        // Cart functionality
        if (elements.cartBtn) {
            elements.cartBtn.addEventListener('click', showCart);
        }

        // Quote button
        if (elements.quoteBtn) {
            elements.quoteBtn.addEventListener('click', handleQuoteRequest);
        }

        // Add to cart buttons
        document.addEventListener('click', function(e) {
            if (e.target.closest('.add-to-cart-btn')) {
                handleAddToCart(e);
            }
        });

        // Contact form
        if (elements.contactForm) {
            elements.contactForm.addEventListener('submit', handleContactForm);
        }

        // Newsletter forms
        if (elements.newsletterForm) {
            elements.newsletterForm.addEventListener('submit', handleNewsletterForm);
        }
        
        if (elements.footerNewsletterForm) {
            elements.footerNewsletterForm.addEventListener('submit', handleNewsletterForm);
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            if (state.mobileMenuOpen && !e.target.closest('nav')) {
                closeMobileMenu();
            }
        });

        // Handle escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (state.mobileMenuOpen) {
                    closeMobileMenu();
                }
            }
        });

        // Window resize handler
        window.addEventListener('resize', debounce(handleResize, CONFIG.debounceDelay));
    }

    /**
     * Toggle mobile menu
     */
    function toggleMobileMenu() {
        if (state.mobileMenuOpen) {
            closeMobileMenu();
        } else {
            openMobileMenu();
        }
    }

    /**
     * Open mobile menu
     */
    function openMobileMenu() {
        if (!elements.mobileMenu) return;
        
        elements.mobileMenu.classList.remove('hidden');
        elements.mobileMenuBtn.setAttribute('aria-expanded', 'true');
        elements.mobileMenuBtn.querySelector('i').classList.replace('fa-bars', 'fa-times');
        state.mobileMenuOpen = true;
        
        // Focus first menu item for accessibility
        const firstMenuItem = elements.mobileMenu.querySelector('a');
        if (firstMenuItem) {
            firstMenuItem.focus();
        }
    }

    /**
     * Close mobile menu
     */
    function closeMobileMenu() {
        if (!elements.mobileMenu) return;
        
        elements.mobileMenu.classList.add('hidden');
        elements.mobileMenuBtn.setAttribute('aria-expanded', 'false');
        elements.mobileMenuBtn.querySelector('i').classList.replace('fa-times', 'fa-bars');
        state.mobileMenuOpen = false;
    }

    /**
     * Handle anchor link clicks for smooth scrolling
     */
    function handleAnchorClick(e) {
        const href = e.target.getAttribute('href');
        if (href && href.startsWith('#')) {
            e.preventDefault();
            const targetId = href.substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                const headerHeight = 80; // Account for fixed header
                const targetPosition = targetElement.offsetTop - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
                
                // Close mobile menu if open
                if (state.mobileMenuOpen) {
                    closeMobileMenu();
                }
                
                // Update URL
                history.pushState(null, null, href);
            }
        }
    }

    /**
     * Initialize smooth scrolling for all anchor links
     */
    function initSmoothScrolling() {
        // Handle initial hash in URL
        if (window.location.hash) {
            setTimeout(() => {
                const targetElement = document.querySelector(window.location.hash);
                if (targetElement) {
                    const headerHeight = 80;
                    const targetPosition = targetElement.offsetTop - headerHeight;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            }, 100);
        }
    }

    /**
     * Initialize scroll-based animations using Intersection Observer
     */
    function initScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-up');
                    // Optional: Stop observing after animation
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe elements that should animate on scroll
        const animatedElements = document.querySelectorAll('.feature-card, .product-card, .card');
        animatedElements.forEach(el => observer.observe(el));
    }

    /**
     * Initialize accessibility features
     */
    function initAccessibility() {
        // Add skip link functionality
        const skipLink = document.querySelector('a[href="#main-content"]');
        if (skipLink) {
            skipLink.addEventListener('click', (e) => {
                e.preventDefault();
                const mainContent = document.getElementById('main-content');
                if (mainContent) {
                    mainContent.focus();
                    mainContent.scrollIntoView({ behavior: 'smooth' });
                }
            });
        }

        // Ensure proper focus management
        document.addEventListener('keydown', (e) => {
            // Tab trapping for mobile menu
            if (state.mobileMenuOpen && e.key === 'Tab') {
                trapFocus(e, elements.mobileMenu);
            }
        });
    }

    /**
     * Trap focus within an element
     */
    function trapFocus(e, container) {
        const focusableElements = container.querySelectorAll(
            'a[href], button, textarea, input[type="text"], input[type="radio"], input[type="checkbox"], select'
        );
        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        if (e.shiftKey) {
            if (document.activeElement === firstElement) {
                lastElement.focus();
                e.preventDefault();
            }
        } else {
            if (document.activeElement === lastElement) {
                firstElement.focus();
                e.preventDefault();
            }
        }
    }

    /**
     * Handle add to cart functionality
     */
    function handleAddToCart(e) {
        e.preventDefault();
        const button = e.target.closest('.add-to-cart-btn');
        const productCard = button.closest('.product-card') || button.closest('[data-product-id]');
        
        if (!productCard) return;
        
        const productId = productCard.dataset.productId || Date.now().toString();
        const productName = productCard.querySelector('h3')?.textContent || 'Unknown Product';
        const productPrice = productCard.querySelector('.product-price')?.textContent || '$0.00';
        
        const product = {
            id: productId,
            name: productName,
            price: productPrice,
            quantity: 1
        };
        
        addToCart(product);
        showToast(`${productName} added to cart!`, 'success');
        
        // Visual feedback
        button.classList.add('loading');
        setTimeout(() => {
            button.classList.remove('loading');
        }, 500);
    }

    /**
     * Add product to cart
     */
    function addToCart(product) {
        const existingProduct = state.cart.find(item => item.id === product.id);
        
        if (existingProduct) {
            existingProduct.quantity += 1;
        } else {
            state.cart.push(product);
        }
        
        updateCartUI();
        saveCartToStorage();
    }

    /**
     * Update cart UI
     */
    function updateCartUI() {
        if (elements.cartCount) {
            const totalItems = state.cart.reduce((sum, item) => sum + item.quantity, 0);
            elements.cartCount.textContent = totalItems;
            
            // Add animation class
            elements.cartCount.classList.add('animate-pulse');
            setTimeout(() => {
                elements.cartCount.classList.remove('animate-pulse');
            }, 500);
        }
    }

    /**
     * Show cart (placeholder for modal or side panel)
     */
    function showCart() {
        if (state.cart.length === 0) {
            showToast('Your cart is empty', 'info');
            return;
        }
        
        // In a real application, this would open a cart modal or navigate to cart page
        const cartSummary = state.cart.map(item => 
            `${item.name} (${item.quantity}x) - ${item.price}`
        ).join('\n');
        
        showToast(`Cart Items:\n${cartSummary}`, 'info');
    }

    /**
     * Handle quote request
     */
    function handleQuoteRequest() {
        // Scroll to contact form
        const contactSection = document.getElementById('contact');
        if (contactSection) {
            contactSection.scrollIntoView({ behavior: 'smooth' });
            
            // Focus on the contact form if it exists
            setTimeout(() => {
                const nameInput = document.querySelector('#contact input[name="name"]');
                if (nameInput) {
                    nameInput.focus();
                }
            }, 500);
        } else {
            showToast('Please contact us for a custom quote!', 'info');
        }
    }

    /**
     * Handle contact form submission
     */
    function handleContactForm(e) {
        e.preventDefault();
        
        if (state.isLoading) return;
        
        const formData = new FormData(e.target);
        const data = Object.fromEntries(formData);
        
        // Client-side validation
        if (!validateContactForm(data)) {
            return;
        }
        
        submitForm(data, 'contact', e.target);
    }

    /**
     * Handle newsletter form submission
     */
    function handleNewsletterForm(e) {
        e.preventDefault();
        
        if (state.isLoading) return;
        
        const formData = new FormData(e.target);
        const data = Object.fromEntries(formData);
        
        // Client-side validation
        if (!validateEmail(data.email)) {
            showToast('Please enter a valid email address', 'error');
            return;
        }
        
        submitForm(data, 'newsletter', e.target);
    }

    /**
     * Validate contact form data
     */
    function validateContactForm(data) {
        if (!data.name || data.name.trim().length < 2) {
            showToast('Please enter your full name', 'error');
            return false;
        }
        
        if (!validateEmail(data.email)) {
            showToast('Please enter a valid email address', 'error');
            return false;
        }
        
        if (!data.message || data.message.trim().length < 10) {
            showToast('Please enter a message with at least 10 characters', 'error');
            return false;
        }
        
        return true;
    }

    /**
     * Validate email format
     */
    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    /**
     * Submit form via AJAX
     */
    async function submitForm(data, type, form) {
        showLoading(true);
        
        try {
            const response = await fetch(CONFIG.endpoints[type], {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    ...data,
                    action: type
                })
            });
            
            const result = await response.json();
            
            if (result.status === 'success') {
                showToast(result.message, 'success');
                form.reset();
            } else {
                showToast(result.message || 'An error occurred', 'error');
            }
        } catch (error) {
            console.error('Form submission error:', error);
            showToast('Network error. Please try again.', 'error');
        } finally {
            showLoading(false);
        }
    }

    /**
     * Show/hide loading indicator
     */
    function showLoading(show) {
        state.isLoading = show;
        if (elements.loadingIndicator) {
            elements.loadingIndicator.classList.toggle('hidden', !show);
        }
        elements.body.classList.toggle('loading', show);
    }

    /**
     * Show toast notification
     */
    function showToast(message, type = 'info') {
        if (!elements.toastContainer) return;
        
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fa-solid ${getToastIcon(type)} text-lg"></i>
                </div>
                <div class="ml-3 flex-1">
                    <p class="text-sm font-medium text-gray-900">${escapeHtml(message)}</p>
                </div>
                <div class="ml-4 flex-shrink-0">
                    <button class="toast-close text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        
        // Add close functionality
        toast.querySelector('.toast-close').addEventListener('click', () => {
            hideToast(toast);
        });
        
        elements.toastContainer.appendChild(toast);
        
        // Show toast with animation
        setTimeout(() => {
            toast.classList.add('show');
        }, 10);
        
        // Auto-hide after timeout
        setTimeout(() => {
            hideToast(toast);
        }, CONFIG.toastTimeout);
    }

    /**
     * Hide toast notification
     */
    function hideToast(toast) {
        toast.classList.remove('show');
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, CONFIG.animationDuration);
    }

    /**
     * Get icon for toast type
     */
    function getToastIcon(type) {
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            info: 'fa-info-circle',
            warning: 'fa-exclamation-triangle'
        };
        return icons[type] || icons.info;
    }

    /**
     * Handle window resize
     */
    function handleResize() {
        // Close mobile menu on desktop
        if (window.innerWidth >= 768 && state.mobileMenuOpen) {
            closeMobileMenu();
        }
    }

    /**
     * Load cart from localStorage
     */
    function loadCartFromStorage() {
        try {
            const savedCart = localStorage.getItem('constructpro_cart');
            if (savedCart) {
                state.cart = JSON.parse(savedCart);
                updateCartUI();
            }
        } catch (error) {
            console.error('Error loading cart from storage:', error);
        }
    }

    /**
     * Save cart to localStorage
     */
    function saveCartToStorage() {
        try {
            localStorage.setItem('constructpro_cart', JSON.stringify(state.cart));
        } catch (error) {
            console.error('Error saving cart to storage:', error);
        }
    }

    /**
     * Escape HTML to prevent XSS
     */
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * Debounce function to limit function calls
     */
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

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Expose public API
    window.ConstructPro = {
        addToCart,
        showToast,
        updateCartUI
    };

})();