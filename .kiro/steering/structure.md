# Project Structure

## Root Directory Layout

```
├── assets/                     # Theme assets (CSS, JS, images)
│   ├── css/                   # Stylesheets
│   ├── js/                    # JavaScript files
│   └── images/                # Theme images and graphics
├── includes/                   # PHP classes and core functionality
│   ├── autoloader.php         # PSR-4 autoloader
│   ├── performance/           # Performance optimization classes
│   ├── security/              # Security framework classes
│   └── seo/                   # SEO enhancement classes
├── loop/                      # WordPress loop templates
├── tests/                     # PHPUnit test suites
├── woocommerce/               # WooCommerce template overrides
├── vendor/                    # Composer dependencies
├── functions.php              # Main theme functions
├── style.css                  # Main stylesheet with theme header
└── composer.json              # Composer configuration
```

## Key Directories

### `/includes/` - Core PHP Classes
- **Namespace**: `GlaussChild\`
- **Autoloading**: PSR-4 compliant via `autoloader.php`
- **Structure**: Organized by functionality (security, performance, seo)
- **Interfaces**: Each module has corresponding interface files

### `/assets/` - Frontend Assets
- **CSS**: Modular stylesheets, WooCommerce-specific styles
- **JS**: Product functionality, AJAX handlers, UI enhancements
- **Images**: Product images, brand assets, UI graphics

### `/woocommerce/` - E-commerce Templates
- **Template Hierarchy**: Follows WooCommerce template structure
- **Customizations**: Enhanced product pages, cart, checkout
- **AJAX Integration**: Dynamic content loading for product tabs

### `/tests/` - Test Suites
- **Organization**: Mirrors `/includes/` structure
- **Coverage**: Security, performance, and SEO modules
- **Framework**: PHPUnit 12.3+

## File Naming Conventions

### PHP Classes
- **Format**: PascalCase (e.g., `SecurityManager.php`)
- **Interfaces**: Suffix with `Interface` (e.g., `SecurityInterface.php`)
- **Tests**: Suffix with `Test` (e.g., `SecurityTest.php`)

### Templates
- **WordPress**: Follow WP conventions (e.g., `single-product.php`)
- **WooCommerce**: Follow WC template hierarchy
- **Custom**: Descriptive names (e.g., `hawker_landing.php`)

### Assets
- **CSS**: Kebab-case (e.g., `product-tabs.css`)
- **JS**: Kebab-case (e.g., `product-gallery.js`)
- **Images**: Descriptive names, maintain aspect ratios

## Architecture Principles

### Child Theme Pattern
- **Inheritance**: Extends Glauss parent theme
- **Overrides**: Only override necessary templates/functions
- **Updates**: Parent theme updates won't break customizations

### Modular Design
- **Separation**: Each feature in its own class/module
- **Interfaces**: Define contracts for implementations
- **Singletons**: Prevent multiple instances of managers

### Security-First
- **Input Validation**: All user input validated and sanitized
- **CSRF Protection**: Nonces for all forms and AJAX requests
- **File Security**: Secure upload handling and storage

### Performance Optimization
- **Asset Management**: Automatic minification and combination
- **Caching**: Multiple layers of caching strategies
- **Lazy Loading**: Deferred loading of non-critical resources

## WordPress Integration Points

### Hooks and Filters
- **Actions**: `init`, `wp_enqueue_scripts`, `wp_ajax_*`
- **Filters**: `woocommerce_product_tabs`, `the_content`
- **Custom**: Theme-specific hooks for extensibility

### WooCommerce Integration
- **Template Overrides**: Custom product pages and components
- **Hooks**: WooCommerce-specific actions and filters
- **AJAX**: Enhanced user experience with dynamic loading

### Custom Post Types
- **Loan Applications**: Custom post type for financing system
- **Meta Fields**: Secure storage of application data
- **Permissions**: Role-based access control