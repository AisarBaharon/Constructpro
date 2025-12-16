<?php
/**
 * ConstructPro Website - Main Entry Point
 * 
 * Single-page application with HTML and PHP
 * 
 * @author ConstructPro Development Team
 * @version 1.0.0
 * @since 2025-12-12
 */

// Start session for CSRF protection and cart
session_start();

// Load configuration and functions
require_once 'config/config.php';
require_once 'includes/functions.php';

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    $action = $_POST['action'] ?? '';
    $response = ['status' => 'error', 'message' => 'Invalid request'];
    
    switch ($action) {
        case 'contact':
            $response = handle_contact_form($_POST);
            break;
            
        case 'newsletter':
            $response = handle_newsletter_subscription($_POST);
            break;
            
        default:
            $response['message'] = 'Unknown action';
    }
    
    echo json_encode($response);
    exit;
}

// Get products data
$products = get_products();

// Include header
include 'includes/header.php';
?>

<!-- Main Content -->
<main id="main-content">
    <!-- HERO SECTION -->
    <section id="home" class="pt-32 pb-20 lg:pt-40 lg:pb-28 hero-gradient">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                
                <!-- Hero Text Content -->
                <div class="lg:w-1/2 text-center lg:text-left space-y-6 animate-fade-up">
                    <div class="inline-block px-4 py-1 bg-amber-100 text-amber-800 rounded-full text-sm font-semibold tracking-wide uppercase mb-2">
                        Premium Quality Tools
                    </div>
                    <h1 class="text-4xl md:text-6xl font-extrabold text-stone-900 leading-tight">
                        Build Stronger.<br>
                        <span class="text-amber-700">Last Longer.</span>
                    </h1>
                    <p class="text-lg text-stone-600 max-w-2xl mx-auto lg:mx-0">
                        <?php echo sanitize_output(SITE_DESCRIPTION); ?>
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-4">
                        <a href="#products" class="btn-primary text-center">
                            Shop Now
                        </a>
                        <a href="#features" class="btn-secondary text-center">
                            Learn More
                        </a>
                    </div>
                </div>

                <!-- Hero Image / Illustration -->
                <div class="lg:w-1/2 flex justify-center relative animate-fade-up delay-200">
                    <!-- Background blobs -->
                    <div class="absolute top-10 right-10 w-72 h-72 bg-amber-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse-soft"></div>
                    <div class="absolute -bottom-10 left-10 w-72 h-72 bg-stone-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse-soft" style="animation-delay: 2s"></div>
                    
                    <!-- Real Image Mockup -->
                    <div class="relative w-full max-w-lg transform hover:scale-105 transition-transform duration-500 animate-float">
                        <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl border-4 border-white">
                            <img src="https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&q=80&w=800" 
                                 alt="Professional Construction Tools" 
                                 class="w-full h-auto object-cover"
                                 loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-stone-900/40 to-transparent"></div>
                        </div>
                        
                        <!-- Floating badge (Pure CSS Animation) -->
                        <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-xl shadow-xl z-20 flex items-center gap-3 animate-bounce" style="animation-duration: 3s;">
                            <div class="bg-green-100 p-2 rounded-full text-green-600" aria-hidden="true">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                <p class="text-xs text-stone-500 font-bold uppercase">Trusted By</p>
                                <p class="text-stone-900 font-bold">500+ Contractors</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- LOGOS SECTION -->
    <section class="py-10 bg-stone-100 border-y border-stone-200" aria-label="Trusted by leading companies">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-8 md:gap-16 opacity-60 grayscale hover:grayscale-0 transition-all duration-500">
                <div class="flex items-center gap-2 text-xl font-bold text-stone-700">
                    <i class="fa-solid fa-helmet-safety" aria-hidden="true"></i> 
                    <span>BuildCorp</span>
                </div>
                <div class="flex items-center gap-2 text-xl font-bold text-stone-700">
                    <i class="fa-solid fa-compass-drafting" aria-hidden="true"></i> 
                    <span>ArchitectOne</span>
                </div>
                <div class="flex items-center gap-2 text-xl font-bold text-stone-700">
                    <i class="fa-solid fa-trowel-bricks" aria-hidden="true"></i> 
                    <span>MasonryPro</span>
                </div>
                <div class="flex items-center gap-2 text-xl font-bold text-stone-700">
                    <i class="fa-solid fa-truck-pickup" aria-hidden="true"></i> 
                    <span>HaulLogistics</span>
                </div>
                <div class="flex items-center gap-2 text-xl font-bold text-stone-700">
                    <i class="fa-solid fa-house-chimney" aria-hidden="true"></i> 
                    <span>UrbanHome</span>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section id="features" class="section-padding bg-white">
        <div class="max-w-7xl mx-auto container-padding">
            <div class="text-center mb-16">
                <span class="text-amber-700 font-bold tracking-wider uppercase text-sm">Why Choose Us</span>
                <h2 class="text-3xl md:text-4xl font-bold text-stone-900 mt-2">Built for Professionals</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <article class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-truck-fast text-2xl" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-xl font-bold text-stone-900 mb-3">Fast Delivery</h3>
                    <p class="text-stone-600">Get your materials on-site exactly when you need them. We understand that time is money in construction.</p>
                </article>
                
                <!-- Feature 2 -->
                <article class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-shield-halved text-2xl" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-xl font-bold text-stone-900 mb-3">5-Year Warranty</h3>
                    <p class="text-stone-600">Our hardware is rigorously tested. We stand behind every product with an industry-leading warranty.</p>
                </article>
                
                <!-- Feature 3 -->
                <article class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-headset text-2xl" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-xl font-bold text-stone-900 mb-3">Expert Support</h3>
                    <p class="text-stone-600">Questions about specs? Our team of civil engineers and hardware experts is just a call away.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- PRODUCT SHOWCASE -->
    <section id="products" class="section-padding bg-stone-100">
        <div class="max-w-7xl mx-auto container-padding">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <span class="text-amber-700 font-bold tracking-wider uppercase text-sm">Our Catalog</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-stone-900 mt-2">Featured Hardware</h2>
                </div>
                <a href="#contact" class="btn-ghost hidden md:inline-flex items-center">
                    View All Products <i class="fa-solid fa-arrow-right ml-2" aria-hidden="true"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php foreach ($products as $product): ?>
                <!-- Product <?php echo $product['id']; ?> -->
                <article class="product-card" data-product-id="<?php echo sanitize_output($product['id']); ?>">
                    <div class="h-48 bg-stone-200 relative overflow-hidden group-hover:bg-stone-300 transition-colors">
                        <img src="<?php echo sanitize_output($product['image']); ?>" 
                             alt="<?php echo sanitize_output($product['name']); ?>" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                             loading="lazy">
                        <?php if (!empty($product['badge'])): ?>
                        <span class="absolute top-4 right-4 bg-amber-600 text-white text-xs font-bold px-2 py-1 rounded z-10">
                            <?php echo sanitize_output($product['badge']); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="p-6">
                        <div class="text-stone-500 text-sm mb-1"><?php echo sanitize_output($product['category']); ?></div>
                        <h3 class="font-bold text-lg text-stone-900 mb-2"><?php echo sanitize_output($product['name']); ?></h3>
                        <p class="text-stone-600 text-sm mb-4 line-clamp-2"><?php echo sanitize_output($product['description']); ?></p>
                        <div class="flex items-center justify-between mt-4">
                            <span class="text-xl font-bold text-amber-800 product-price">$<?php echo number_format($product['price'], 2); ?></span>
                            <button class="add-to-cart-btn w-10 h-10 rounded-full bg-stone-100 text-stone-800 flex items-center justify-center hover:bg-amber-700 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500"
                                    aria-label="Add <?php echo sanitize_output($product['name']); ?> to cart">
                                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-12 text-center md:hidden">
                <a href="#contact" class="btn-secondary">
                    View All Products
                </a>
            </div>
        </div>
    </section>

    <!-- CONTACT / NEWSLETTER -->
    <section id="contact" class="section-padding bg-stone-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/wood-pattern.png')]"></div>
        
        <div class="max-w-4xl mx-auto container-padding relative z-10">
            <!-- Newsletter Section -->
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Ready to Start Your Project?</h2>
                <p class="text-stone-400 mb-8 text-lg">Join our newsletter to get the latest product updates and exclusive discounts for professionals.</p>
                
                <form id="newsletter-form" class="flex flex-col sm:flex-row gap-4 justify-center max-w-lg mx-auto">
                    <input type="email" 
                           name="email" 
                           placeholder="Enter your email address" 
                           class="form-input bg-white text-stone-900 flex-grow" 
                           required
                           aria-label="Email address for newsletter">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <button type="submit" class="btn-primary shadow-lg shadow-amber-900/50">
                        Subscribe
                    </button>
                </form>
            </div>

            <!-- Contact Form Section -->
            <div class="border-t border-stone-700 pt-16">
                <div class="text-center mb-12">
                    <h3 class="text-2xl md:text-3xl font-bold mb-4">Get a Custom Quote</h3>
                    <p class="text-stone-400">Have a specific project in mind? Let us help you find the right tools and materials.</p>
                </div>

                <form id="contact-form" class="max-w-2xl mx-auto space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="contact-name" class="block text-sm font-medium mb-2">Full Name *</label>
                            <input type="text" 
                                   id="contact-name"
                                   name="name" 
                                   class="form-input bg-white text-stone-900" 
                                   required
                                   autocomplete="name">
                        </div>
                        <div>
                            <label for="contact-email" class="block text-sm font-medium mb-2">Email Address *</label>
                            <input type="email" 
                                   id="contact-email"
                                   name="email" 
                                   class="form-input bg-white text-stone-900" 
                                   required
                                   autocomplete="email">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="contact-phone" class="block text-sm font-medium mb-2">Phone Number</label>
                            <input type="tel" 
                                   id="contact-phone"
                                   name="phone" 
                                   class="form-input bg-white text-stone-900"
                                   autocomplete="tel">
                        </div>
                        <div>
                            <label for="contact-company" class="block text-sm font-medium mb-2">Company</label>
                            <input type="text" 
                                   id="contact-company"
                                   name="company" 
                                   class="form-input bg-white text-stone-900"
                                   autocomplete="organization">
                        </div>
                    </div>
                    
                    <div>
                        <label for="contact-subject" class="block text-sm font-medium mb-2">Subject</label>
                        <select id="contact-subject" 
                                name="subject" 
                                class="form-input bg-white text-stone-900">
                            <option value="">Select a topic</option>
                            <option value="quote">Request Quote</option>
                            <option value="product-info">Product Information</option>
                            <option value="support">Technical Support</option>
                            <option value="partnership">Partnership Inquiry</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="contact-message" class="block text-sm font-medium mb-2">Message *</label>
                        <textarea id="contact-message"
                                  name="message" 
                                  rows="5" 
                                  class="form-textarea bg-white text-stone-900" 
                                  placeholder="Tell us about your project requirements..."
                                  required></textarea>
                    </div>
                    
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    
                    <div class="text-center">
                        <button type="submit" class="btn-primary">
                            <i class="fa-solid fa-paper-plane mr-2" aria-hidden="true"></i>
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<?php
// Include footer
include 'includes/footer.php';
?>