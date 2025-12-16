    <!-- FOOTER -->
    <footer class="bg-stone-950 text-stone-400 py-12 border-t border-stone-800" role="contentinfo">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-1">
                <div class="flex items-center gap-2 mb-4 text-white">
                    <i class="fa-solid fa-hammer text-amber-700" aria-hidden="true"></i>
                    <span class="font-bold text-xl"><?php echo sanitize_output(SITE_NAME); ?></span>
                </div>
                <p class="text-sm mb-4"><?php echo sanitize_output(SITE_DESCRIPTION); ?></p>
                <div class="text-sm">
                    <p class="mb-1">
                        <i class="fa-solid fa-phone mr-2" aria-hidden="true"></i>
                        <a href="tel:<?php echo sanitize_output(SITE_PHONE); ?>" class="hover:text-amber-500 transition-colors">
                            <?php echo sanitize_output(SITE_PHONE); ?>
                        </a>
                    </p>
                    <p>
                        <i class="fa-solid fa-envelope mr-2" aria-hidden="true"></i>
                        <a href="mailto:<?php echo sanitize_output(SITE_EMAIL); ?>" class="hover:text-amber-500 transition-colors">
                            <?php echo sanitize_output(SITE_EMAIL); ?>
                        </a>
                    </p>
                </div>
            </div>
            
            <div>
                <h4 class="text-white font-bold mb-4">Shop</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#products" class="hover:text-amber-500 transition-colors focus:outline-none focus:text-amber-500">Power Tools</a></li>
                    <li><a href="#products" class="hover:text-amber-500 transition-colors focus:outline-none focus:text-amber-500">Hand Tools</a></li>
                    <li><a href="#products" class="hover:text-amber-500 transition-colors focus:outline-none focus:text-amber-500">Safety Gear</a></li>
                    <li><a href="#products" class="hover:text-amber-500 transition-colors focus:outline-none focus:text-amber-500">Accessories</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="text-white font-bold mb-4">Company</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#about" class="hover:text-amber-500 transition-colors focus:outline-none focus:text-amber-500">About Us</a></li>
                    <li><a href="#careers" class="hover:text-amber-500 transition-colors focus:outline-none focus:text-amber-500">Careers</a></li>
                    <li><a href="#contact" class="hover:text-amber-500 transition-colors focus:outline-none focus:text-amber-500">Contact</a></li>
                    <li><a href="#privacy" class="hover:text-amber-500 transition-colors focus:outline-none focus:text-amber-500">Privacy Policy</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="text-white font-bold mb-4">Connect</h4>
                <div class="flex space-x-4 mb-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-stone-800 flex items-center justify-center hover:bg-amber-700 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-stone-800 flex items-center justify-center hover:bg-amber-700 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500" aria-label="Twitter">
                        <i class="fa-brands fa-twitter" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-stone-800 flex items-center justify-center hover:bg-amber-700 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500" aria-label="Instagram">
                        <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-stone-800 flex items-center justify-center hover:bg-amber-700 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500" aria-label="LinkedIn">
                        <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                    </a>
                </div>
                
                <!-- Newsletter Signup -->
                <div class="mt-4">
                    <h5 class="text-white font-semibold mb-2 text-sm">Stay Updated</h5>
                    <form id="footer-newsletter-form" class="flex">
                        <input type="email" name="email" placeholder="Email" class="flex-1 px-3 py-2 text-sm rounded-l-md bg-stone-800 text-white border border-stone-700 focus:outline-none focus:border-amber-500" required>
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        <button type="submit" class="px-3 py-2 bg-amber-700 text-white rounded-r-md hover:bg-amber-600 transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500 text-sm">
                            <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 mt-12 pt-8 border-t border-stone-800 flex flex-col md:flex-row justify-between items-center text-center md:text-left text-xs">
            <div>
                &copy; <?php echo date('Y'); ?> <?php echo sanitize_output(SITE_NAME); ?>. All rights reserved.
            </div>
            <div class="mt-2 md:mt-0">
                <span>Built with ❤️ for professionals</span>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="<?php echo asset_url('js/main.js'); ?>"></script>
    
    <!-- Loading indicator for AJAX requests -->
    <div id="loading-indicator" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg p-6 text-center">
            <i class="fa-solid fa-spinner fa-spin text-2xl text-amber-700 mb-2"></i>
            <p class="text-stone-700">Processing...</p>
        </div>
    </div>
    
    <!-- Toast notification container -->
    <div id="toast-container" class="fixed top-20 right-4 z-50 space-y-2"></div>

</body>
</html>