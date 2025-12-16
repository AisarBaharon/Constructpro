<?php
/**
 * Helper Functions for ConstructPro Website
 * 
 * @author ConstructPro Development Team
 * @version 1.0.0
 * @since 2025-12-12
 */

// Prevent direct access
if (!defined('CONSTRUCTPRO_LOADED')) {
    exit('Direct access denied');
}

/**
 * Sanitize output to prevent XSS attacks
 * 
 * @param string $string The string to sanitize
 * @return string The sanitized string
 */
function sanitize_output($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Get asset URL with version for cache busting
 * 
 * @param string $path Path to the asset
 * @return string Full URL to the asset
 */
function asset_url($path) {
    return SITE_URL . '/assets/' . $path . '?v=' . SITE_VERSION;
}

/**
 * Generate a secure CSRF token
 * 
 * @return string CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * 
 * @param string $token The token to verify
 * @return bool True if valid, false otherwise
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Handle contact form submission
 * 
 * @param array $data Form data
 * @return array Response array with status and message
 */
function handle_contact_form($data) {
    $response = ['status' => 'error', 'message' => ''];
    
    // Validate CSRF token
    if (!verify_csrf_token($data['csrf_token'] ?? '')) {
        $response['message'] = 'Security token validation failed.';
        return $response;
    }
    
    // Sanitize and validate input
    $name = trim(sanitize_output($data['name'] ?? ''));
    $email = trim(sanitize_output($data['email'] ?? ''));
    $subject = trim(sanitize_output($data['subject'] ?? ''));
    $message = trim(sanitize_output($data['message'] ?? ''));
    
    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        $response['message'] = 'Please fill in all required fields.';
        return $response;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Please enter a valid email address.';
        return $response;
    }
    
    // Simple rate limiting (store in session)
    if (!isset($_SESSION['last_contact_time'])) {
        $_SESSION['last_contact_time'] = 0;
    }
    
    if (time() - $_SESSION['last_contact_time'] < 60) {
        $response['message'] = 'Please wait before sending another message.';
        return $response;
    }
    
    // In a real application, you would:
    // 1. Store in database
    // 2. Send email notification
    // 3. Log the submission
    
    // For now, we'll simulate success
    $_SESSION['last_contact_time'] = time();
    
    $response['status'] = 'success';
    $response['message'] = 'Thank you for your message! We\'ll get back to you soon.';
    
    return $response;
}

/**
 * Handle newsletter subscription
 * 
 * @param array $data Form data
 * @return array Response array with status and message
 */
function handle_newsletter_subscription($data) {
    $response = ['status' => 'error', 'message' => ''];
    
    // Validate CSRF token
    if (!verify_csrf_token($data['csrf_token'] ?? '')) {
        $response['message'] = 'Security token validation failed.';
        return $response;
    }
    
    $email = trim(sanitize_output($data['email'] ?? ''));
    
    if (empty($email)) {
        $response['message'] = 'Please enter your email address.';
        return $response;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Please enter a valid email address.';
        return $response;
    }
    
    // In a real application, you would:
    // 1. Store in database
    // 2. Send confirmation email
    // 3. Integrate with email service provider
    
    $response['status'] = 'success';
    $response['message'] = 'Successfully subscribed to our newsletter!';
    
    return $response;
}

/**
 * Get product data (in a real app, this would come from database)
 * 
 * @return array Products data
 */
function get_products() {
    return [
        [
            'id' => 1,
            'name' => 'Pro Impact Driver',
            'category' => 'Power Tools',
            'price' => 129.00,
            'image' => 'https://images.unsplash.com/photo-1622036437978-5743b670f805?auto=format&fit=crop&q=80&w=600',
            'badge' => 'NEW',
            'description' => 'Professional grade impact driver with advanced torque control.'
        ],
        [
            'id' => 2,
            'name' => 'Forged Steel Hammer',
            'category' => 'Hand Tools',
            'price' => 24.50,
            'image' => 'https://images.unsplash.com/photo-1586864387967-d02ef85d93e8?auto=format&fit=crop&q=80&w=600',
            'badge' => '',
            'description' => 'Durable forged steel hammer with ergonomic grip.'
        ],
        [
            'id' => 3,
            'name' => 'Laser Distance Meter',
            'category' => 'Measurement',
            'price' => 89.99,
            'image' => 'https://images.unsplash.com/photo-1581147036324-c17ac41dfa6c?auto=format&fit=crop&q=80&w=600',
            'badge' => '',
            'description' => 'Precision laser distance measurement up to 100 meters.'
        ],
        [
            'id' => 4,
            'name' => 'Industrial Hard Hat',
            'category' => 'Safety Gear',
            'price' => 35.00,
            'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&q=80&w=600',
            'badge' => '',
            'description' => 'ANSI certified hard hat with adjustable suspension.'
        ]
    ];
}
?>