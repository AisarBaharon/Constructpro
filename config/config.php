<?php
/**
 * ConstructPro Website Configuration
 * 
 * @author ConstructPro Development Team
 * @version 1.0.0
 * @since 2025-12-12
 */

// Prevent direct access
if (!defined('CONSTRUCTPRO_LOADED')) {
    define('CONSTRUCTPRO_LOADED', true);
}

// Site Configuration
define('SITE_NAME', 'ConstructPro');
define('SITE_TAGLINE', 'Premium Hardware');
define('SITE_DESCRIPTION', 'Professional grade hardware for serious construction. From heavy-duty power tools to precision instruments, we equip you for success.');
define('SITE_URL', 'https://constructpro.local'); // Change this to your domain
define('SITE_EMAIL', 'info@constructpro.com');
define('SITE_PHONE', '+1 (555) 123-4567');

// Database Configuration (if needed for future expansions)
define('DB_HOST', 'localhost');
define('DB_NAME', 'constructpro_db');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');

// Error Reporting (Set to false in production)
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Security Headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Set default timezone
date_default_timezone_set('UTC');

// Site Version (for cache busting)
define('SITE_VERSION', '1.0.0');
?>