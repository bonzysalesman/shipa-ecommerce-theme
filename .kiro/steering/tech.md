# Technology Stack

## Core Technologies

- **Platform**: WordPress (Child Theme Architecture)
- **Parent Theme**: Glauss Theme by Payo Themes
- **E-commerce**: WooCommerce
- **PHP Version**: Compatible with PHP 8.0+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+), Bootstrap 3
- **Package Management**: Composer (PSR-4 autoloading)

## Architecture Patterns

- **Namespace**: `GlaussChild\` (PSR-4 compliant)
- **Singleton Pattern**: Used for managers (SecurityManager, AssetOptimizer, etc.)
- **Interface-based Design**: All major components implement interfaces
- **Modular Structure**: Separate modules for Security, Performance, SEO

## Key Libraries & Dependencies

- **PHPUnit**: ^12.3 (Testing framework)
- **Font Awesome**: 6.4.0 (Icons)
- **jQuery**: WordPress bundled version
- **Bootstrap**: 3.x (CSS framework)

## Development Commands

### Testing
```bash
# Run all tests
./vendor/bin/phpunit

# Run specific test suite
./vendor/bin/phpunit --testsuite="Security Tests"

# Run with coverage (if configured)
./vendor/bin/phpunit --coverage-html coverage/
```

### Composer Commands
```bash
# Install dependencies
composer install

# Update dependencies
composer update

# Dump autoloader (after adding new classes)
composer dump-autoload
```

### WordPress/WooCommerce
```bash
# Clear WordPress cache (if using caching plugins)
wp cache flush

# Clear WooCommerce transients
wp transient delete --all

# Clear asset optimization cache (custom function)
# Access via WordPress admin or call directly:
# AssetOptimizer::getInstance()->clearAssetCache()
```

## Build Process

No traditional build process required - WordPress handles asset enqueuing. However:

1. **Asset Optimization**: Automatic minification and combination via AssetOptimizer
2. **Critical CSS**: Extracted and inlined automatically
3. **Cache Management**: Handled by CacheManager class
4. **Security**: Applied automatically via SecurityManager

## Environment Setup

1. WordPress installation with Glauss parent theme
2. WooCommerce plugin activated
3. Composer dependencies installed
4. Proper file permissions for uploads directory
5. PHP extensions: fileinfo, gd (for image processing)