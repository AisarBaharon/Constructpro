<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <!-- Meta tags for proper rendering and responsiveness -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo sanitize_output(SITE_DESCRIPTION); ?>">
    <meta name="keywords" content="construction, hardware, tools, power tools, safety gear, professional equipment">
    <meta name="author" content="<?php echo sanitize_output(SITE_NAME); ?>">
    
    <!-- Open Graph Meta Tags for Social Media -->
    <meta property="og:title" content="<?php echo sanitize_output(SITE_NAME . ' - ' . SITE_TAGLINE); ?>">
    <meta property="og:description" content="<?php echo sanitize_output(SITE_DESCRIPTION); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo sanitize_output(SITE_URL); ?>">
    <meta property="og:site_name" content="<?php echo sanitize_output(SITE_NAME); ?>">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo sanitize_output(SITE_NAME . ' - ' . SITE_TAGLINE); ?>">
    <meta name="twitter:description" content="<?php echo sanitize_output(SITE_DESCRIPTION); ?>">
    
    <title><?php echo sanitize_output(SITE_NAME . ' - ' . SITE_TAGLINE); ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🔨</text></svg>">
    
    <!-- Load Tailwind CSS version 4 via CDN for modern styling -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
    
    <!-- Structured Data for SEO -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "<?php echo sanitize_output(SITE_NAME); ?>",
        "description": "<?php echo sanitize_output(SITE_DESCRIPTION); ?>",
        "url": "<?php echo sanitize_output(SITE_URL); ?>",
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "<?php echo sanitize_output(SITE_PHONE); ?>",
            "contactType": "Customer Service",
            "email": "<?php echo sanitize_output(SITE_EMAIL); ?>"
        }
    }
    </script>
</head>
<body class="bg-stone-50 text-stone-800 font-sans antialiased overflow-x-hidden">
    
    <!-- Skip to main content for accessibility -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-amber-700 text-white px-4 py-2 rounded-md z-50">
        Skip to main content
    </a>

    <!-- NAVIGATION BAR -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md border-b border-stone-200 shadow-sm" role="navigation" aria-label="Main navigation">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo Area -->
                <div class="flex-shrink-0 flex items-center gap-2">
                    <a href="#home" class="flex items-center gap-2 focus:outline-none focus:ring-2 focus:ring-amber-500 rounded-md p-1" aria-label="<?php echo sanitize_output(SITE_NAME); ?> Home">
                        <i class="fa-solid fa-hammer text-amber-900 text-2xl" aria-hidden="true"></i>
                        <span class="font-bold text-2xl tracking-tight text-stone-900">
                            Construct<span class="text-amber-700">Pro</span>
                        </span>
                    </a>
                </div>
                
                <!-- Desktop Menu Links -->
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="text-stone-600 hover:text-amber-700 font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500 rounded-md px-2 py-1">Home</a>
                    <a href="#products" class="text-stone-600 hover:text-amber-700 font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500 rounded-md px-2 py-1">Products</a>
                    <a href="#features" class="text-stone-600 hover:text-amber-700 font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500 rounded-md px-2 py-1">Features</a>
                    <a href="#contact" class="text-stone-600 hover:text-amber-700 font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500 rounded-md px-2 py-1">Contact</a>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-4">
                    <button id="cart-btn" class="relative p-2 text-stone-600 hover:text-amber-700 transition-colors group focus:outline-none focus:ring-2 focus:ring-amber-500 rounded-md" aria-label="Shopping cart">
                        <i class="fa-solid fa-shopping-cart text-xl group-hover:scale-110 transition-transform" aria-hidden="true"></i>
                        <span id="cart-count" class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-amber-700 rounded-full">0</span>
                    </button>
                    <button id="quote-btn" class="hidden md:block bg-stone-900 text-white px-5 py-2 rounded-full font-medium hover:bg-amber-800 transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500 hover:shadow-lg">
                        Get Quote
                    </button>
                    
                    <!-- Mobile menu button -->
                    <button id="mobile-menu-btn" class="md:hidden p-2 text-stone-600 hover:text-amber-700 transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500 rounded-md" aria-label="Toggle mobile menu" aria-expanded="false">
                        <i class="fa-solid fa-bars text-xl" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden hidden pb-4">
                <div class="space-y-2">
                    <a href="#home" class="block text-stone-600 hover:text-amber-700 font-medium transition-colors px-4 py-2 rounded-md hover:bg-stone-50">Home</a>
                    <a href="#products" class="block text-stone-600 hover:text-amber-700 font-medium transition-colors px-4 py-2 rounded-md hover:bg-stone-50">Products</a>
                    <a href="#features" class="block text-stone-600 hover:text-amber-700 font-medium transition-colors px-4 py-2 rounded-md hover:bg-stone-50">Features</a>
                    <a href="#contact" class="block text-stone-600 hover:text-amber-700 font-medium transition-colors px-4 py-2 rounded-md hover:bg-stone-50">Contact</a>
                </div>
            </div>
        </div>
    </nav>