@extends('layouts.app')

@section('title', 'Royale Crimson Cotton Kurti Set | PRISM THREADS')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 lg:py-16">
    
    <!-- Breadcrumbs navigation -->
    <nav class="flex items-center gap-2 text-[10px] sm:text-xs text-gray-500 uppercase tracking-widest mb-8 sm:mb-12 font-semibold">
        <a href="/" class="hover:text-prism-gold transition-colors">Home</a>
        <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
        <a href="/#catalog" class="hover:text-prism-gold transition-colors">Shop All</a>
        <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
        <span class="text-gray-700 dark:text-gray-300">Traditional Kurtis</span>
    </nav>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
        
        <!-- Left: Image Gallery -->
        <div class="lg:col-span-6 space-y-4">
            <!-- Large Main Image -->
            <div class="relative aspect-[3/4] w-full overflow-hidden rounded-2xl border border-gray-150/10 shadow-sm bg-white dark:bg-black/10">
                <img id="main-product-image" src="{{ asset('images/crimson_kurti.png') }}" alt="Royale Crimson Cotton Kurti Set" class="w-full h-full object-cover object-center transition-all duration-300">
                <span class="absolute top-4 left-4 px-3 py-1 bg-prism-gold text-white text-[10px] font-bold uppercase tracking-wider rounded-full shadow-sm">
                    Collection Highlight
                </span>
            </div>

            <!-- Thumbnail Selector Gallery -->
            <div class="grid grid-cols-3 gap-4">
                <!-- Thumbnail 1 -->
                <button class="thumbnail-btn aspect-[3/4] rounded-xl overflow-hidden border-2 border-prism-maroon transition-all bg-white dark:bg-black/10 focus:outline-none" data-image="{{ asset('images/crimson_kurti.png') }}" aria-label="Product view 1">
                    <img src="{{ asset('images/crimson_kurti.png') }}" alt="Crimson Kurti View" class="w-full h-full object-cover">
                </button>
                <!-- Thumbnail 2 -->
                <button class="thumbnail-btn aspect-[3/4] rounded-xl overflow-hidden border-2 border-transparent hover:border-prism-gold/30 transition-all bg-white dark:bg-black/10 focus:outline-none" data-image="{{ asset('images/silk_mandala_kurti.png') }}" aria-label="Product view 2">
                    <img src="{{ asset('images/silk_mandala_kurti.png') }}" alt="Silk Mandala View" class="w-full h-full object-cover">
                </button>
                <!-- Thumbnail 3 -->
                <button class="thumbnail-btn aspect-[3/4] rounded-xl overflow-hidden border-2 border-transparent hover:border-prism-gold/30 transition-all bg-white dark:bg-black/10 focus:outline-none" data-image="{{ asset('images/indigo_kurti.png') }}" aria-label="Product view 3">
                    <img src="{{ asset('images/indigo_kurti.png') }}" alt="Indigo Kurti View" class="w-full h-full object-cover">
                </button>
            </div>
        </div>

        <!-- Right: Product selection details -->
        <div class="lg:col-span-6 space-y-6 sm:space-y-8">
            
            <!-- Category and Title -->
            <div class="space-y-2">
                <span class="text-[10px] font-bold text-prism-gold uppercase tracking-[0.25em] block">Slow Handloom Weaves</span>
                <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white leading-tight">
                    Royale Crimson Cotton Kurti Set
                </h1>
            </div>

            <!-- Star Rating and Customer Reviews -->
            <div class="flex items-center gap-3">
                <div class="flex text-prism-gold text-sm" aria-label="5 out of 5 stars">
                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                </div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    (128 Verified Customer Reviews)
                </span>
            </div>

            <!-- Pricing Block -->
            <div class="flex items-baseline gap-4 border-t border-b border-gray-100 dark:border-white/5 py-4">
                <span class="text-2xl sm:text-3xl font-bold text-prism-maroon">
                    NPR 4,500
                </span>
                <span class="text-sm text-gray-400 line-through">
                    NPR 5,200
                </span>
                <span class="px-2.5 py-1 text-[10px] font-bold bg-prism-maroon/10 text-prism-maroon rounded-lg">
                    Save 13%
                </span>
            </div>

            <!-- Description -->
            <p class="text-xs sm:text-sm text-gray-500 leading-relaxed font-light">
                A celebration of color and heritage. Our signature Crimson Kurti Set is hand-tailored in the Kathmandu Valley from 100% premium handloom cotton. Designed with a gentle drape and subtle embroidered detailing, it offers effortless breathability and timeless comfort. A perfect statement piece for festive gatherings, family reunions, or elegant daily wear.
            </p>

            <!-- Selections: Sizes and Colors -->
            <div class="space-y-6">
                <!-- Size Selection -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Select Size</span>
                        <button onclick="alert('Standard Size Chart:\nSize S: Bust 34\", Length 42\"\nSize M: Bust 36\", Length 43\"\nSize L: Bust 38\", Length 44\"\nSize XL: Bust 40\", Length 44\"')" class="text-[10px] font-bold text-prism-gold hover:underline uppercase tracking-widest">Size Chart</button>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button class="size-btn w-10 h-10 rounded-xl border text-xs font-semibold uppercase tracking-wider flex items-center justify-center transition-all bg-prism-maroon text-white border-prism-maroon" data-size="S">S</button>
                        <button class="size-btn w-10 h-10 rounded-xl border text-xs font-semibold uppercase tracking-wider flex items-center justify-center transition-all border-gray-200 text-gray-600 hover:border-prism-gold" data-size="M">M</button>
                        <button class="size-btn w-10 h-10 rounded-xl border text-xs font-semibold uppercase tracking-wider flex items-center justify-center transition-all border-gray-200 text-gray-600 hover:border-prism-gold" data-size="L">L</button>
                        <button class="size-btn w-10 h-10 rounded-xl border text-xs font-semibold uppercase tracking-wider flex items-center justify-center transition-all border-gray-200 text-gray-600 hover:border-prism-gold" data-size="XL">XL</button>
                    </div>
                </div>

                <!-- Color Selection -->
                <div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-3">Select Color</span>
                    <div class="flex items-center gap-3">
                        <button class="color-btn w-8 h-8 rounded-full bg-[#7A1F2B] border border-black/10 focus:outline-none ring-2 ring-prism-maroon ring-offset-2 scale-110 transition-all" data-color="Crimson" title="Crimson"></button>
                        <button class="color-btn w-8 h-8 rounded-full bg-[#2f3727] border border-black/10 focus:outline-none ring-0 transition-all" data-color="Indigo" title="Royal Indigo"></button>
                        <button class="color-btn w-8 h-8 rounded-full bg-[#C8A96B] border border-black/10 focus:outline-none ring-0 transition-all" data-color="Gold" title="Gold / Amber"></button>
                    </div>
                </div>
            </div>

            <!-- Action buttons (Add to Cart / Add to Wishlist) -->
            <div class="grid grid-cols-5 gap-3 pt-4">
                <button id="add-to-cart-btn" class="col-span-4 py-4 bg-prism-maroon hover:bg-prism-maroon/90 text-white font-semibold text-xs uppercase tracking-widest rounded-xl transition-all shadow-md flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <span>Add to Cart</span>
                </button>
                <button id="wishlist-toggle-btn" class="col-span-1 border border-gray-200 dark:border-gray-800 hover:border-prism-maroon text-gray-500 rounded-xl transition-all flex items-center justify-center" aria-label="Add to Wishlist">
                    <svg id="wishlist-icon" class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </button>
            </div>

            <!-- Estimated Delivery Box -->
            <div class="bg-white dark:bg-[#121310] border border-gray-100 dark:border-white/5 rounded-2xl p-5 flex gap-4 items-start shadow-sm transition-colors duration-300">
                <div class="p-2.5 rounded-xl bg-prism-maroon/5 text-prism-maroon flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                    </svg>
                </div>
                <div class="space-y-1">
                    <h4 class="font-bold text-xs uppercase tracking-wider text-gray-800 dark:text-gray-200">Express Shipping</h4>
                    <ul class="text-xs text-gray-500 space-y-1 list-disc list-inside font-light">
                        <li>Kathmandu Valley: <strong class="text-gray-700 dark:text-gray-300 font-semibold">24 - 48 Hours</strong> (Free over NPR 10K)</li>
                        <li>Rest of Nepal: <strong class="text-gray-700 dark:text-gray-300 font-semibold">3 - 5 Business Days</strong></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Gallery and selections script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const productId = 1; // Crimson Kurti Set
        let selectedSize = 'S';
        let selectedColor = 'Crimson';

        // 1. Thumbnail Gallery Switcher
        const mainImage = document.getElementById('main-product-image');
        const thumbnails = document.querySelectorAll('.thumbnail-btn');

        thumbnails.forEach(thumb => {
            thumb.addEventListener('click', function () {
                const newSrc = this.getAttribute('data-image');
                if (mainImage && newSrc) {
                    mainImage.src = newSrc;
                }
                thumbnails.forEach(t => {
                    t.classList.remove('border-prism-maroon');
                    t.classList.add('border-transparent');
                });
                this.classList.remove('border-transparent');
                this.classList.add('border-prism-maroon');
            });
        });

        // 2. Sizes Toggle buttons
        const sizeButtons = document.querySelectorAll('.size-btn');
        sizeButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                selectedSize = this.getAttribute('data-size');
                sizeButtons.forEach(b => {
                    b.className = 'size-btn w-10 h-10 rounded-xl border text-xs font-semibold uppercase tracking-wider flex items-center justify-center transition-all border-gray-200 text-gray-600 hover:border-prism-gold';
                });
                this.className = 'size-btn w-10 h-10 rounded-xl border text-xs font-semibold uppercase tracking-wider flex items-center justify-center transition-all bg-prism-maroon text-white border-prism-maroon';
            });
        });

        // 3. Colors Toggle swatches
        const colorButtons = document.querySelectorAll('.color-btn');
        colorButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                selectedColor = this.getAttribute('data-color');
                colorButtons.forEach(b => {
                    b.className = 'color-btn w-8 h-8 rounded-full border border-black/10 focus:outline-none ring-0 transition-all';
                });
                this.className = 'color-btn w-8 h-8 rounded-full border border-black/10 focus:outline-none ring-2 ring-prism-maroon ring-offset-2 scale-110 transition-all';
            });
        });

        // 4. Wishlist Toggle Sync
        const wishlistBtn = document.getElementById('wishlist-toggle-btn');
        const wishlistIcon = document.getElementById('wishlist-icon');
        
        function updateWishlistButtonState() {
            const isWishlisted = window.wishlist.includes(productId);
            if (isWishlisted) {
                wishlistIcon.className = 'w-5 h-5 fill-prism-maroon text-prism-maroon';
            } else {
                wishlistIcon.className = 'w-5 h-5 text-gray-400';
            }
        }

        if (wishlistBtn) {
            wishlistBtn.addEventListener('click', function () {
                window.toggleWishlist(productId);
                updateWishlistButtonState();
            });
        }

        // 5. Add to Cart Operations
        const addToCartBtn = document.getElementById('add-to-cart-btn');
        if (addToCartBtn) {
            addToCartBtn.addEventListener('click', function () {
                window.addToCart(productId, selectedSize, selectedColor);
                
                // Add animated success state
                const originalHtml = addToCartBtn.innerHTML;
                addToCartBtn.innerHTML = '<span>Added to Cart!</span>';
                addToCartBtn.className = 'col-span-4 py-4 bg-prism-gold text-white font-semibold text-xs uppercase tracking-widest rounded-xl transition-all shadow-md flex items-center justify-center';

                setTimeout(() => {
                    addToCartBtn.innerHTML = originalHtml;
                    addToCartBtn.className = 'col-span-4 py-4 bg-prism-maroon hover:bg-prism-maroon/90 text-white font-semibold text-xs uppercase tracking-widest rounded-xl transition-all shadow-md flex items-center justify-center gap-2';
                }, 1500);
            });
        }

        // Initialize state
        updateWishlistButtonState();
    });
</script>
@endsection
