# ConstructPro Website

A professional single-page website for ConstructPro Hardware, built with HTML, CSS, PHP, and modern web technologies.

## 🏗️ Project Structure

```
constructpro-website/
├── assets/
│   ├── css/
│   │   └── style.css          # Custom styles and animations
│   ├── js/
│   │   └── main.js            # Interactive functionality
│   └── images/                # Image assets (placeholder directory)
├── config/
│   └── config.php             # Site configuration and constants
├── includes/
│   ├── header.php             # HTML head and navigation
│   ├── footer.php             # Footer and closing tags
│   └── functions.php          # PHP utility functions
├── index.php                  # Main entry point
└── README.md                  # This file
```

## 🚀 Features

### ✨ Modern Design
- **Responsive Design**: Mobile-first approach with Tailwind CSS
- **Smooth Animations**: CSS-based animations with performance optimization
- **Professional Layout**: Clean, industry-appropriate design
- **Accessibility**: WCAG compliant with proper ARIA labels and keyboard navigation

### 🛡️ Security
- **CSRF Protection**: Secure form submissions
- **Input Sanitization**: XSS prevention
- **Session Management**: Secure session handling
- **Rate Limiting**: Basic form submission rate limiting

### 🎯 Functionality
- **Product Catalog**: Dynamic product display from PHP data
- **Shopping Cart**: Client-side cart with localStorage persistence
- **Contact Forms**: AJAX form submissions with validation
- **Newsletter Signup**: Email collection with validation
- **Toast Notifications**: User feedback system
- **Mobile Menu**: Responsive navigation

### ⚡ Performance
- **Optimized Images**: Lazy loading and proper alt attributes
- **Minification Ready**: CSS and JS structured for production
- **CDN Integration**: Tailwind CSS and Font Awesome via CDN
- **Caching Headers**: Browser caching optimization

## 🛠️ Technologies Used

- **Frontend**: HTML5, CSS3 (Tailwind CSS), JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Styling**: Tailwind CSS v4 (CDN)
- **Icons**: Font Awesome 6.4.0
- **Animation**: CSS animations with intersection observer
- **Storage**: localStorage for cart persistence

## 📋 Requirements

- PHP 7.4 or higher
- Web server (Apache, Nginx, or built-in PHP server)
- Modern web browser with JavaScript enabled

## 🚀 Installation & Setup

1. **Clone or download** the project files to your web server directory.

2. **Configure the site** by editing `config/config.php`:
   ```php
   define('SITE_URL', 'https://yourdomain.com');
   define('SITE_EMAIL', 'your@email.com');
   define('SITE_PHONE', '+1 (555) 123-4567');
   ```

3. **Set proper permissions**:
   ```bash
   chmod 644 *.php
   chmod 755 assets/
   chmod 644 assets/**/*
   ```

4. **For development**, you can use PHP's built-in server:
   ```bash
   cd constructpro-website
   php -S localhost:8000
   ```

5. **Access the site** at `http://localhost:8000` (or your configured domain)

## 🔧 Configuration

### Site Settings
Edit `config/config.php` to customize:
- Site name and tagline
- Contact information
- Database settings (for future expansion)
- Debug mode (disable in production)

### Product Management
Products are currently managed in `includes/functions.php` in the `get_products()` function. For production, consider moving this to a database.

### Styling Customization
- **CSS Variables**: Modify color scheme in `assets/css/style.css`
- **Tailwind Classes**: Update classes directly in PHP templates
- **Custom Components**: Add new CSS components in the style file

## 📧 Form Handling

### Contact Form
- Validates required fields (name, email, message)
- CSRF protection enabled
- Rate limiting (60 seconds between submissions)
- AJAX submission with user feedback

### Newsletter Subscription
- Email validation
- CSRF protection
- Duplicate prevention (session-based)
- Integration ready for email service providers

## 🎨 Customization

### Adding New Products
Edit the `get_products()` function in `includes/functions.php`:
```php
[
    'id' => 5,
    'name' => 'New Product Name',
    'category' => 'Category',
    'price' => 99.99,
    'image' => 'image-url',
    'badge' => 'NEW', // optional
    'description' => 'Product description'
]
```

### Modifying Styles
1. **Colors**: Update CSS variables in `assets/css/style.css`
2. **Layout**: Modify Tailwind classes in PHP templates
3. **Animations**: Add new keyframes and classes in CSS file

### Adding New Sections
1. Create the HTML structure in `index.php`
2. Add corresponding styles in `assets/css/style.css`
3. Include JavaScript interactions in `assets/js/main.js`

## 🚀 Deployment

### Production Checklist
1. Set `DEBUG_MODE` to `false` in `config/config.php`
2. Update `SITE_URL` to your production domain
3. Configure SSL certificate for HTTPS
4. Set up proper web server configuration
5. Enable gzip compression
6. Configure caching headers
7. Set up database (if expanding functionality)

### Apache Configuration
```apache
# .htaccess example
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
```

### Nginx Configuration
```nginx
# Basic configuration
server {
    listen 443 ssl http2;
    server_name yourdomain.com;
    
    root /path/to/constructpro-website;
    index index.php;
    
    # PHP handling
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
    }
    
    # Security headers
    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options DENY;
    add_header X-XSS-Protection "1; mode=block";
}
```

## 🔍 SEO Optimization

The site includes:
- Semantic HTML structure
- Proper heading hierarchy
- Meta tags and Open Graph
- Structured data (JSON-LD)
- Image alt attributes
- Fast loading times

## ♿ Accessibility

Features implemented:
- ARIA labels and roles
- Keyboard navigation support
- Focus management
- Screen reader compatibility
- High contrast support
- Reduced motion preferences

## 🐛 Troubleshooting

### Common Issues

1. **CSS not loading**: Check file paths and permissions
2. **Forms not submitting**: Verify CSRF tokens and PHP configuration
3. **JavaScript errors**: Check browser console for specific errors
4. **Mobile menu not working**: Ensure JavaScript is enabled

### Debug Mode
Enable debug mode in `config/config.php` to see detailed error messages:
```php
define('DEBUG_MODE', true);
```

## 🔮 Future Enhancements

Potential additions:
- Database integration for products and orders
- User authentication system
- Payment processing integration
- Advanced search and filtering
- Blog/news section
- Multi-language support
- Advanced analytics integration

## 📄 License

This project is created for ConstructPro and follows modern web development best practices. Modify as needed for your specific requirements.

## 👥 Contributing

1. Follow PHP PSR standards
2. Use semantic HTML
3. Maintain accessibility compliance
4. Test across different browsers
5. Document any new features

## 📞 Support

For technical support or questions about this implementation, refer to the code comments and this documentation. The codebase is well-structured and commented for easy maintenance and extension.