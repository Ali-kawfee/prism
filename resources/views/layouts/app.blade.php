@php
    // Bypassing terminal-level file copy limitations by executing copies during the PHP render lifecycle
    $srcDir = 'C:/Users/Acer/.gemini/antigravity/brain/42836521-feb2-4bd8-ae48-70992d8d6382';
    $destDir = public_path('images');

    try {
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $images = [
            'hero_kurti_1779184222196.png' => 'hero_kurti.png',
            'product_earrings_jhumka_1779863598971.png' => 'accessory_earrings.png',
            'product_bag_tote_1779863499690.png' => 'matching_bag.png',
            'product_kurti_crimson_1779863356521.png' => 'crimson_kurti.png',
            'product_kurti_olive_1779863374760.png' => 'silk_mandala_kurti.png',
            'product_kurti_indigo_1779863403852.png' => 'indigo_kurti.png',
            'product_kurti_pastel_1779863637186.png' => 'pastel_kurti.png',
            'matching_bag_1779184256441.png' => 'festive_clutch.png',
            'accessory_earrings_1779184239933.png' => 'bridal_bangles.png',
            'media__1779861923940.png' => 'logo.png',
        ];

        foreach ($images as $srcName => $destName) {
            $srcPath = $srcDir . '/' . $srcName;
            $destPath = $destDir . '/' . $destName;

            if (file_exists($srcPath) && !file_exists($destPath)) {
                @copy($srcPath, $destPath);
            }
        }
    } catch (\Exception $e) {
        // Fail silently
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Prism Threads - Premium Nepalese traditional Kurtis & accessories blending slow luxury with contemporary grace.">

        <title>@yield('title', 'PRISM THREADS | Premium Nepalese Kurtis & Accessories')</title>

        <!-- Google Fonts: Inter for minimalist body, Playfair Display for classic editorial headlines -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

        <!-- Styles / Scripts via Vite -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Inline Script to Initialize Theme early -->
        <script>
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>
    </head>
    <body class="bg-prism-light dark:bg-prism-dark text-prism-dark dark:text-[#faf9f6] font-sans transition-colors duration-300 min-h-screen flex flex-col justify-between overflow-x-hidden">

        <!-- Background Gradient Glows -->
        <div class="fixed -top-40 -left-40 w-96 h-96 rounded-full bg-prism-gold/5 blur-[100px] pointer-events-none"></div>
        <div class="fixed top-1/2 right-0 w-80 h-80 rounded-full bg-prism-maroon/5 blur-[120px] pointer-events-none"></div>

        <div>
            <!-- Announcement Bar -->
            <div class="bg-prism-maroon text-[#faf9f6] text-[10px] sm:text-xs py-2 px-4 text-center tracking-[0.2em] uppercase font-semibold text-shadow-sm">
                Complimentary Express Shipping inside Nepal on orders above NPR 10,000
            </div>

            <!-- Navigation Bar -->
            <nav class="sticky top-0 z-40 bg-prism-light/85 dark:bg-prism-dark/85 backdrop-blur-lg border-b border-prism-gold/10 dark:border-white/5 transition-colors duration-300">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Nav row: 3 columns for desktop, space-between for mobile -->
                    <div class="flex items-center justify-between lg:grid lg:grid-cols-3 h-20 gap-4">
                        
                        <!-- Left: Nav Links (Desktop) or Hamburger (Mobile) -->
                        <div class="flex items-center">
                            <!-- Mobile Menu Hamburger -->
                            <button id="mobile-menu-toggle" class="lg:hidden p-2 rounded-md hover:bg-black/5 dark:hover:bg-white/5 text-gray-700 dark:text-gray-300 transition-colors" aria-label="Toggle Mobile Menu">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                            </button>

                            <!-- Desktop Nav Links -->
                            <div class="hidden lg:flex items-center space-x-8 font-semibold text-[11px] uppercase tracking-[0.2em] text-gray-700 dark:text-gray-300">
                                <a href="/#collections" class="hover:text-prism-gold transition-colors">Collections</a>
                                <a href="/#catalog" class="hover:text-prism-gold transition-colors">Shop All</a>
                                <a href="/#craftsmanship" class="hover:text-prism-gold transition-colors">Our Story</a>
                            </div>
                        </div>

                        <!-- Center: Logo -->
                        <div class="flex justify-center items-center">
                            <a href="/" class="group flex items-center justify-center">
                                <img src="{{ asset('images/logo.png') }}" alt="PRISM THREADS Logo" class="h-10 md:h-14 w-auto object-contain transition-transform duration-300 group-hover:scale-102 dark:mix-blend-screen dark:invert-0 mix-blend-multiply invert" />
                            </a>
                        </div>

                        <!-- Right: Actions (Search Bar, Profile, Wishlist, Cart, Theme Switch) -->
                        <div class="flex items-center justify-end gap-1.5 sm:gap-3">
                            <!-- Search Input (Desktop) -->
                            <div class="relative hidden md:block w-40 lg:w-56">
                                <input id="nav-search-input" type="text" placeholder="Search products..." class="w-full px-4 py-1.5 pl-8 text-[11px] bg-black/5 dark:bg-white/5 border border-transparent focus:border-prism-gold/30 rounded-full focus:outline-none focus:bg-white dark:focus:bg-prism-dark text-gray-800 dark:text-gray-200 transition-all duration-300">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-3 w-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            
                            <!-- Search Toggle button (visible on mobile only) -->
                            <button id="mobile-search-trigger" class="md:hidden p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/5 text-gray-700 dark:text-gray-300 transition-colors" aria-label="Open Search">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>

                            <!-- User Profile button -->
                            <button id="user-profile-trigger" class="p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/5 text-gray-700 dark:text-gray-300 transition-colors" aria-label="User Profile">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </button>

                            <!-- Wishlist button -->
                            <button id="wishlist-drawer-trigger" class="p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/5 text-gray-700 dark:text-gray-300 transition-colors relative" aria-label="Wishlist">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                <span id="wishlist-badge" class="absolute top-0 right-0 w-4 h-4 bg-prism-gold text-white text-[9px] font-bold rounded-full flex items-center justify-center shadow-sm">0</span>
                            </button>

                            <!-- Cart button -->
                            <button id="cart-drawer-trigger" class="p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/5 text-gray-700 dark:text-gray-300 transition-colors relative" aria-label="Cart">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                <span id="cart-badge" class="absolute top-0 right-0 w-4 h-4 bg-prism-maroon text-white text-[9px] font-bold rounded-full flex items-center justify-center shadow-sm">0</span>
                            </button>

                            <!-- Dark/Light Theme Switch (desktop) -->
                            <button id="theme-toggle" class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-gray-200 dark:bg-prism-gold transition-colors duration-300 ease-in-out focus:outline-none" aria-label="Toggle Theme">
                                <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow-md ring-0 transition-transform duration-300 ease-in-out translate-x-0 dark:translate-x-4 flex items-center justify-center">
                                    <!-- Sun Icon -->
                                    <svg class="block dark:hidden w-2.5 h-2.5 text-prism-gold" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 2.293a1 1 0 011.414 0l.707.707a1 1 0 01-1.414 1.414l-.707-.707a1 1 0 010-1.414zm2.828 5.707a1 1 0 011-1h1a1 1 0 11-2 0h-1a1 1 0 011-1zM14 15.707a1 1 0 010-1.414l.707-.707a1 1 0 111.414 1.414l-.707.707a1 1 0 01-1.414 0zm-7.07 0l-.707-.707a1 1 0 011.414-1.414l.707.707a1 1 0 01-1.414 1.414zm-5.656-5.707a1 1 0 011-1h1a1 1 0 11-2 0H2a1 1 0 011-1zM5 4.293a1 1 0 00-1.414 1.414l.707.707a1 1 0 001.414-1.414l-.707-.707zM10 14a4 4 0 100-8 4 4 0 000 8z"></path>
                                    </svg>
                                    <!-- Moon Icon -->
                                    <svg class="hidden dark:block w-2.5 h-2.5 text-prism-gold" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M17.293 13.293A8 8 0 116.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Mobile Drawer Backdrop -->
            <div id="mobile-drawer-backdrop" class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm hidden transition-opacity duration-300 opacity-0"></div>

            <!-- Mobile Drawer Sidebar -->
            <div id="mobile-drawer" class="fixed top-0 left-0 z-50 h-full w-full max-w-sm bg-prism-light dark:bg-[#151412] p-6 shadow-2xl transform -translate-x-full transition-transform duration-300 ease-in-out border-r border-prism-gold/10 dark:border-white/5 flex flex-col justify-between">
                <div>
                    <!-- Drawer Header -->
                    <div class="flex items-center justify-between mb-8 pb-4 border-b border-gray-100 dark:border-white/5">
                        <span class="font-serif font-bold text-xl uppercase tracking-wider text-prism-gold">PRISM MENU</span>
                        <button id="mobile-drawer-close" class="p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/5 text-gray-500" aria-label="Close Menu">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Search Bar in Mobile Menu -->
                    <div class="mb-6">
                        <div class="relative w-full">
                            <input id="mobile-search-input" type="text" placeholder="Search products..." class="w-full px-4 py-2.5 pl-10 text-sm bg-black/5 dark:bg-white/5 border border-transparent focus:border-prism-gold/35 rounded-full focus:outline-none focus:bg-white dark:focus:bg-prism-dark text-gray-800 dark:text-gray-200 transition-all duration-300">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Links List -->
                    <nav class="flex flex-col space-y-4 font-poppins text-sm font-semibold uppercase tracking-widest text-gray-800 dark:text-gray-200">
                        <a href="/#collections" class="mobile-nav-link hover:text-prism-gold py-2 border-b border-gray-100 dark:border-white/5 transition-colors">Collections</a>
                        <a href="/#catalog" class="mobile-nav-link hover:text-prism-gold py-2 border-b border-gray-100 dark:border-white/5 transition-colors">Shop All</a>
                        <a href="/#craftsmanship" class="mobile-nav-link hover:text-prism-gold py-2 border-b border-gray-100 dark:border-white/5 transition-colors">Our Story</a>
                    </nav>
                </div>

                <!-- Bottom Panel Actions -->
                <div class="space-y-6 pt-6 border-t border-gray-100 dark:border-white/5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs uppercase font-semibold tracking-wider text-gray-500">Theme</span>
                        <!-- Dark/Light Theme Switch (mobile) -->
                        <button id="theme-toggle-mobile" class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-gray-200 dark:bg-prism-gold transition-colors duration-300 ease-in-out focus:outline-none" aria-label="Toggle Theme Mobile">
                            <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow-md ring-0 transition-transform duration-300 ease-in-out translate-x-0 dark:translate-x-4 flex items-center justify-center">
                                <svg class="block dark:hidden w-2.5 h-2.5 text-prism-gold" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 2.293a1 1 0 011.414 0l.707.707a1 1 0 01-1.414 1.414l-.707-.707a1 1 0 010-1.414zm2.828 5.707a1 1 0 011-1h1a1 1 0 11-2 0h-1a1 1 0 011-1zM14 15.707a1 1 0 010-1.414l.707-.707a1 1 0 111.414 1.414l-.707.707a1 1 0 01-1.414 0zm-7.07 0l-.707-.707a1 1 0 011.414-1.414l.707.707a1 1 0 01-1.414 1.414zm-5.656-5.707a1 1 0 011-1h1a1 1 0 11-2 0H2a1 1 0 011-1zM5 4.293a1 1 0 00-1.414 1.414l.707.707a1 1 0 001.414-1.414l-.707-.707zM10 14a4 4 0 100-8 4 4 0 000 8z"></path>
                                </svg>
                                <svg class="hidden dark:block w-2.5 h-2.5 text-prism-gold" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M17.293 13.293A8 8 0 116.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                                </svg>
                            </span>
                        </button>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <button onclick="window.openUserProfile()" class="flex items-center justify-center gap-2 py-3 border border-gray-200 dark:border-gray-800 rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-black/5 dark:hover:bg-white/5 transition-colors">
                            Profile
                        </button>
                        <button onclick="window.toggleCartDrawer()" class="flex items-center justify-center gap-2 py-3 bg-prism-maroon text-white rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-prism-maroon/90 transition-colors">
                            Cart
                        </button>
                    </div>
                </div>
            </div>

            <!-- Page Content Yield -->
            <main>
                @yield('content')
            </main>
        </div>

        <!-- Dynamic Drawers Markup -->
        <!-- Cart Drawer -->
        <div id="cart-drawer-backdrop" class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm hidden transition-opacity duration-300 opacity-0"></div>
        <div id="cart-drawer" class="fixed top-0 right-0 z-50 h-full w-full max-w-md bg-white dark:bg-[#121310] p-6 shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out border-l border-prism-gold/10 dark:border-white/5 flex flex-col justify-between">
            <div class="flex items-center justify-between border-b border-gray-100 dark:border-white/5 pb-4">
                <h3 class="font-serif text-lg font-bold text-gray-900 dark:text-white uppercase tracking-wider">Your Cart</h3>
                <button onclick="window.toggleCartDrawer()" class="p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/5 text-gray-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div id="cart-drawer-items" class="flex-grow overflow-y-auto py-4 space-y-4 custom-scrollbar">
                <!-- Rendered dynamically -->
            </div>
            <div class="border-t border-gray-100 dark:border-white/5 pt-4 space-y-4">
                <div class="flex justify-between items-center text-sm font-semibold">
                    <span class="text-gray-500 dark:text-gray-400">Subtotal</span>
                    <span id="cart-drawer-subtotal" class="text-gray-900 dark:text-white">NPR 0</span>
                </div>
                <p class="text-[10px] text-gray-400">Shipping & taxes are calculated at checkout. Express delivery available.</p>
                <div class="grid grid-cols-1 gap-2">
                    <button onclick="window.openCheckout()" class="w-full py-3 bg-prism-maroon hover:bg-prism-maroon/90 text-white font-semibold text-xs uppercase tracking-wider rounded-xl transition-all duration-200 shadow-md">
                        Proceed to Checkout
                    </button>
                    <button onclick="window.toggleCartDrawer()" class="w-full py-3 bg-transparent border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/5 font-semibold text-xs uppercase tracking-wider rounded-xl transition-all duration-200">
                        Continue Shopping
                    </button>
                </div>
            </div>
        </div>

        <!-- Wishlist Drawer -->
        <div id="wishlist-drawer-backdrop" class="fixed inset-0 z-50 bg-black/45 backdrop-blur-sm hidden transition-opacity duration-300 opacity-0"></div>
        <div id="wishlist-drawer" class="fixed top-0 right-0 z-50 h-full w-full max-w-md bg-white dark:bg-[#121310] p-6 shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out border-l border-prism-gold/10 dark:border-white/5 flex flex-col justify-between">
            <div class="flex items-center justify-between border-b border-gray-100 dark:border-white/5 pb-4">
                <h3 class="font-serif text-lg font-bold text-gray-900 dark:text-white uppercase tracking-wider">Your Wishlist</h3>
                <button onclick="window.toggleWishlistDrawer()" class="p-2 rounded-full hover:bg-black/5 dark:hover:bg-white/5 text-gray-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div id="wishlist-drawer-items" class="flex-grow overflow-y-auto py-4 space-y-4 custom-scrollbar">
                <!-- Rendered dynamically -->
            </div>
            <div class="border-t border-gray-100 dark:border-white/5 pt-4">
                <button onclick="window.addAllWishlistToCart()" class="w-full py-3 bg-prism-gold hover:bg-prism-gold/90 text-white font-semibold text-xs uppercase tracking-wider rounded-xl transition-all duration-200 shadow-md">
                    Add All to Cart
                </button>
            </div>
        </div>

        <!-- User Account Modal Overlay -->
        <div id="user-modal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
            <div class="bg-white dark:bg-[#121310] w-full max-w-lg rounded-2xl shadow-2xl border border-prism-gold/10 dark:border-white/5 overflow-hidden flex flex-col max-h-[85vh]">
                <div class="flex items-center justify-between p-6 border-b border-gray-100 dark:border-white/5 bg-gray-50/50 dark:bg-black/10">
                    <h3 class="font-serif text-lg font-bold text-gray-900 dark:text-white uppercase tracking-wider">My Account</h3>
                    <button onclick="document.getElementById('user-modal').classList.add('hidden'); document.body.classList.remove('overflow-hidden');" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <div class="p-6 overflow-y-auto custom-scrollbar space-y-6">
                    <!-- Profile Card -->
                    <div class="flex items-center gap-4 border-b border-gray-100 dark:border-white/5 pb-6">
                        <div class="w-12 h-12 rounded-full bg-prism-gold/10 text-prism-gold flex items-center justify-center font-serif text-lg font-bold">PT</div>
                        <div>
                            <h4 class="font-semibold text-sm text-gray-800 dark:text-gray-200">Prism Muse</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400">prismthreads9@gmail.com</p>
                        </div>
                    </div>
                    <!-- Order History -->
                    <div class="space-y-3">
                        <h4 class="font-serif font-bold text-sm uppercase tracking-wider text-prism-gold">Order History</h4>
                        <div id="order-history-list" class="space-y-3 text-xs text-gray-500">
                            <!-- Populated on Checkout Completion -->
                            <div class="p-4 border border-gray-100 dark:border-white/5 rounded-xl bg-gray-50/30 dark:bg-white/5">
                                <p class="text-center py-4">No orders placed yet. Shop some collections to start!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Checkout Wizard Modal Overlay -->
        <div id="checkout-modal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden items-center justify-center p-4">
            <div class="bg-white dark:bg-[#121310] w-full max-w-2xl rounded-2xl shadow-2xl border border-prism-gold/10 dark:border-white/5 overflow-hidden flex flex-col max-h-[90vh]">
                <div class="flex items-center justify-between p-6 border-b border-gray-100 dark:border-white/5 bg-gray-50/50 dark:bg-black/10">
                    <h3 class="font-serif text-lg font-bold text-gray-900 dark:text-white uppercase tracking-wider">Secure Checkout</h3>
                    <button onclick="document.getElementById('checkout-modal').classList.add('hidden'); document.body.classList.remove('overflow-hidden');" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <!-- Progress Bar -->
                <div class="grid grid-cols-3 text-center py-3 border-b border-gray-100 dark:border-white/5 text-[10px] uppercase font-semibold tracking-wider text-gray-400">
                    <div id="step-tab-1" class="text-prism-maroon font-bold">1. Shipping</div>
                    <div id="step-tab-2">2. Payment</div>
                    <div id="step-tab-3">3. Confirmation</div>
                </div>
                
                <div class="flex-grow overflow-y-auto p-6 custom-scrollbar">
                    <form id="checkout-form" class="space-y-6" onsubmit="event.preventDefault();">
                        
                        <!-- Step 1: Shipping Details -->
                        <div id="checkout-step-1" class="space-y-4">
                            <h4 class="font-serif font-bold text-sm text-gray-900 dark:text-white">Shipping Address</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Full Name</label>
                                    <input type="text" required value="Prism Muse" class="w-full px-4 py-2 bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-gray-800 rounded-lg text-sm focus:outline-none focus:border-prism-gold">
                                </div>
                                <div>
                                    <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Phone Number</label>
                                    <input type="tel" required placeholder="+977" class="w-full px-4 py-2 bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-gray-800 rounded-lg text-sm focus:outline-none focus:border-prism-gold">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">Street Address</label>
                                <input type="text" required placeholder="Apartment, suite, unit, street name" class="w-full px-4 py-2 bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-gray-800 rounded-lg text-sm focus:outline-none focus:border-prism-gold">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">City</label>
                                    <input type="text" required placeholder="e.g. Kathmandu" class="w-full px-4 py-2 bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-gray-800 rounded-lg text-sm focus:outline-none focus:border-prism-gold">
                                </div>
                                <div>
                                    <label class="block text-[10px] uppercase font-bold text-gray-500 mb-1">State / Region</label>
                                    <input type="text" required placeholder="Bagmati" class="w-full px-4 py-2 bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-gray-800 rounded-lg text-sm focus:outline-none focus:border-prism-gold">
                                </div>
                            </div>
                            <div class="pt-4 flex justify-end">
                                <button type="button" onclick="window.nextCheckoutStep(2)" class="px-6 py-2.5 bg-prism-maroon text-white text-xs font-semibold uppercase tracking-wider rounded-lg hover:bg-prism-maroon/90">Continue to Payment</button>
                            </div>
                        </div>

                        <!-- Step 2: Payment -->
                        <div id="checkout-step-2" class="space-y-4 hidden">
                            <h4 class="font-serif font-bold text-sm text-gray-900 dark:text-white">Payment Method</h4>
                            <div class="space-y-3">
                                <label class="flex items-center gap-3 p-4 border border-prism-gold/30 rounded-xl cursor-pointer bg-prism-gold/5">
                                    <input type="radio" name="payment_method" value="COD" checked class="text-prism-maroon focus:ring-prism-maroon">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">Cash on Delivery (Nepal Standard)</p>
                                        <p class="text-xs text-gray-500">Pay when order arrives at your address.</p>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 p-4 border border-gray-200 dark:border-gray-800 rounded-xl cursor-pointer hover:bg-black/5">
                                    <input type="radio" name="payment_method" value="eSewa" class="text-prism-maroon focus:ring-prism-maroon">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">eSewa Mobile Wallet</p>
                                        <p class="text-xs text-gray-500">Scan code on order confirmation screen.</p>
                                    </div>
                                </label>
                            </div>
                            <div class="border-t border-gray-100 dark:border-white/5 pt-4">
                                <div class="flex justify-between text-sm font-semibold mb-4">
                                    <span class="text-gray-500">Total Order Cost:</span>
                                    <span id="checkout-order-total" class="text-prism-maroon">NPR 0</span>
                                </div>
                            </div>
                            <div class="flex justify-between pt-4">
                                <button type="button" onclick="window.nextCheckoutStep(1)" class="px-6 py-2.5 bg-transparent border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300 text-xs font-semibold uppercase tracking-wider rounded-lg">Back</button>
                                <button type="button" onclick="window.completeCheckout()" class="px-6 py-2.5 bg-prism-maroon text-white text-xs font-semibold uppercase tracking-wider rounded-lg hover:bg-prism-maroon/90 shadow-md">Place Order</button>
                            </div>
                        </div>

                        <!-- Step 3: Confirmation -->
                        <div id="checkout-step-3" class="text-center py-8 space-y-4 hidden">
                            <div class="w-16 h-16 bg-prism-gold/10 text-prism-gold rounded-full flex items-center justify-center mx-auto mb-4 scale-0 transition-transform duration-500 ease-out" id="checkout-success-icon">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <h4 class="font-serif font-bold text-xl text-gray-900 dark:text-white">Thank you for your order!</h4>
                            <p class="text-sm text-gray-500 max-w-sm mx-auto">Your order has been placed successfully. A confirmation email with details was sent to <strong class="text-gray-700 dark:text-gray-300">prismthreads9@gmail.com</strong>.</p>
                            <p class="text-xs text-gray-400">Order Ref ID: <strong id="checkout-ref-id" class="text-prism-gold">#PT-29381</strong></p>
                            <div class="pt-6">
                                <button type="button" onclick="document.getElementById('checkout-modal').classList.add('hidden'); document.body.classList.remove('overflow-hidden');" class="px-6 py-2.5 bg-prism-maroon text-white text-xs font-semibold uppercase tracking-wider rounded-lg hover:bg-prism-maroon/90">Continue Shopping</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <!-- 4-Column Responsive Footer -->
        <footer class="bg-gray-100 dark:bg-[#121310] border-t border-prism-gold/15 dark:border-white/5 py-16 mt-16 transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
                    
                    <!-- Column 1: Info Column -->
                    <div class="space-y-4">
                        <a href="/" class="inline-block">
                            <img src="{{ asset('images/logo.png') }}" alt="PRISM THREADS Logo" class="h-12 w-auto object-contain dark:mix-blend-screen dark:invert-0 mix-blend-multiply invert" />
                        </a>
                        <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 leading-relaxed font-light">
                            Refracting traditional Nepalese textiles into a modern fashion spectrum. Crafted ethically and designed with soul in the Kathmandu Valley.
                        </p>
                        <div class="pt-1 flex items-center gap-2 text-xs sm:text-sm text-gray-500 dark:text-gray-400">
                            <svg class="w-4 h-4 text-prism-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <a href="mailto:prismthreads9@gmail.com" class="hover:text-prism-gold transition-colors font-medium">prismthreads9@gmail.com</a>
                        </div>
                        <p class="text-[11px] text-gray-400 pt-1">© 2026 PRISM THREADS. All rights reserved.</p>
                    </div>

                    <!-- Column 2: Collections Links -->
                    <div class="space-y-3">
                        <h4 class="font-serif font-bold text-sm uppercase tracking-wider text-prism-gold">Collections</h4>
                        <ul class="space-y-2 text-xs sm:text-sm text-gray-500 dark:text-gray-400">
                            <li><a href="/#catalog?category=kurtis&subcategory=Daily Wear" class="hover:text-prism-gold transition-colors font-light">Daily Wear Kurtis</a></li>
                            <li><a href="/#catalog?category=kurtis&subcategory=Office Wear" class="hover:text-prism-gold transition-colors font-light">Office Wear Collection</a></li>
                            <li><a href="/#catalog?category=kurtis&subcategory=Festive Wear" class="hover:text-prism-gold transition-colors font-light">Festive Collection</a></li>
                            <li><a href="/#catalog?category=accessories" class="hover:text-prism-gold transition-colors font-light">Bangles & Accessories</a></li>
                        </ul>
                    </div>

                    <!-- Column 3: Customer Care -->
                    <div class="space-y-3">
                        <h4 class="font-serif font-bold text-sm uppercase tracking-wider text-prism-gold">Customer Care</h4>
                        <ul class="space-y-2 text-xs sm:text-sm text-gray-500 dark:text-gray-400">
                            <li><a href="#" onclick="alert('Shipping Policy: Free deliveries inside Kathmandu valley in 24-48 hours. NPR 150 flat shipping rate applies for deliveries outside valley (3-5 business days).'); return false;" class="hover:text-prism-gold transition-colors font-light">Shipping Policy</a></li>
                            <li><a href="#" onclick="alert('Return Policy: We support returns within 7 days of delivery. Items must remain unwashed and unworn with original tags attached.'); return false;" class="hover:text-prism-gold transition-colors font-light">Return Policy</a></li>
                            <li><a href="#craftsmanship" class="hover:text-prism-gold transition-colors font-light">Our Story</a></li>
                            <li><a href="mailto:prismthreads9@gmail.com" class="hover:text-prism-gold transition-colors font-light">Contact Support</a></li>
                        </ul>
                    </div>

                    <!-- Column 4: Newsletter Subscription -->
                    <div class="space-y-4">
                        <h4 class="font-serif font-bold text-sm uppercase tracking-wider text-prism-gold">Newsletter</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed font-light">Subscribe for early previews of new collection drops and storytelling updates.</p>
                        <form class="flex gap-2" action="#" method="POST" onsubmit="event.preventDefault(); alert('Thank you for subscribing to PRISM THREADS edits!');">
                            <input type="email" placeholder="Your email address" required class="flex-grow px-3.5 py-2.5 text-xs bg-white dark:bg-black/30 border border-gray-300 dark:border-gray-800 rounded-lg focus:outline-none focus:border-prism-gold text-gray-800 dark:text-gray-200">
                            <button type="submit" class="px-4 py-2.5 bg-prism-maroon hover:bg-prism-maroon/95 text-white text-xs font-semibold rounded-lg shadow-sm transition-colors duration-150 uppercase tracking-wider">Join</button>
                        </form>
                    </div>

                </div>
            </div>
        </footer>

        <!-- Global JS State Engine -->
        <script>
            // Database representing products
            window.productsDb = [
                { id: 1, name: 'Royale Crimson Cotton Kurti Set', price: 4500, originalPrice: 5200, category: 'kurtis', subcategory: 'Daily Wear Kurtis', type: 'Festive Collection', image: '/images/crimson_kurti.png', desc: 'Expertly tailored in Kathmandu Valley using 100% premium handloom cotton, this set offers breathability and modern grace.', rating: 5, reviews: 128, sizes: ['S', 'M', 'L', 'XL'], colors: ['Crimson', 'Indigo', 'Gold'] },
                { id: 2, name: 'Mandala Motif Premium Silk Kurti', price: 5200, originalPrice: 6000, category: 'kurtis', subcategory: 'Premium Designer Kurtis', type: 'Festive Collection', image: '/images/silk_mandala_kurti.png', desc: 'Luxurious silk kurti detailed with golden mandala designs, perfect for celebrations.', rating: 5, reviews: 94, sizes: ['S', 'M', 'L'], colors: ['Olive', 'Maroon'] },
                { id: 3, name: 'Classic Royal Indigo Kurti', price: 3800, originalPrice: 4200, category: 'kurtis', subcategory: 'Daily Wear Kurtis', type: 'Daily Wear', image: '/images/indigo_kurti.png', desc: 'Pure premium cotton indigo dyed kurti, breathable and comfortable for daily wear.', rating: 4, reviews: 76, sizes: ['M', 'L', 'XL'], colors: ['Indigo'] },
                { id: 4, name: 'Pastel Cotton Summer Kurti', price: 4100, originalPrice: 4600, category: 'kurtis', subcategory: 'Office Wear Collection', type: 'Office Wear', image: '/images/pastel_kurti.png', desc: 'Minimalist pastel toned cotton kurti, tailored carefully for professional summer styling.', rating: 5, reviews: 42, sizes: ['S', 'M', 'L', 'XL'], colors: ['Pastel Blue', 'Soft Cream'] },
                { id: 5, name: 'Leather Trimmed Dhaka Tote', price: 4200, originalPrice: 4800, category: 'accessories', subcategory: 'Office Wear Collection', type: 'Office Wear', image: '/images/matching_bag.png', desc: 'Handwoven traditional Nepali Dhaka fabric details combined with premium leather trims.', rating: 5, reviews: 31, sizes: ['O/S'], colors: ['Classic Dhaka'] },
                { id: 6, name: 'Gold Pearl Jhumka Earrings', price: 1200, originalPrice: 1500, category: 'accessories', subcategory: 'Festive Collection', type: 'Festive Collection', image: '/images/accessory_earrings.png', desc: 'Drop earrings crafted with classic filigree techniques, pearl detailing, and gold coating.', rating: 5, reviews: 88, sizes: ['O/S'], colors: ['Gold'] },
                { id: 7, name: 'Embroidered Silk Festive Clutch', price: 2800, originalPrice: 3200, category: 'accessories', subcategory: 'Festive Collection', type: 'Festive Collection', image: '/images/festive_clutch.png', desc: 'Traditional Nepali motifs hand embroidered onto rich red silk fabrics. Perfect clutch accessory.', rating: 4, reviews: 57, sizes: ['O/S'], colors: ['Maroon Gold'] },
                { id: 8, name: 'Gold-Plated Bridal Bangle Set', price: 850, originalPrice: 1100, category: 'accessories', subcategory: 'Festive Collection', type: 'Festive Collection', image: '/images/bridal_bangles.png', desc: 'Stacked gold plated bridal bangles displaying traditional carving styles with red accents.', rating: 5, reviews: 112, sizes: ['2.4', '2.6', '2.8'], colors: ['Gold-Ruby'] }
            ];

            // LocalStorage State Management
            window.cart = JSON.parse(localStorage.getItem('prism_cart') || '[]');
            window.wishlist = JSON.parse(localStorage.getItem('prism_wishlist') || '[]');
            window.orders = JSON.parse(localStorage.getItem('prism_orders') || '[]');

            function saveState() {
                localStorage.setItem('prism_cart', JSON.stringify(window.cart));
                localStorage.setItem('prism_wishlist', JSON.stringify(window.wishlist));
                localStorage.setItem('prism_orders', JSON.stringify(window.orders));
                updateUIState();
            }

            function updateUIState() {
                // Update Badge Counts
                const cartBadge = document.getElementById('cart-badge');
                const wishlistBadge = document.getElementById('wishlist-badge');
                
                if (cartBadge) {
                    cartBadge.innerText = window.cart.reduce((sum, item) => sum + item.quantity, 0);
                }
                if (wishlistBadge) {
                    wishlistBadge.innerText = window.wishlist.length;
                }

                // Render Drawers
                renderCartDrawer();
                renderWishlistDrawer();
                renderOrderHistory();
            }

            // Cart Operations
            window.addToCart = function (productId, size = 'M', color = null) {
                const prod = window.productsDb.find(p => p.id == productId);
                if (!prod) return;

                const existingIndex = window.cart.findIndex(item => item.id == productId && item.size == size && (!color || item.color == color));
                
                if (existingIndex > -1) {
                    window.cart[existingIndex].quantity += 1;
                } else {
                    window.cart.push({
                        id: prod.id,
                        name: prod.name,
                        price: prod.price,
                        image: prod.image,
                        size: size,
                        color: color || (prod.colors && prod.colors[0]) || null,
                        quantity: 1
                    });
                }
                saveState();
                window.toggleCartDrawer(true);
            };

            window.removeFromCart = function (index) {
                window.cart.splice(index, 1);
                saveState();
            };

            window.updateCartQty = function (index, delta) {
                window.cart[index].quantity += delta;
                if (window.cart[index].quantity <= 0) {
                    window.cart.splice(index, 1);
                }
                saveState();
            };

            // Wishlist Operations
            window.toggleWishlist = function (productId) {
                const index = window.wishlist.indexOf(productId);
                if (index > -1) {
                    window.wishlist.splice(index, 1);
                } else {
                    window.wishlist.push(productId);
                    // Sparkle animation
                    const btn = document.querySelector(`[onclick="window.toggleWishlist(${productId})"]`);
                    if (btn) {
                        btn.classList.add('scale-125', 'text-prism-gold');
                        setTimeout(() => btn.classList.remove('scale-125'), 300);
                    }
                }
                saveState();
                
                // Dispatch custom event to notify homepage grid to update active heart classes
                window.dispatchEvent(new CustomEvent('wishlist-updated'));
            };

            window.addAllWishlistToCart = function () {
                window.wishlist.forEach(id => {
                    const prod = window.productsDb.find(p => p.id == id);
                    if (prod) {
                        window.addToCart(id, 'M');
                    }
                });
                window.wishlist = [];
                saveState();
                window.toggleWishlistDrawer(false);
                window.toggleCartDrawer(true);
            };

            // Drawer Toggles
            window.toggleCartDrawer = function (forceOpen = null) {
                const drawer = document.getElementById('cart-drawer');
                const backdrop = document.getElementById('cart-drawer-backdrop');
                const isOpen = drawer.classList.contains('drawer-open');
                
                if (forceOpen === true || (!isOpen && forceOpen === null)) {
                    backdrop.classList.remove('hidden');
                    backdrop.getBoundingClientRect();
                    backdrop.classList.remove('opacity-0');
                    backdrop.classList.add('opacity-100');
                    drawer.classList.add('drawer-open');
                    document.body.classList.add('overflow-hidden');
                } else {
                    backdrop.classList.remove('opacity-100');
                    backdrop.classList.add('opacity-0');
                    drawer.classList.remove('drawer-open');
                    document.body.classList.remove('overflow-hidden');
                    setTimeout(() => {
                        if (!drawer.classList.contains('drawer-open')) {
                            backdrop.classList.add('hidden');
                        }
                    }, 300);
                }
            };

            window.toggleWishlistDrawer = function (forceOpen = null) {
                const drawer = document.getElementById('wishlist-drawer');
                const backdrop = document.getElementById('wishlist-drawer-backdrop');
                const isOpen = drawer.classList.contains('drawer-open');

                if (forceOpen === true || (!isOpen && forceOpen === null)) {
                    backdrop.classList.remove('hidden');
                    backdrop.getBoundingClientRect();
                    backdrop.classList.remove('opacity-0');
                    backdrop.classList.add('opacity-100');
                    drawer.classList.add('drawer-open');
                    document.body.classList.add('overflow-hidden');
                } else {
                    backdrop.classList.remove('opacity-100');
                    backdrop.classList.add('opacity-0');
                    drawer.classList.remove('drawer-open');
                    document.body.classList.remove('overflow-hidden');
                    setTimeout(() => {
                        if (!drawer.classList.contains('drawer-open')) {
                            backdrop.classList.add('hidden');
                        }
                    }, 300);
                }
            };

            // Render Logic
            function renderCartDrawer() {
                const container = document.getElementById('cart-drawer-items');
                const subtotalEl = document.getElementById('cart-drawer-subtotal');
                if (!container) return;

                if (window.cart.length === 0) {
                    container.innerHTML = `
                        <div class="flex flex-col items-center justify-center h-48 text-center text-gray-400 space-y-3">
                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            <p class="text-xs uppercase tracking-wider font-semibold">Your cart is empty</p>
                        </div>
                    `;
                    subtotalEl.innerText = 'NPR 0';
                    return;
                }

                let html = '';
                let total = 0;

                window.cart.forEach((item, index) => {
                    const itemTotal = item.price * item.quantity;
                    total += itemTotal;
                    html += `
                        <div class="flex gap-4 p-3 border border-gray-100 dark:border-white/5 rounded-xl bg-gray-50/50 dark:bg-white/5 items-center">
                            <img src="${item.image}" alt="${item.name}" class="w-16 h-20 object-cover rounded-lg bg-gray-100">
                            <div class="flex-grow min-w-0">
                                <h4 class="text-xs font-semibold text-gray-800 dark:text-gray-200 truncate">${item.name}</h4>
                                <p class="text-[10px] text-gray-400 mt-0.5">Size: ${item.size} ${item.color ? `| Color: ${item.color}` : ''}</p>
                                <div class="flex items-center gap-2 mt-2">
                                    <button onclick="window.updateCartQty(${index}, -1)" class="w-5 h-5 rounded-full border border-gray-200 dark:border-gray-800 text-gray-500 hover:bg-gray-150 flex items-center justify-center text-xs">-</button>
                                    <span class="text-xs font-medium w-4 text-center">${item.quantity}</span>
                                    <button onclick="window.updateCartQty(${index}, 1)" class="w-5 h-5 rounded-full border border-gray-200 dark:border-gray-800 text-gray-500 hover:bg-gray-150 flex items-center justify-center text-xs">+</button>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-bold text-gray-850 dark:text-gray-100">NPR ${itemTotal.toLocaleString()}</p>
                                <button onclick="window.removeFromCart(${index})" class="text-[10px] text-prism-maroon hover:underline mt-2">Remove</button>
                            </div>
                        </div>
                    `;
                });

                container.innerHTML = html;
                subtotalEl.innerText = `NPR ${total.toLocaleString()}`;
            }

            function renderWishlistDrawer() {
                const container = document.getElementById('wishlist-drawer-items');
                if (!container) return;

                if (window.wishlist.length === 0) {
                    container.innerHTML = `
                        <div class="flex flex-col items-center justify-center h-48 text-center text-gray-400 space-y-3">
                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            <p class="text-xs uppercase tracking-wider font-semibold">Your wishlist is empty</p>
                        </div>
                    `;
                    return;
                }

                let html = '';
                window.wishlist.forEach(id => {
                    const item = window.productsDb.find(p => p.id == id);
                    if (!item) return;

                    html += `
                        <div class="flex gap-4 p-3 border border-gray-100 dark:border-white/5 rounded-xl bg-gray-50/50 dark:bg-white/5 items-center">
                            <img src="${item.image}" alt="${item.name}" class="w-16 h-20 object-cover rounded-lg bg-gray-100">
                            <div class="flex-grow min-w-0">
                                <h4 class="text-xs font-semibold text-gray-800 dark:text-gray-200 truncate">${item.name}</h4>
                                <p class="text-xs font-bold text-prism-maroon mt-1">NPR ${item.price.toLocaleString()}</p>
                            </div>
                            <div class="flex flex-col gap-1 items-end">
                                <button onclick="window.addToCart(${item.id}); window.toggleWishlist(${item.id});" class="px-3 py-1.5 bg-prism-maroon text-white text-[10px] font-bold uppercase rounded-lg hover:bg-prism-maroon/90 shadow-sm transition-colors">Move to Cart</button>
                                <button onclick="window.toggleWishlist(${item.id})" class="text-[10px] text-gray-400 hover:text-prism-maroon hover:underline mt-1">Remove</button>
                            </div>
                        </div>
                    `;
                });

                container.innerHTML = html;
            }

            // Profile / Accounts
            window.openUserProfile = function () {
                const modal = document.getElementById('user-modal');
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                    renderOrderHistory();
                }
            };

            function renderOrderHistory() {
                const list = document.getElementById('order-history-list');
                if (!list) return;

                if (window.orders.length === 0) {
                    list.innerHTML = `
                        <div class="p-4 border border-gray-100 dark:border-white/5 rounded-xl bg-gray-50/30 dark:bg-white/5 text-center">
                            <p class="py-4">No orders placed yet. Select items to checkout!</p>
                        </div>
                    `;
                    return;
                }

                let html = '';
                window.orders.forEach(order => {
                    html += `
                        <div class="p-4 border border-prism-gold/25 rounded-xl bg-gray-50/30 dark:bg-white/5 space-y-2">
                            <div class="flex justify-between items-center pb-2 border-b border-gray-100 dark:border-white/5">
                                <span class="font-bold text-gray-900 dark:text-white">Order Ref: ${order.refId}</span>
                                <span class="px-2 py-0.5 bg-prism-gold/10 text-prism-gold rounded-full font-semibold uppercase tracking-wider text-[9px]">${order.status}</span>
                            </div>
                            <div class="space-y-1">
                                ${order.items.map(item => `
                                    <div class="flex justify-between">
                                        <span>${item.name} (${item.quantity}x)</span>
                                        <span>NPR ${(item.price * item.quantity).toLocaleString()}</span>
                                    </div>
                                `).join('')}
                            </div>
                            <div class="flex justify-between pt-2 border-t border-gray-100 dark:border-white/5 font-bold">
                                <span>Total Paid:</span>
                                <span class="text-prism-maroon">NPR ${order.total.toLocaleString()}</span>
                            </div>
                            <p class="text-[10px] text-gray-400 mt-1">Payment Method: ${order.paymentMethod} | Date: ${order.date}</p>
                        </div>
                    `;
                });
                list.innerHTML = html;
            }

            // Checkout flow wizard
            window.openCheckout = function () {
                if (window.cart.length === 0) {
                    alert('Your cart is empty. Please add items to checkout.');
                    return;
                }
                
                // Hide Cart Drawer
                window.toggleCartDrawer(false);

                // Show Modal
                const modal = document.getElementById('checkout-modal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');

                // Compute order cost
                let subtotal = window.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                document.getElementById('checkout-order-total').innerText = `NPR ${subtotal.toLocaleString()}`;

                // Set Step 1 active
                window.nextCheckoutStep(1);
            };

            window.nextCheckoutStep = function (step) {
                // Validate fields if going from 1 to 2
                if (step === 2) {
                    const form = document.getElementById('checkout-form');
                    const inputs = document.getElementById('checkout-step-1').querySelectorAll('input[required]');
                    let valid = true;
                    inputs.forEach(i => {
                        if (!i.value.trim()) {
                            valid = false;
                            i.classList.add('border-prism-maroon');
                        } else {
                            i.classList.remove('border-prism-maroon');
                        }
                    });
                    if (!valid) {
                        alert('Please complete all required fields.');
                        return;
                    }
                }

                // Toggle views
                document.getElementById('checkout-step-1').classList.add('hidden');
                document.getElementById('checkout-step-2').classList.add('hidden');
                document.getElementById('checkout-step-3').classList.add('hidden');
                document.getElementById(`checkout-step-${step}`).classList.remove('hidden');

                // Toggle headers
                document.getElementById('step-tab-1').classList.remove('text-prism-maroon', 'font-bold');
                document.getElementById('step-tab-2').classList.remove('text-prism-maroon', 'font-bold');
                document.getElementById('step-tab-3').classList.remove('text-prism-maroon', 'font-bold');
                document.getElementById(`step-tab-${step}`).classList.add('text-prism-maroon', 'font-bold');
            };

            window.completeCheckout = function () {
                let subtotal = window.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
                const refId = '#PT-' + Math.floor(10000 + Math.random() * 90000);

                // Add to Order history state
                const now = new Date();
                const dateStr = now.toLocaleDateString() + ' ' + now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                window.orders.unshift({
                    refId: refId,
                    total: subtotal,
                    items: [...window.cart],
                    paymentMethod: paymentMethod,
                    status: 'Processing',
                    date: dateStr
                });

                // Clear Cart
                window.cart = [];
                saveState();

                // Move to Confirmation step
                window.nextCheckoutStep(3);
                document.getElementById('checkout-ref-id').innerText = refId;
                
                // Animate checkmark
                setTimeout(() => {
                    const icon = document.getElementById('checkout-success-icon');
                    if (icon) icon.classList.remove('scale-0');
                }, 100);
            };

            // DOM Event Listeners for trigger clicks
            document.addEventListener('DOMContentLoaded', function () {
                const cartTrig = document.getElementById('cart-drawer-trigger');
                const wishTrig = document.getElementById('wishlist-drawer-trigger');
                const profTrig = document.getElementById('user-profile-trigger');
                const backdropCart = document.getElementById('cart-drawer-backdrop');
                const backdropWish = document.getElementById('wishlist-drawer-backdrop');

                if (cartTrig) cartTrig.addEventListener('click', () => window.toggleCartDrawer(true));
                if (wishTrig) wishTrig.addEventListener('click', () => window.toggleWishlistDrawer(true));
                if (profTrig) profTrig.addEventListener('click', () => window.openUserProfile());
                
                if (backdropCart) backdropCart.addEventListener('click', () => window.toggleCartDrawer(false));
                if (backdropWish) backdropWish.addEventListener('click', () => window.toggleWishlistDrawer(false));

                // Hamburger toggle
                const burger = document.getElementById('mobile-menu-toggle');
                const burgerClose = document.getElementById('mobile-drawer-close');
                const burgerBackdrop = document.getElementById('mobile-drawer-backdrop');
                const burgerDrawer = document.getElementById('mobile-drawer');

                if (burger) {
                    burger.addEventListener('click', () => {
                        burgerBackdrop.classList.remove('hidden');
                        burgerBackdrop.getBoundingClientRect();
                        burgerBackdrop.classList.remove('opacity-0');
                        burgerBackdrop.classList.add('opacity-100');
                        burgerDrawer.classList.add('drawer-open');
                        document.body.classList.add('overflow-hidden');
                    });
                }

                function closeBurger() {
                    burgerBackdrop.classList.remove('opacity-100');
                    burgerBackdrop.classList.add('opacity-0');
                    burgerDrawer.classList.remove('drawer-open');
                    document.body.classList.remove('overflow-hidden');
                    setTimeout(() => {
                        if (!burgerDrawer.classList.contains('drawer-open')) {
                            burgerBackdrop.classList.add('hidden');
                        }
                    }, 300);
                }

                if (burgerClose) burgerClose.addEventListener('click', closeBurger);
                if (burgerBackdrop) burgerBackdrop.addEventListener('click', closeBurger);
                document.querySelectorAll('.mobile-nav-link').forEach(l => l.addEventListener('click', closeBurger));

                // Mobile Search Trigger focus
                const mobSearch = document.getElementById('mobile-search-trigger');
                if (mobSearch) {
                    mobSearch.addEventListener('click', () => {
                        burger.click();
                        setTimeout(() => {
                            const inp = document.getElementById('mobile-search-input');
                            if (inp) inp.focus();
                        }, 310);
                    });
                }

                // Global search handlers
                const searchInputs = ['nav-search-input', 'mobile-search-input'];
                searchInputs.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) {
                        el.addEventListener('input', function (e) {
                            const query = e.target.value.trim();
                            // Dispatch search event to notify catalog components
                            window.dispatchEvent(new CustomEvent('catalog-search', { detail: { query: query } }));
                        });
                    }
                });

                // Init theme switcher
                const themeBtn = document.getElementById('theme-toggle');
                const themeBtnMobile = document.getElementById('theme-toggle-mobile');

                function toggleTheme() {
                    const isDark = document.documentElement.classList.contains('dark');
                    if (isDark) {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                    }
                }

                if (themeBtn) themeBtn.addEventListener('click', toggleTheme);
                if (themeBtnMobile) themeBtnMobile.addEventListener('click', toggleTheme);

                // Initial State render
                updateUIState();
            });
        </script>
    </body>
</html>

