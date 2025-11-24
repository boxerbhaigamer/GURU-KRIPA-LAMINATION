    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5 class="text-uppercase mb-4">
                        <i class="fas fa-mobile-alt"></i> GURU KRIPA LAMINATION
                    </h5>
                    <p>Your one-stop shop for phone accessories, spare parts, and professional repair services.</p>
                    <div class="mt-4">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube fa-lg"></i></a>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h6 class="text-uppercase mb-4">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>" class="text-white-50">Home</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/products.php" class="text-white-50">Products</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/accessories.php" class="text-white-50">Accessories</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/spare-parts.php" class="text-white-50">Spare Parts</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/book-repair.php" class="text-white-50">Book a Repair</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h6 class="text-uppercase mb-4">Information</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/page.php?page=about_us" class="text-white-50">About Us</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/page.php?page=contact" class="text-white-50">Contact</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/page.php?page=faq" class="text-white-50">FAQ</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/page.php?page=shipping_policy" class="text-white-50">Shipping Policy</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/page.php?page=terms_of_service" class="text-white-50">Terms of Service</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h6 class="text-uppercase mb-4">Contact Us</h6>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-envelope me-2"></i>
                            <a href="mailto:luckyparwani4455@gmail.com" class="text-white-50">luckyparwani4455@gmail.com</a>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone me-2"></i>
                            <a href="tel:+918619405320" class="text-white-50">+91 86194 05320</a>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Opp. Agarwal Dharamshala, Bus Stand Road, Alwar, Rajasthan 301001
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="bg-white">
            
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> GURU KRIPA LAMINATION. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
    
    <!-- Search Autocomplete -->
    <script>
        const SITE_URL = '<?php echo SITE_URL; ?>';
        
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchSuggestions = document.getElementById('searchSuggestions');
            let searchTimeout;
            let currentFocus = -1;
            
            if (!searchInput || !searchSuggestions) return;
            
            // Debounced search function
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();
                
                if (query.length < 2) {
                    searchSuggestions.classList.remove('show');
                    searchSuggestions.innerHTML = '';
                    return;
                }
                
                searchTimeout = setTimeout(() => {
                    fetchSuggestions(query);
                }, 300);
            });
            
            // Fetch suggestions from server
            function fetchSuggestions(query) {
                searchSuggestions.innerHTML = '<div class="search-loading"><i class="fas fa-spinner fa-spin"></i> Searching...</div>';
                searchSuggestions.classList.add('show');
                
                fetch(SITE_URL + '/ajax/search-suggestions.php?q=' + encodeURIComponent(query))
                    .then(response => response.json())
                    .then(data => {
                        displaySuggestions(data.suggestions);
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        searchSuggestions.classList.remove('show');
                    });
            }
            
            // Display suggestions
            function displaySuggestions(suggestions) {
                if (suggestions.length === 0) {
                    searchSuggestions.innerHTML = '<div class="search-loading">No results found</div>';
                    return;
                }
                
                let html = '';
                suggestions.forEach((item, index) => {
                    if (item.type === 'product') {
                        html += `
                            <a href="${item.url}" class="suggestion-item" data-index="${index}">
                                <img src="${item.image}" alt="${item.name}" class="suggestion-image">
                                <div class="suggestion-content">
                                    <div class="suggestion-name">${highlightMatch(item.name, searchInput.value)}</div>
                                    <div class="suggestion-category">${item.category || 'Uncategorized'}</div>
                                </div>
                                <div class="suggestion-price">${item.price}</div>
                            </a>
                        `;
                    } else if (item.type === 'category') {
                        html += `
                            <a href="${item.url}" class="suggestion-category-item" data-index="${index}">
                                <i class="fas fa-tag"></i>
                                <span>${highlightMatch(item.term, searchInput.value)}</span>
                            </a>
                        `;
                    }
                });
                
                searchSuggestions.innerHTML = html;
                searchSuggestions.classList.add('show');
            }
            
            // Highlight matching text
            function highlightMatch(text, query) {
                const regex = new RegExp('(' + query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'gi');
                return text.replace(regex, '<strong>$1</strong>');
            }
            
            // Keyboard navigation
            searchInput.addEventListener('keydown', function(e) {
                const items = searchSuggestions.querySelectorAll('.suggestion-item, .suggestion-category-item');
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    currentFocus++;
                    if (currentFocus >= items.length) currentFocus = 0;
                    setActive(items);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    currentFocus--;
                    if (currentFocus < 0) currentFocus = items.length - 1;
                    setActive(items);
                } else if (e.key === 'Enter') {
                    if (currentFocus > -1 && items[currentFocus]) {
                        e.preventDefault();
                        items[currentFocus].click();
                    }
                } else if (e.key === 'Escape') {
                    searchSuggestions.classList.remove('show');
                    currentFocus = -1;
                }
            });
            
            function setActive(items) {
                items.forEach((item, index) => {
                    item.classList.remove('active');
                    if (index === currentFocus) {
                        item.classList.add('active');
                        item.scrollIntoView({ block: 'nearest' });
                    }
                });
            }
            
            // Close suggestions when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
                    searchSuggestions.classList.remove('show');
                    currentFocus = -1;
                }
            });
            
            // Show suggestions on focus if there's a value
            searchInput.addEventListener('focus', function() {
                if (this.value.trim().length >= 2) {
                    fetchSuggestions(this.value.trim());
                }
            });
        });
    </script>
    
    <!-- Structured Data (Schema.org) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "GURU KRIPA LAMINATION",
        "image": "<?php echo SITE_URL; ?>/assets/images/logo.png",
        "@id": "<?php echo SITE_URL; ?>",
        "url": "<?php echo SITE_URL; ?>",
        "telephone": "+918619405320",
        "email": "luckyparwani4455@gmail.com",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Opp. Agarwal Dharamshala, Bus Stand Road",
            "addressLocality": "Alwar",
            "addressRegion": "Rajasthan",
            "postalCode": "301001",
            "addressCountry": "IN"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": 27.5530,
            "longitude": 76.6346
        },
        "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": [
                "Monday",
                "Tuesday",
                "Wednesday",
                "Thursday",
                "Friday",
                "Saturday"
            ],
            "opens": "10:00",
            "closes": "20:00"
        },
        "priceRange": "₹₹",
        "description": "Your trusted source for phone accessories, spare parts, and professional repair services in Alwar, Rajasthan.",
        "sameAs": [
            "https://www.facebook.com/gurukripalamination",
            "https://www.instagram.com/gurukripalamination"
        ]
    }
    </script>
    
    <!-- Chatbot -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/chatbot.css">
    <script src="<?php echo SITE_URL; ?>/assets/js/chatbot.js"></script>
</body>
</html>
