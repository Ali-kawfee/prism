@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<header class="relative min-h-[70vh] sm:min-h-[80vh] flex items-center justify-center overflow-hidden bg-prism-light dark:bg-prism-dark">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero_kurti.png') }}" alt="PRISM THREADS premium boutique showcase backdrop" class="w-full h-full object-cover object-center filter brightness-[0.85] dark:brightness-[0.7]">
        <div class="absolute inset-0 bg-gradient-to-t from-prism-light via-prism-light/70 to-transparent dark:from-prism-dark dark:via-prism-dark/85"></div>
    </div>
    
    <div class="relative z-10 max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-[10px] font-bold tracking-[0.25em] uppercase bg-white/40 dark:bg-black/40 text-prism-maroon dark:text-prism-gold border border-prism-gold/25 backdrop-blur-md">
            ✨ Handcrafted Slow Luxury
        </span>
        
        <h1 class="font-serif text-4xl sm:text-5xl lg:text-7xl font-bold leading-tight text-prism-dark dark:text-white drop-shadow-sm">
            Threads That <br>
            <span class="italic text-prism-gold font-normal">Reflect You</span>
        </h1>
        
        <p class="text-sm sm:text-base lg:text-lg text-gray-700 dark:text-gray-300 max-w-xl mx-auto leading-relaxed font-sans font-light">
            Refracting Nepalese heritage textiles into contemporary silhouettes. Each piece is hand-tailored in the Kathmandu Valley, designed to honor slow craftsmanship and your modern grace.
        </p>
        
        <div class="flex justify-center pt-2">
            <a href="#catalog" class="group px-8 py-3.5 bg-prism-maroon hover:bg-prism-maroon/90 text-white font-semibold rounded-full shadow-lg hover:shadow-xl hover:shadow-prism-maroon/15 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-3 text-xs tracking-widest uppercase">
                <span>Shop the Collection</span>
                <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </div>
</header>

<!-- Featured Categories -->
<section id="collections" class="py-16 sm:py-24 bg-white dark:bg-[#121310] border-b border-gray-100 dark:border-white/5 scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center space-y-4 mb-16">
            <span class="text-[10px] font-bold text-prism-gold uppercase tracking-[0.25em] block">Our Curation</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight">Featured Categories</h2>
            <div class="w-12 h-px bg-prism-gold mx-auto mt-2"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card 1 -->
            <button onclick="window.selectCatalogCategory('kurtis', 'Daily Wear')" class="group relative aspect-[4/5] rounded-2xl overflow-hidden border border-gray-100 dark:border-white/5 shadow-sm text-left hover:-translate-y-1 transition-all duration-300">
                <img src="{{ asset('images/indigo_kurti.png') }}" alt="Daily Wear Kurtis" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-750 brightness-[0.85]">
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6 text-white space-y-1">
                    <h3 class="font-serif text-lg font-bold">Daily Wear Kurtis</h3>
                    <p class="text-[10px] text-gray-300 uppercase tracking-widest">Breathable & Classic</p>
                </div>
            </button>
            
            <!-- Card 2 -->
            <button onclick="window.selectCatalogCategory('kurtis', 'Office Wear')" class="group relative aspect-[4/5] rounded-2xl overflow-hidden border border-gray-100 dark:border-white/5 shadow-sm text-left hover:-translate-y-1 transition-all duration-300">
                <img src="{{ asset('images/pastel_kurti.png') }}" alt="Office Wear Collection" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-750 brightness-[0.85]">
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6 text-white space-y-1">
                    <h3 class="font-serif text-lg font-bold">Office Wear Collection</h3>
                    <p class="text-[10px] text-gray-300 uppercase tracking-widest">Minimal & Sophisticated</p>
                </div>
            </button>

            <!-- Card 3 -->
            <button onclick="window.selectCatalogCategory('kurtis', 'Festive Wear')" class="group relative aspect-[4/5] rounded-2xl overflow-hidden border border-gray-100 dark:border-white/5 shadow-sm text-left hover:-translate-y-1 transition-all duration-300">
                <img src="{{ asset('images/crimson_kurti.png') }}" alt="Festive Collection" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-750 brightness-[0.85]">
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6 text-white space-y-1">
                    <h3 class="font-serif text-lg font-bold">Festive Collection</h3>
                    <p class="text-[10px] text-gray-300 uppercase tracking-widest">Zari & Thread Details</p>
                </div>
            </button>

            <!-- Card 4 -->
            <button onclick="window.selectCatalogCategory('kurtis', 'Premium Designer')" class="group relative aspect-[4/5] rounded-2xl overflow-hidden border border-gray-100 dark:border-white/5 shadow-sm text-left hover:-translate-y-1 transition-all duration-300">
                <img src="{{ asset('images/silk_mandala_kurti.png') }}" alt="Premium Designer Kurtis" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-750 brightness-[0.85]">
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6 text-white space-y-1">
                    <h3 class="font-serif text-lg font-bold">Premium Designer Kurtis</h3>
                    <p class="text-[10px] text-gray-300 uppercase tracking-widest">Slow Silk Weaves</p>
                </div>
            </button>
        </div>
    </div>
</section>

<!-- Interactive Shop Catalog (Filters & Product Grid) -->
<section id="catalog" class="py-16 sm:py-24 bg-[#FAF9F6] dark:bg-prism-dark scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="max-w-3xl mx-auto text-center space-y-4 mb-16">
            <span class="text-[10px] font-bold text-prism-gold uppercase tracking-[0.25em] block">The Atelier</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight">Explore Our Catalogue</h2>
            <div class="w-12 h-px bg-prism-gold mx-auto mt-2"></div>
        </div>

        <!-- Filter and Search Bar -->
        <div class="bg-white dark:bg-[#121310] border border-gray-100 dark:border-white/5 p-6 rounded-2xl shadow-sm mb-10 space-y-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                
                <!-- Category Tabs -->
                <div class="flex flex-wrap items-center gap-2">
                    <button onclick="window.setFilterCategory('all')" id="tab-cat-all" class="px-5 py-2 rounded-full text-xs font-semibold uppercase tracking-wider transition-all duration-200 bg-prism-maroon text-white">
                        All Items
                    </button>
                    <button onclick="window.setFilterCategory('kurtis')" id="tab-cat-kurtis" class="px-5 py-2 rounded-full text-xs font-semibold uppercase tracking-wider transition-all duration-200 border border-gray-200 dark:border-gray-800 text-gray-600 dark:text-gray-300 hover:border-prism-gold">
                        Kurtis
                    </button>
                    <button onclick="window.setFilterCategory('accessories')" id="tab-cat-accessories" class="px-5 py-2 rounded-full text-xs font-semibold uppercase tracking-wider transition-all duration-200 border border-gray-200 dark:border-gray-800 text-gray-600 dark:text-gray-300 hover:border-prism-gold">
                        Accessories
                    </button>
                </div>

                <!-- Sort & Size Selection -->
                <div class="flex flex-wrap items-center gap-3">
                    <!-- Size filter -->
                    <div class="relative">
                        <select onchange="window.setFilterSize(this.value)" class="appearance-none px-4 py-2 pr-8 text-xs font-semibold uppercase tracking-wider bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-gray-800 rounded-xl focus:outline-none focus:border-prism-gold text-gray-700 dark:text-gray-300">
                            <option value="all">All Sizes</option>
                            <option value="S">Size S</option>
                            <option value="M">Size M</option>
                            <option value="L">Size L</option>
                            <option value="XL">Size XL</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-gray-400">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>

                    <!-- Sort options -->
                    <div class="relative">
                        <select onchange="window.setCatalogSort(this.value)" class="appearance-none px-4 py-2 pr-8 text-xs font-semibold uppercase tracking-wider bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-gray-800 rounded-xl focus:outline-none focus:border-prism-gold text-gray-700 dark:text-gray-300">
                            <option value="best">Best Match</option>
                            <option value="low-high">Price: Low to High</option>
                            <option value="high-low">Price: High to Low</option>
                            <option value="reviews">Popularity</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-gray-400">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

            </div>
            
            <!-- Price Range Filter Slider -->
            <div class="pt-4 border-t border-gray-50 dark:border-white/5 flex items-center justify-between gap-6 text-xs text-gray-500">
                <div class="flex items-center gap-2">
                    <span class="font-medium uppercase tracking-wider">Max Budget:</span>
                    <span id="price-slider-value" class="font-bold text-prism-maroon">NPR 6,000</span>
                </div>
                <input type="range" min="500" max="6000" step="100" value="6000" oninput="window.setFilterPrice(this.value)" class="flex-grow max-w-xs accent-prism-maroon h-1 bg-gray-200 rounded-lg appearance-none cursor-pointer">
            </div>
        </div>

        <!-- Product Cards Grid -->
        <div id="catalog-grid" class="grid grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-10 sm:gap-x-6 sm:gap-y-12 lg:gap-8 transition-all duration-300">
            <!-- Dynamic products populate here -->
        </div>

    </div>
</section>

<!-- Featured Collection Lookbook split-banner -->
<section class="py-20 bg-white dark:bg-[#121310] border-t border-b border-gray-100 dark:border-white/5 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            
            <!-- Left: Lookbook image -->
            <div class="lg:col-span-7 relative">
                <div class="absolute inset-0 bg-prism-gold/10 rounded-3xl blur-3xl transform rotate-3"></div>
                <div class="relative overflow-hidden aspect-[16/10] w-full rounded-2xl shadow-md">
                    <img src="{{ asset('images/hero_kurti.png') }}" alt="Craftsman lookbook editorial highlight" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Right: Lookbook details -->
            <div class="lg:col-span-5 space-y-6">
                <span class="text-[10px] font-bold text-prism-gold uppercase tracking-[0.25em] block">The Lookbook</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight">Monsoon Meadow <br><span class="italic font-normal">Collection</span></h2>
                <p class="text-xs sm:text-sm text-gray-500 leading-relaxed font-light">
                    Inspired by the rich landscapes of the Kathmandu Valley following the monsoon, this capsule features soft sage greens, deep ruby madder roots, and handloom cottons that breathe effortlessly with the skin.
                </p>
                <div class="pt-2">
                    <button onclick="window.selectCatalogCategory('kurtis', 'Festive Wear')" class="px-6 py-2.5 bg-prism-maroon hover:bg-prism-maroon/90 text-white font-semibold text-xs uppercase tracking-wider rounded-xl shadow-md transition-all">
                        View Editorial
                    </button>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Customer Testimonials -->
<section class="py-20 bg-[#FAF9F6] dark:bg-prism-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center space-y-4 mb-16">
            <span class="text-[10px] font-bold text-prism-gold uppercase tracking-[0.25em] block">Prism Muses</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight">Loved by Our Community</h2>
            <div class="w-12 h-px bg-prism-gold mx-auto mt-2"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Review 1 -->
            <div class="bg-white dark:bg-[#121310] border border-gray-100 dark:border-white/5 p-6 rounded-2xl shadow-sm space-y-4 flex flex-col justify-between">
                <p class="text-xs text-gray-500 dark:text-gray-400 italic leading-relaxed font-light">
                    "I ordered the Royale Crimson Kurti Set. The stitching is absolutely premium, and the fabric has a beautiful drape that feels luxurious yet light. Delivery took less than 24 hours in Kathmandu!"
                </p>
                <div>
                    <div class="flex text-prism-gold text-xs gap-0.5">★★★★★</div>
                    <h4 class="font-serif font-bold text-sm text-gray-800 dark:text-gray-200 mt-2">Aarya Shrestha</h4>
                    <p class="text-[10px] text-gray-400">Verified Buyer, Patan</p>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="bg-white dark:bg-[#121310] border border-gray-100 dark:border-white/5 p-6 rounded-2xl shadow-sm space-y-4 flex flex-col justify-between">
                <p class="text-xs text-gray-500 dark:text-gray-400 italic leading-relaxed font-light">
                    "The Leather Dhaka Tote bag is exceptional. I take it to the office daily and always get asked where it is from. The combination of handloom textile and tan leather details is perfect."
                </p>
                <div>
                    <div class="flex text-prism-gold text-xs gap-0.5">★★★★★</div>
                    <h4 class="font-serif font-bold text-sm text-gray-800 dark:text-gray-200 mt-2">Priyanka Joshi</h4>
                    <p class="text-[10px] text-gray-400">Verified Buyer, Lalitpur</p>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="bg-white dark:bg-[#121310] border border-gray-100 dark:border-white/5 p-6 rounded-2xl shadow-sm space-y-4 flex flex-col justify-between">
                <p class="text-xs text-gray-500 dark:text-gray-400 italic leading-relaxed font-light">
                    "Beautifully packaged! The Gold Jhumka earrings are lightweight and look stunning. Outstanding customer support—they immediately clarified sizing options via email."
                </p>
                <div>
                    <div class="flex text-prism-gold text-xs gap-0.5">★★★★★</div>
                    <h4 class="font-serif font-bold text-sm text-gray-800 dark:text-gray-200 mt-2">Sabina Chettri</h4>
                    <p class="text-[10px] text-gray-400">Verified Buyer, Pokhara</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Story / Handlooms -->
<section id="craftsmanship" class="py-20 bg-white dark:bg-[#121310] border-t border-b border-gray-100 dark:border-white/5 overflow-hidden scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <!-- Left image panel -->
            <div class="relative flex justify-center">
                <div class="absolute inset-0 bg-gradient-to-br from-prism-gold/10 to-prism-maroon/10 rounded-3xl blur-3xl transform rotate-6"></div>
                <div class="relative w-full max-w-md bg-white/5 dark:bg-black/10 border border-white/20 p-4 rounded-3xl shadow-xl">
                    <img src="{{ asset('images/matching_bag.png') }}" alt="Detail of weavers work on Nepali handloom" class="rounded-2xl w-full h-[400px] object-cover">
                </div>
            </div>

            <!-- Right details -->
            <div class="space-y-6">
                <span class="text-[10px] font-bold text-prism-gold uppercase tracking-[0.25em] block">Our Story</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight">Fashion That Fits Your Everyday</h2>
                <div class="space-y-4 text-xs sm:text-sm text-gray-500 leading-relaxed font-light">
                    <p>
                        At <strong>PRISM THREADS</strong>, we believe style should be effortless, elegant, and accessible.
                    </p>
                    <p>
                        Founded with a passion for modern ethnic fashion, PRISM THREADS brings together a carefully curated collection of kurtis, accessories, and everyday fashion essentials for women who value both comfort and confidence.
                    </p>
                    <p>
                        Our goal is simple: to make beautiful fashion easy to discover and shop online. From casual daily wear to festive favorites, every piece in our collection is selected with attention to quality, design, and wearability.
                    </p>
                    <p>
                        Whether you're dressing for work, a family gathering, a celebration, or simply your day-to-day life, PRISM THREADS offers styles that help you express yourself with ease.
                    </p>
                    <p>
                        More than just an online store, we are a fashion destination dedicated to helping women find pieces they love, wear often, and feel great in.
                    </p>
                    <div class="pt-4 border-t border-gray-100 dark:border-white/5">
                        <p class="text-prism-gold font-semibold text-xs tracking-wider uppercase">
                            PRISM THREADS — Where Style Meets Simplicity.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Instagram Style Gallery -->
<section class="py-20 bg-[#FAF9F6] dark:bg-prism-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center space-y-4 mb-16">
            <span class="text-[10px] font-bold text-prism-gold uppercase tracking-[0.25em] block">#PRISMMUSES</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight">Styled on You</h2>
            <div class="w-12 h-px bg-prism-gold mx-auto mt-2"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="relative overflow-hidden group aspect-square rounded-2xl shadow-sm">
                <img src="{{ asset('images/crimson_kurti.png') }}" alt="Customer style 1" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-300">
                    <span class="text-white text-xs font-semibold tracking-wider">@PrismThreads</span>
                </div>
            </div>
            <div class="relative overflow-hidden group aspect-square rounded-2xl shadow-sm">
                <img src="{{ asset('images/silk_mandala_kurti.png') }}" alt="Customer style 2" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-300">
                    <span class="text-white text-xs font-semibold tracking-wider">@PrismThreads</span>
                </div>
            </div>
            <div class="relative overflow-hidden group aspect-square rounded-2xl shadow-sm">
                <img src="{{ asset('images/indigo_kurti.png') }}" alt="Customer style 3" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-300">
                    <span class="text-white text-xs font-semibold tracking-wider">@PrismThreads</span>
                </div>
            </div>
            <div class="relative overflow-hidden group aspect-square rounded-2xl shadow-sm">
                <img src="{{ asset('images/pastel_kurti.png') }}" alt="Customer style 4" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-300">
                    <span class="text-white text-xs font-semibold tracking-wider">@PrismThreads</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Signup -->
<section class="py-20 bg-white dark:bg-[#121310] border-t border-gray-100 dark:border-white/5">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        <span class="text-[10px] font-bold text-prism-gold uppercase tracking-[0.25em] block">Atelier Newsletter</span>
        <h2 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white leading-tight">Join the World of PRISM THREADS</h2>
        <p class="text-xs sm:text-sm text-gray-500 max-w-md mx-auto leading-relaxed font-light">
            Subscribe to receive exclusive access to early collections, artisan stories, and slow luxury styling updates.
        </p>
        <div class="pt-4 max-w-md mx-auto">
            <form class="flex flex-col sm:flex-row gap-2" onsubmit="event.preventDefault(); document.getElementById('newsletter-success').classList.remove('hidden'); this.reset();">
                <input type="email" placeholder="Enter your email address" required class="flex-grow px-5 py-3 text-xs bg-gray-50 dark:bg-black/20 border border-gray-200 dark:border-gray-800 rounded-xl focus:outline-none focus:border-prism-gold text-gray-800 dark:text-gray-200">
                <button type="submit" class="px-6 py-3 bg-prism-maroon hover:bg-prism-maroon/95 text-white text-xs font-semibold uppercase tracking-widest rounded-xl transition-all shadow-md">Subscribe</button>
            </form>
            <p id="newsletter-success" class="hidden text-xs text-prism-gold font-semibold mt-3">Thank you for joining our newsletter!</p>
        </div>
    </div>
</section>

<!-- Quick View Modal Markup -->
<div id="quickview-modal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white dark:bg-[#121310] w-full max-w-3xl rounded-2xl shadow-2xl border border-prism-gold/10 dark:border-white/5 overflow-hidden flex flex-col md:flex-row max-h-[90vh] transition-all duration-300">
        <!-- Left: Image Gallery -->
        <div class="md:w-1/2 p-6 flex flex-col justify-center bg-gray-50 dark:bg-black/10">
            <div class="aspect-[3/4] w-full rounded-xl overflow-hidden shadow-sm bg-white dark:bg-black/5">
                <img id="qv-main-img" src="" alt="" class="w-full h-full object-cover">
            </div>
        </div>
        <!-- Right: Details -->
        <div class="md:w-1/2 p-6 flex flex-col justify-between overflow-y-auto max-h-[80vh] md:max-h-none">
            <div class="space-y-4">
                <div class="flex justify-between items-start">
                    <div>
                        <span id="qv-cat" class="text-[10px] font-bold text-prism-gold uppercase tracking-wider block">Kurtis</span>
                        <h3 id="qv-name" class="font-serif text-lg font-bold text-gray-900 dark:text-white mt-1">Product Name</h3>
                    </div>
                    <button onclick="window.closeQuickView()" class="p-1 rounded-full hover:bg-black/5 dark:hover:bg-white/5 text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <div class="flex items-center gap-2">
                    <div id="qv-stars" class="text-prism-gold text-xs">★★★★★</div>
                    <span id="qv-reviews" class="text-[10px] text-gray-400 font-medium">(0 reviews)</span>
                </div>
                <div class="flex items-baseline gap-3">
                    <span id="qv-price" class="text-lg font-bold text-prism-maroon">NPR 0</span>
                    <span id="qv-orig-price" class="text-xs text-gray-400 line-through">NPR 0</span>
                </div>
                <p id="qv-desc" class="text-xs text-gray-500 leading-relaxed font-light">Product description goes here.</p>
                
                <!-- Sizes -->
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-2">Select Size</span>
                    <div id="qv-sizes-container" class="flex gap-2">
                        <!-- Populated by JS -->
                    </div>
                </div>
                <!-- Colors -->
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-2">Select Color</span>
                    <div id="qv-colors-container" class="flex gap-2 items-center">
                        <!-- Populated by JS -->
                    </div>
                </div>
            </div>
            
            <div class="pt-6 border-t border-gray-100 dark:border-white/5 mt-6">
                <button id="qv-add-btn" class="w-full py-3 bg-prism-maroon hover:bg-prism-maroon/90 text-white font-semibold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md">
                    Add to Cart
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Homepage Logic (Catalog Rendering, Search & Filters, Testimonials) -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // Filter state variables
        let currentCategory = 'all';
        let currentSubcategory = 'all';
        let currentSize = 'all';
        let currentSearchQuery = '';
        let currentMaxPrice = 6000;
        let currentSort = 'best';

        // Selectors
        const catalogGrid = document.getElementById('catalog-grid');
        const priceSliderValue = document.getElementById('price-slider-value');

        // Initial catalog render
        renderCatalog();

        // 1. Render Catalog Grid
        function renderCatalog() {
            if (!catalogGrid) return;

            let filtered = window.productsDb.filter(p => {
                const matchCategory = (currentCategory === 'all' || p.category === currentCategory);
                const matchSubcategory = (currentSubcategory === 'all' || p.subcategory.includes(currentSubcategory) || p.type.includes(currentSubcategory));
                const matchSize = (currentSize === 'all' || p.sizes.includes(currentSize));
                const matchPrice = (p.price <= currentMaxPrice);
                
                const searchLower = currentSearchQuery.toLowerCase();
                const matchSearch = (!currentSearchQuery || 
                                      p.name.toLowerCase().includes(searchLower) || 
                                      p.desc.toLowerCase().includes(searchLower) || 
                                      p.subcategory.toLowerCase().includes(searchLower));

                return matchCategory && matchSubcategory && matchSize && matchPrice && matchSearch;
            });

            // Sorting logic
            if (currentSort === 'low-high') {
                filtered.sort((a, b) => a.price - b.price);
            } else if (currentSort === 'high-low') {
                filtered.sort((a, b) => b.price - a.price);
            } else if (currentSort === 'reviews') {
                filtered.sort((a, b) => b.reviews - a.reviews);
            }

            if (filtered.length === 0) {
                catalogGrid.innerHTML = `
                    <div class="col-span-full py-16 text-center text-gray-400 space-y-2">
                        <svg class="w-10 h-10 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <p class="text-xs uppercase tracking-wider font-semibold">No matching items found</p>
                        <p class="text-xs text-gray-500 font-light">Try adjusting your pricing, size filter, or search query.</p>
                    </div>
                `;
                return;
            }

            let html = '';
            filtered.forEach(p => {
                const isWishlisted = window.wishlist.includes(p.id);
                const hasDiscount = p.originalPrice && p.originalPrice > p.price;
                const savings = hasDiscount ? Math.round(((p.originalPrice - p.price) / p.originalPrice) * 100) : 0;

                html += `
                    <div class="group flex flex-col bg-white dark:bg-[#121310] rounded-2xl overflow-hidden shadow-sm hover:shadow-md dark:shadow-none dark:border dark:border-white/5 transition-all duration-300">
                        <!-- Image Container with Hover Actions -->
                        <div class="relative overflow-hidden aspect-[3/4] w-full bg-gray-50 dark:bg-black/10">
                            <img src="${p.image}" alt="${p.name}" class="w-full h-full object-cover object-center transform group-hover:scale-103 transition-transform duration-700 ease-out">
                            
                            <!-- Wishlist Heart Overlay -->
                            <button onclick="window.toggleWishlist(${p.id})" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/80 dark:bg-black/80 backdrop-blur-md border border-gray-150/10 flex items-center justify-center text-gray-600 hover:text-prism-maroon transition-colors shadow-sm" aria-label="Toggle Wishlist">
                                <svg class="w-4 h-4 ${isWishlisted ? 'fill-prism-maroon text-prism-maroon' : 'text-gray-500'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>

                            <!-- Occasion tag badge -->
                            <span class="absolute top-4 left-4 px-2.5 py-1 bg-prism-light/95 dark:bg-[#121310]/95 text-prism-dark dark:text-prism-gold text-[9px] font-bold uppercase tracking-wider rounded-lg shadow-sm border border-prism-gold/10">
                                ${p.type}
                            </span>
                        </div>

                        <!-- Details Block -->
                        <div class="p-4 sm:p-5 flex-grow flex flex-col justify-between">
                            <div class="space-y-1">
                                <div class="flex justify-between items-center text-[9px] uppercase tracking-wider text-prism-gold font-medium">
                                    <span>${p.subcategory}</span>
                                    <span class="text-gray-400">★ ${p.rating.toFixed(1)}</span>
                                </div>
                                <h3 class="font-serif text-sm font-bold text-gray-800 dark:text-gray-200 line-clamp-1 group-hover:text-prism-gold transition-colors">
                                    ${p.name}
                                </h3>
                                <p class="text-[10px] text-gray-400 dark:text-gray-500 leading-relaxed line-clamp-2 font-light mt-0.5">${p.desc}</p>
                            </div>
                            
                            <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-50 dark:border-white/5">
                                <div class="flex items-baseline gap-1.5">
                                    <span class="font-serif text-sm font-bold text-prism-dark dark:text-gray-150">
                                        NPR ${p.price.toLocaleString()}
                                    </span>
                                    ${hasDiscount ? `<span class="text-[10px] text-gray-400 line-through">NPR ${p.originalPrice.toLocaleString()}</span>` : ''}
                                </div>
                                
                                <div class="flex items-center gap-1.5">
                                    <button onclick="window.openQuickView(${p.id})" class="p-1.5 border border-gray-200 dark:border-gray-800 hover:border-prism-gold hover:text-prism-gold text-gray-400 rounded-lg transition-colors" title="Quick View">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </button>
                                    <button onclick="window.catalogAddToCart(this, ${p.id})" class="p-1.5 bg-prism-maroon hover:bg-prism-maroon/90 text-white rounded-lg transition-colors shadow-sm" title="Add to Cart">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            catalogGrid.innerHTML = html;
        }

        // 2. Select Category Tabs
        window.setFilterCategory = function (cat) {
            currentCategory = cat;
            currentSubcategory = 'all'; // reset subcategory on top level change
            
            // Toggle active classes
            ['all', 'kurtis', 'accessories'].forEach(c => {
                const btn = document.getElementById(`tab-cat-${c}`);
                if (btn) {
                    btn.classList.remove('bg-prism-maroon', 'text-white');
                    btn.classList.add('border', 'border-gray-200', 'dark:border-gray-800', 'text-gray-600', 'dark:text-gray-300');
                }
            });

            const activeBtn = document.getElementById(`tab-cat-${cat}`);
            if (activeBtn) {
                activeBtn.classList.remove('border', 'border-gray-200', 'dark:border-gray-800', 'text-gray-600', 'dark:text-gray-300');
                activeBtn.classList.add('bg-prism-maroon', 'text-white');
            }

            renderCatalog();
        };

        // 3. Select Category from Grid Cards
        window.selectCatalogCategory = function (cat, sub) {
            currentCategory = cat;
            currentSubcategory = sub;
            
            // Navigate to catalog
            const catSec = document.getElementById('catalog');
            if (catSec) {
                catSec.scrollIntoView({ behavior: 'smooth' });
            }

            // Sync active tab classes
            window.setFilterCategory(cat);
            renderCatalog();
        };

        // 4. Set Filters
        window.setFilterSize = function (size) {
            currentSize = size;
            renderCatalog();
        };

        window.setCatalogSort = function (sort) {
            currentSort = sort;
            renderCatalog();
        };

        window.setFilterPrice = function (val) {
            currentMaxPrice = parseInt(val);
            if (priceSliderValue) {
                priceSliderValue.innerText = `NPR ${currentMaxPrice.toLocaleString()}`;
            }
            renderCatalog();
        };

        // 5. Global Search Events
        window.addEventListener('catalog-search', function (e) {
            currentSearchQuery = e.detail.query;
            const catSec = document.getElementById('catalog');
            if (catSec && currentSearchQuery.length === 1) {
                // scroll to catalog once search begins
                catSec.scrollIntoView({ behavior: 'smooth' });
            }
            renderCatalog();
        });

        // 6. Listen to Wishlist modifications to re-sync hearts
        window.addEventListener('wishlist-updated', function () {
            renderCatalog();
        });

        // 7. Add to cart button animation
        window.catalogAddToCart = function (btn, id) {
            window.addToCart(id, 'M');
            
            // Animate checkmark on button
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>';
            btn.classList.remove('bg-prism-maroon');
            btn.classList.add('bg-prism-gold');

            setTimeout(() => {
                btn.innerHTML = originalHtml;
                btn.classList.remove('bg-prism-gold');
                btn.classList.add('bg-prism-maroon');
            }, 1500);
        };

        // 8. Quick View Operations
        let activeQvProduct = null;
        let selectedQvSize = 'M';
        let selectedQvColor = null;

        window.openQuickView = function (productId) {
            const prod = window.productsDb.find(p => p.id == productId);
            if (!prod) return;

            activeQvProduct = prod;
            selectedQvSize = prod.sizes[0] || 'M';
            selectedQvColor = prod.colors ? prod.colors[0] : null;

            // Populate Modal
            document.getElementById('qv-main-img').src = prod.image;
            document.getElementById('qv-cat').innerText = prod.subcategory;
            document.getElementById('qv-name').innerText = prod.name;
            document.getElementById('qv-desc').innerText = prod.desc;
            document.getElementById('qv-price').innerText = `NPR ${prod.price.toLocaleString()}`;
            
            const origPriceEl = document.getElementById('qv-orig-price');
            if (prod.originalPrice && prod.originalPrice > prod.price) {
                origPriceEl.innerText = `NPR ${prod.originalPrice.toLocaleString()}`;
                origPriceEl.classList.remove('hidden');
            } else {
                origPriceEl.classList.add('hidden');
            }

            // Pop Size Buttons
            const sizeContainer = document.getElementById('qv-sizes-container');
            sizeContainer.innerHTML = '';
            prod.sizes.forEach(sz => {
                const btn = document.createElement('button');
                btn.innerText = sz;
                btn.className = `w-8 h-8 rounded-lg border text-xs font-semibold uppercase tracking-wider flex items-center justify-center transition-all ${sz === selectedQvSize ? 'bg-prism-maroon text-white border-prism-maroon' : 'border-gray-200 text-gray-600 hover:border-prism-gold'}`;
                btn.onclick = () => {
                    selectedQvSize = sz;
                    // highlight active size button
                    Array.from(sizeContainer.children).forEach(child => {
                        child.className = `w-8 h-8 rounded-lg border text-xs font-semibold uppercase tracking-wider flex items-center justify-center transition-all border-gray-200 text-gray-600 hover:border-prism-gold`;
                    });
                    btn.className = `w-8 h-8 rounded-lg border text-xs font-semibold uppercase tracking-wider flex items-center justify-center transition-all bg-prism-maroon text-white border-prism-maroon`;
                };
                sizeContainer.appendChild(btn);
            });

            // Pop Color buttons
            const colorContainer = document.getElementById('qv-colors-container');
            colorContainer.innerHTML = '';
            if (prod.colors && prod.colors.length > 0) {
                prod.colors.forEach(col => {
                    const btn = document.createElement('button');
                    btn.title = col;
                    btn.className = `w-6 h-6 rounded-full border border-black/10 cursor-pointer focus:outline-none transition-all ${col === selectedQvColor ? 'ring-2 ring-prism-maroon ring-offset-2 scale-110' : 'ring-0'}`;
                    
                    // Simple background colors mapping
                    let bg = '#eee';
                    if (col.toLowerCase() === 'crimson') bg = '#7A1F2B';
                    else if (col.toLowerCase() === 'indigo') bg = '#2f3727';
                    else if (col.toLowerCase() === 'gold') bg = '#C8A96B';
                    else if (col.toLowerCase() === 'olive') bg = '#839171';
                    else if (col.toLowerCase() === 'maroon') bg = '#7A1F2B';
                    else if (col.toLowerCase().includes('blue')) bg = '#a3b19b';
                    else if (col.toLowerCase().includes('cream')) bg = '#F8F6F2';
                    
                    btn.style.backgroundColor = bg;

                    btn.onclick = () => {
                        selectedQvColor = col;
                        Array.from(colorContainer.children).forEach(child => {
                            child.classList.remove('ring-2', 'ring-prism-maroon', 'ring-offset-2', 'scale-110');
                        });
                        btn.classList.add('ring-2', 'ring-prism-maroon', 'ring-offset-2', 'scale-110');
                    };
                    colorContainer.appendChild(btn);
                });
            } else {
                colorContainer.innerHTML = `<span class="text-xs text-gray-400">One Color Option</span>`;
            }

            // Wire add to cart button
            const addBtn = document.getElementById('qv-add-btn');
            addBtn.innerHTML = 'Add to Cart';
            addBtn.className = 'w-full py-3 bg-prism-maroon hover:bg-prism-maroon/90 text-white font-semibold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md';
            addBtn.onclick = () => {
                window.addToCart(prod.id, selectedQvSize, selectedQvColor);
                addBtn.innerHTML = 'Added!';
                addBtn.className = 'w-full py-3 bg-prism-gold text-white font-semibold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md';
                setTimeout(() => {
                    window.closeQuickView();
                }, 800);
            };

            // Show Modal
            const modal = document.getElementById('quickview-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        };

        window.closeQuickView = function () {
            const modal = document.getElementById('quickview-modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        };
    });
</script>
@endsection
