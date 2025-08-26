/**
 * Enhanced Search JavaScript
 * 
 * Provides AJAX-powered search with autocomplete, filters, and sorting
 * 
 * @package GlaussChild
 * @since 1.0.0
 */

(function($) {
    'use strict';
    
    /**
     * Enhanced Search Class
     */
    class EnhancedSearch {
        constructor() {
            this.searchForm = null;
            this.searchInput = null;
            this.resultsContainer = null;
            this.filtersContainer = null;
            this.sortingContainer = null;
            this.loadMoreButton = null;
            this.autocompleteContainer = null;
            
            this.currentQuery = '';
            this.currentFilters = {};
            this.currentSort = 'relevance';
            this.currentPage = 1;
            this.isLoading = false;
            this.hasMoreResults = true;
            
            this.searchTimeout = null;
            this.autocompleteTimeout = null;
            
            this.init();
        }
        
        /**
         * Initialize the enhanced search
         */
        init() {
            this.bindElements();
            this.bindEvents();
            this.initAutocomplete();
            this.loadAvailableFilters();
        }
        
        /**
         * Bind DOM elements
         */
        bindElements() {
            this.searchForm = $('.enhanced-search-form');
            this.searchInput = $('#enhanced-search-input');
            this.resultsContainer = $('#search-results');
            this.filtersContainer = $('#search-filters');
            this.sortingContainer = $('#search-sorting');
            this.loadMoreButton = $('#load-more-results');
            this.autocompleteContainer = $('#search-autocomplete');
            
            // Create containers if they don't exist
            if (this.resultsContainer.length === 0) {
                this.resultsContainer = $('<div id="search-results" class="search-results"></div>');
                this.searchForm.after(this.resultsContainer);
            }
            
            if (this.autocompleteContainer.length === 0) {
                this.autocompleteContainer = $('<div id="search-autocomplete" class="search-autocomplete"></div>');
                this.searchInput.after(this.autocompleteContainer);
            }
        }
        
        /**
         * Bind events
         */
        bindEvents() {
            // Search form submission
            this.searchForm.on('submit', (e) => {
                e.preventDefault();
                this.performSearch();
            });
            
            // Search input changes
            this.searchInput.on('input', (e) => {
                this.handleSearchInput(e.target.value);
            });
            
            // Search input focus/blur for autocomplete
            this.searchInput.on('focus', () => {
                if (this.currentQuery.length >= 2) {
                    this.showAutocomplete();
                }
            });
            
            this.searchInput.on('blur', () => {
                // Delay hiding to allow clicking on suggestions
                setTimeout(() => {
                    this.hideAutocomplete();
                }, 200);
            });
            
            // Filter changes
            this.filtersContainer.on('change', 'input, select', () => {
                this.updateFilters();
                this.performSearch(true);
            });
            
            // Sorting changes
            this.sortingContainer.on('change', 'select', (e) => {
                this.currentSort = e.target.value;
                this.performSearch(true);
            });
            
            // Load more button
            this.loadMoreButton.on('click', () => {
                this.loadMoreResults();
            });
            
            // Autocomplete item clicks
            this.autocompleteContainer.on('click', '.autocomplete-item', (e) => {
                const item = $(e.currentTarget);
                const url = item.data('url');
                
                if (url) {
                    window.location.href = url;
                } else {
                    const title = item.data('title');
                    this.searchInput.val(title);
                    this.performSearch();
                    this.hideAutocomplete();
                }
            });
            
            // Clear search
            $(document).on('click', '.clear-search', () => {
                this.clearSearch();
            });
            
            // Close filters on mobile
            $(document).on('click', '.close-filters', () => {
                this.filtersContainer.removeClass('active');
            });
            
            // Toggle filters on mobile
            $(document).on('click', '.toggle-filters', () => {
                this.filtersContainer.toggleClass('active');
            });
        }
        
        /**
         * Handle search input changes
         */
        handleSearchInput(value) {
            this.currentQuery = value.trim();
            
            // Clear previous timeouts
            if (this.searchTimeout) {
                clearTimeout(this.searchTimeout);
            }
            
            if (this.autocompleteTimeout) {
                clearTimeout(this.autocompleteTimeout);
            }
            
            // Perform search after delay
            if (this.currentQuery.length >= 2) {
                this.searchTimeout = setTimeout(() => {
                    this.performSearch(true);
                }, 500);
                
                // Show autocomplete after shorter delay
                this.autocompleteTimeout = setTimeout(() => {
                    this.loadAutocomplete();
                }, 300);
            } else {
                this.hideAutocomplete();
                if (this.currentQuery.length === 0) {
                    this.clearResults();
                }
            }
        }
        
        /**
         * Perform search
         */
        performSearch(reset = false) {
            if (this.isLoading) {
                return;
            }
            
            if (reset) {
                this.currentPage = 1;
                this.hasMoreResults = true;
            }
            
            this.isLoading = true;
            this.showLoading();
            
            const data = {
                action: 'enhanced_search',
                nonce: enhancedSearch.searchNonce,
                query: this.currentQuery,
                filters: this.currentFilters,
                page: this.currentPage,
                per_page: 12,
                sort_by: this.currentSort
            };
            
            $.ajax({
                url: enhancedSearch.ajaxUrl,
                type: 'POST',
                data: data,
                success: (response) => {
                    if (response.success) {
                        this.displayResults(response.data, reset);
                    } else {
                        this.showError('Search failed. Please try again.');
                    }
                },
                error: () => {
                    this.showError('Search failed. Please try again.');
                },
                complete: () => {
                    this.isLoading = false;
                    this.hideLoading();
                }
            });
        }
        
        /**
         * Load autocomplete suggestions
         */
        loadAutocomplete() {
            if (this.currentQuery.length < 2) {
                return;
            }
            
            const data = {
                action: 'search_autocomplete',
                nonce: enhancedSearch.autocompleteNonce,
                query: this.currentQuery,
                limit: 8
            };
            
            $.ajax({
                url: enhancedSearch.ajaxUrl,
                type: 'POST',
                data: data,
                success: (response) => {
                    if (response.success) {
                        this.displayAutocomplete(response.data);
                    }
                }
            });
        }
        
        /**
         * Display autocomplete suggestions
         */
        displayAutocomplete(suggestions) {
            if (suggestions.length === 0) {
                this.hideAutocomplete();
                return;
            }
            
            let html = '<ul class="autocomplete-list">';
            
            suggestions.forEach(suggestion => {
                html += `<li class="autocomplete-item" data-url="${suggestion.url}" data-title="${suggestion.title}">`;
                
                if (suggestion.type === 'product' && suggestion.image) {
                    html += `<img src="${suggestion.image}" alt="${suggestion.title}" class="autocomplete-image">`;
                }
                
                html += `<div class="autocomplete-content">`;
                html += `<span class="autocomplete-title">${suggestion.title}</span>`;
                
                if (suggestion.type === 'category') {
                    html += `<span class="autocomplete-meta">${suggestion.count} products</span>`;
                } else if (suggestion.type === 'product') {
                    html += `<span class="autocomplete-type">Product</span>`;
                }
                
                html += `</div></li>`;
            });
            
            html += '</ul>';
            
            this.autocompleteContainer.html(html).show();
        }
        
        /**
         * Display search results
         */
        displayResults(data, reset = false) {
            if (reset) {
                this.resultsContainer.empty();
            }
            
            if (data.products.length === 0) {
                if (reset) {
                    this.showNoResults();
                }
                this.hasMoreResults = false;
                this.loadMoreButton.hide();
                return;
            }
            
            let html = '';
            
            if (reset) {
                html += `<div class="search-results-header">`;
                html += `<h3 class="results-count">${data.total} products found</h3>`;
                html += `<button class="clear-search">Clear Search</button>`;
                html += `</div>`;
            }
            
            html += '<div class="products-grid">';
            
            data.products.forEach(product => {
                html += this.renderProductCard(product);
            });
            
            html += '</div>';
            
            if (reset) {
                this.resultsContainer.html(html);
            } else {
                this.resultsContainer.find('.products-grid').append(
                    data.products.map(product => this.renderProductCard(product)).join('')
                );
            }
            
            // Update load more button
            if (this.currentPage >= data.max_pages) {
                this.hasMoreResults = false;
                this.loadMoreButton.hide();
            } else {
                this.loadMoreButton.show();
            }
            
            // Update results count
            if (!reset) {
                this.resultsContainer.find('.results-count').text(`${data.total} products found`);
            }
        }
        
        /**
         * Render product card HTML
         */
        renderProductCard(product) {
            const salePrice = product.sale_price ? `<span class="sale-price">$${product.sale_price}</span>` : '';
            const regularPrice = product.on_sale ? 
                `<span class="regular-price strikethrough">$${product.regular_price}</span>` : 
                `<span class="regular-price">$${product.price}</span>`;
            
            const stockStatus = product.in_stock ? 'in-stock' : 'out-of-stock';
            const stockText = product.in_stock ? 'In Stock' : 'Out of Stock';
            
            return `
                <div class="product-card" data-product-id="${product.id}">
                    <div class="product-image">
                        <a href="${product.url}">
                            <img src="${product.image}" alt="${product.title}" loading="lazy">
                        </a>
                        ${product.on_sale ? '<span class="sale-badge">Sale</span>' : ''}
                    </div>
                    <div class="product-info">
                        <h4 class="product-title">
                            <a href="${product.url}">${product.title}</a>
                        </h4>
                        <div class="product-price">
                            ${salePrice}
                            ${regularPrice}
                        </div>
                        <div class="product-meta">
                            <span class="stock-status ${stockStatus}">${stockText}</span>
                        </div>
                        <div class="product-actions">
                            <a href="${product.url}" class="view-product">View Product</a>
                        </div>
                    </div>
                </div>
            `;
        }
        
        /**
         * Load more results
         */
        loadMoreResults() {
            if (!this.hasMoreResults || this.isLoading) {
                return;
            }
            
            this.currentPage++;
            this.performSearch(false);
        }
        
        /**
         * Update filters from form
         */
        updateFilters() {
            this.currentFilters = {};
            
            // Price range
            const priceMin = this.filtersContainer.find('#price-min').val();
            const priceMax = this.filtersContainer.find('#price-max').val();
            
            if (priceMin) this.currentFilters.price_min = priceMin;
            if (priceMax) this.currentFilters.price_max = priceMax;
            
            // Categories
            const selectedCategories = [];
            this.filtersContainer.find('input[name="categories[]"]:checked').each(function() {
                selectedCategories.push($(this).val());
            });
            if (selectedCategories.length > 0) {
                this.currentFilters.categories = selectedCategories;
            }
            
            // Stock status
            if (this.filtersContainer.find('#in-stock').is(':checked')) {
                this.currentFilters.in_stock = true;
            }
            
            if (this.filtersContainer.find('#on-sale').is(':checked')) {
                this.currentFilters.on_sale = true;
            }
        }
        
        /**
         * Load available filters
         */
        loadAvailableFilters() {
            // This would typically load from the server
            // For now, we'll assume filters are already rendered in the HTML
        }
        
        /**
         * Clear search and results
         */
        clearSearch() {
            this.searchInput.val('');
            this.currentQuery = '';
            this.currentFilters = {};
            this.currentPage = 1;
            this.clearResults();
            this.hideAutocomplete();
            
            // Reset filters
            this.filtersContainer.find('input[type="checkbox"]').prop('checked', false);
            this.filtersContainer.find('input[type="text"], input[type="number"]').val('');
            this.filtersContainer.find('select').prop('selectedIndex', 0);
        }
        
        /**
         * Clear results
         */
        clearResults() {
            this.resultsContainer.empty();
            this.loadMoreButton.hide();
        }
        
        /**
         * Show loading state
         */
        showLoading() {
            if (this.currentPage === 1) {
                this.resultsContainer.html('<div class="search-loading">Searching...</div>');
            } else {
                this.loadMoreButton.text('Loading...');
            }
        }
        
        /**
         * Hide loading state
         */
        hideLoading() {
            this.loadMoreButton.text(enhancedSearch.strings.loadMore);
        }
        
        /**
         * Show no results message
         */
        showNoResults() {
            this.resultsContainer.html(`
                <div class="no-results">
                    <h3>${enhancedSearch.strings.noResults}</h3>
                    <p>Try adjusting your search terms or filters.</p>
                </div>
            `);
        }
        
        /**
         * Show error message
         */
        showError(message) {
            this.resultsContainer.html(`
                <div class="search-error">
                    <p>${message}</p>
                </div>
            `);
        }
        
        /**
         * Show autocomplete
         */
        showAutocomplete() {
            this.autocompleteContainer.show();
        }
        
        /**
         * Hide autocomplete
         */
        hideAutocomplete() {
            this.autocompleteContainer.hide();
        }
        
        /**
         * Initialize autocomplete
         */
        initAutocomplete() {
            // Keyboard navigation for autocomplete
            this.searchInput.on('keydown', (e) => {
                const items = this.autocompleteContainer.find('.autocomplete-item');
                const activeItem = items.filter('.active');
                
                switch (e.keyCode) {
                    case 40: // Down arrow
                        e.preventDefault();
                        if (activeItem.length === 0) {
                            items.first().addClass('active');
                        } else {
                            const next = activeItem.removeClass('active').next();
                            if (next.length > 0) {
                                next.addClass('active');
                            } else {
                                items.first().addClass('active');
                            }
                        }
                        break;
                        
                    case 38: // Up arrow
                        e.preventDefault();
                        if (activeItem.length === 0) {
                            items.last().addClass('active');
                        } else {
                            const prev = activeItem.removeClass('active').prev();
                            if (prev.length > 0) {
                                prev.addClass('active');
                            } else {
                                items.last().addClass('active');
                            }
                        }
                        break;
                        
                    case 13: // Enter
                        if (activeItem.length > 0) {
                            e.preventDefault();
                            activeItem.click();
                        }
                        break;
                        
                    case 27: // Escape
                        this.hideAutocomplete();
                        break;
                }
            });
        }
    }
    
    // Initialize when document is ready
    $(document).ready(function() {
        if ($('.enhanced-search-form').length > 0) {
            new EnhancedSearch();
        }
    });
    
})(jQuery);