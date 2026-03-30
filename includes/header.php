<?php require_once __DIR__ . '/db.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURA Store — Premium Electronics</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='25' fill='%23f5c518'/><text x='50' y='54' font-family='Arial, sans-serif' font-weight='bold' font-size='70' fill='%23060e2a' dominant-baseline='middle' text-anchor='middle'>A</text></svg>">
    <meta name="description" content="AURA Store — Your destination for premium electronics. Shop the latest smartphones, laptops, headphones, and more with exclusive deals.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        'display': ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            50: '#eef2ff',
                            100: '#d9e2fc',
                            200: '#b3c5f9',
                            300: '#8da8f6',
                            400: '#678bf3',
                            500: '#416ef0',
                            600: '#1a3a8a',
                            700: '#0f2460',
                            800: '#0b1a45',
                            900: '#060e2a',
                            950: '#030714',
                        },
                        gold: {
                            50: '#fefce8',
                            100: '#fef9c3',
                            200: '#fef08a',
                            300: '#fde047',
                            400: '#f5c518',
                            500: '#d4a843',
                            600: '#b8860b',
                            700: '#8b6914',
                            800: '#6b4c0a',
                            900: '#4a3506',
                        },
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 2s infinite',
                        'float-slow': 'float 8s ease-in-out 1s infinite',
                        'pulse-gold': 'pulseGold 2s ease-in-out infinite',
                        'slide-in-right': 'slideInRight 0.4s cubic-bezier(0.16, 1, 0.3, 1)',
                        'slide-out-right': 'slideOutRight 0.3s cubic-bezier(0.16, 1, 0.3, 1)',
                        'fade-in-up': 'fadeInUp 0.6s ease-out forwards',
                        'fade-in': 'fadeIn 0.5s ease-out forwards',
                        'shimmer': 'shimmer 2s linear infinite',
                        'bounce-in': 'bounceIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55)',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px) rotate(0deg)' },
                            '50%': { transform: 'translateY(-20px) rotate(3deg)' },
                        },
                        pulseGold: {
                            '0%, 100%': { boxShadow: '0 0 5px rgba(212,168,67,0.3)' },
                            '50%': { boxShadow: '0 0 25px rgba(212,168,67,0.6)' },
                        },
                        slideInRight: {
                            '0%': { transform: 'translateX(100%)', opacity: '0' },
                            '100%': { transform: 'translateX(0)', opacity: '1' },
                        },
                        slideOutRight: {
                            '0%': { transform: 'translateX(0)', opacity: '1' },
                            '100%': { transform: 'translateX(100%)', opacity: '0' },
                        },
                        fadeInUp: {
                            '0%': { transform: 'translateY(30px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        shimmer: {
                            '0%': { backgroundPosition: '-200% 0' },
                            '100%': { backgroundPosition: '200% 0' },
                        },
                        bounceIn: {
                            '0%': { transform: 'scale(0)', opacity: '0' },
                            '50%': { transform: 'scale(1.1)' },
                            '100%': { transform: 'scale(1)', opacity: '1' },
                        },
                    },
                },
            },
        }
    </script>

    <!-- Custom Styles -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-gray-50 dark:bg-navy-950 font-sans text-gray-800 dark:text-gray-100 transition-colors duration-500">
    <!-- ============================================ -->
    <!-- NAVBAR — Glassmorphism Style -->
    <!-- ============================================ -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500">
        <div class="glass-nav border-b border-white/10 dark:border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <!-- Logo -->
                    <a href="index.php" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center shadow-lg group-hover:shadow-gold-400/50 transition-all duration-300 group-hover:scale-110">
                            <span class="text-navy-900 font-display font-black text-lg">A</span>
                        </div>
                        <span class="font-display font-bold text-2xl tracking-tight">
                            <span class="text-navy-800 dark:text-white">AURA</span><span class="text-gold-500">.</span>
                        </span>
                    </a>

                    <!-- Desktop Nav Links -->
                    <div class="hidden md:flex items-center gap-1">
                        <a href="index.php" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-navy-700 dark:hover:text-white hover:bg-white/50 dark:hover:bg-white/10 transition-all duration-300">Home</a>
                        <a href="index.php#products" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-navy-700 dark:hover:text-white hover:bg-white/50 dark:hover:bg-white/10 transition-all duration-300">Products</a>
                        <a href="index.php#categories" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-navy-700 dark:hover:text-white hover:bg-white/50 dark:hover:bg-white/10 transition-all duration-300">Categories</a>
                        <a href="index.php#deals" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-navy-700 dark:hover:text-white hover:bg-white/50 dark:hover:bg-white/10 transition-all duration-300">Deals</a>
                        <a href="admin/login.php" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gold-600 dark:text-gold-400 hover:text-gold-700 dark:hover:text-gold-300 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Admin
                        </a>
                    </div>

                    <!-- Right Side: Search + Dark Mode + Cart -->
                    <div class="flex items-center gap-3">
                        <!-- Live Search -->
                        <div class="relative hidden sm:block">
                            <input type="text" id="live-search" placeholder="Search products..." autocomplete="off"
                                class="w-48 lg:w-64 px-4 py-2.5 pl-10 rounded-2xl text-sm bg-white/60 dark:bg-white/10 backdrop-blur-md border border-gray-200/50 dark:border-white/10 focus:outline-none focus:ring-2 focus:ring-gold-400/50 focus:border-gold-400 dark:focus:ring-gold-400/30 transition-all duration-300 placeholder-gray-400 dark:placeholder-gray-500 text-gray-800 dark:text-white">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <!-- Search Results Dropdown -->
                            <div id="search-results" class="absolute top-full mt-2 left-0 right-0 bg-white/95 dark:bg-navy-800/95 backdrop-blur-xl rounded-2xl shadow-2xl border border-gray-100 dark:border-white/10 overflow-hidden hidden z-50 max-h-80 overflow-y-auto">
                            </div>
                        </div>

                        <!-- Dark Mode Toggle -->
                        <button id="dark-mode-toggle" class="relative w-11 h-11 rounded-2xl bg-white/60 dark:bg-white/10 backdrop-blur-md border border-gray-200/50 dark:border-white/10 flex items-center justify-center hover:bg-white dark:hover:bg-white/20 transition-all duration-300 group" title="Toggle Dark Mode">
                            <svg class="w-5 h-5 text-gold-500 transition-transform duration-500 group-hover:rotate-180 dark:hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"/>
                            </svg>
                            <svg class="w-5 h-5 text-gold-300 transition-transform duration-500 group-hover:rotate-12 hidden dark:block" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                            </svg>
                        </button>

                        <!-- Cart Button -->
                        <button id="cart-toggle" class="relative w-11 h-11 rounded-2xl bg-white/60 dark:bg-white/10 backdrop-blur-md border border-gray-200/50 dark:border-white/10 flex items-center justify-center hover:bg-white dark:hover:bg-white/20 transition-all duration-300 group" title="Shopping Cart">
                            <svg class="w-5 h-5 text-gray-700 dark:text-gray-300 group-hover:text-gold-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <span id="cart-count" class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-gradient-to-r from-gold-400 to-gold-600 text-navy-900 text-xs font-bold flex items-center justify-center transform transition-all duration-300 <?= getCartCount() > 0 ? 'scale-100' : 'scale-0' ?>"><?= getCartCount() ?></span>
                        </button>

                        <!-- Mobile Menu Toggle -->
                        <button id="mobile-menu-toggle" class="md:hidden w-11 h-11 rounded-2xl bg-white/60 dark:bg-white/10 backdrop-blur-md border border-gray-200/50 dark:border-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-700 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden glass-nav border-b border-white/10">
            <div class="max-w-7xl mx-auto px-4 py-4 space-y-2">
                <input type="text" id="mobile-search" placeholder="Search products..." autocomplete="off"
                    class="sm:hidden w-full px-4 py-2.5 pl-10 rounded-2xl text-sm bg-white/60 dark:bg-white/10 backdrop-blur-md border border-gray-200/50 dark:border-white/10 focus:outline-none focus:ring-2 focus:ring-gold-400/50 placeholder-gray-400 dark:placeholder-gray-500 text-gray-800 dark:text-white mb-3">
                <a href="index.php" class="block px-4 py-3 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-white/50 dark:hover:bg-white/10 transition-all">Home</a>
                <a href="index.php#products" class="block px-4 py-3 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-white/50 dark:hover:bg-white/10 transition-all">Products</a>
                <a href="index.php#categories" class="block px-4 py-3 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-white/50 dark:hover:bg-white/10 transition-all">Categories</a>
                <a href="index.php#deals" class="block px-4 py-3 rounded-xl text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-white/50 dark:hover:bg-white/10 transition-all">Deals</a>
                <a href="admin/login.php" class="block px-4 py-3 rounded-xl text-sm font-bold text-gold-600 dark:text-gold-400 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Admin Portal
                </a>
            </div>
        </div>
    </nav>

    <!-- ============================================ -->
    <!-- SLIDE-IN CART SIDEBAR -->
    <!-- ============================================ -->
    <div id="cart-overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[60] hidden opacity-0 transition-opacity duration-300"></div>
    <aside id="cart-sidebar" class="fixed top-0 right-0 h-full w-full sm:w-[420px] bg-white/95 dark:bg-navy-900/95 backdrop-blur-xl shadow-2xl z-[70] transform translate-x-full transition-transform duration-400 ease-[cubic-bezier(0.16,1,0.3,1)] flex flex-col">
        <!-- Cart Header -->
        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100 dark:border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-navy-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <div>
                    <h2 class="font-display font-bold text-lg text-navy-900 dark:text-white">Your Cart</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400" id="cart-item-count"><?= getCartCount() ?> items</p>
                </div>
            </div>
            <button id="cart-close" class="w-10 h-10 rounded-xl bg-gray-100 dark:bg-white/10 flex items-center justify-center hover:bg-gray-200 dark:hover:bg-white/20 transition-all">
                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Cart Items -->
        <div id="cart-items" class="flex-1 overflow-y-auto px-6 py-4 space-y-4">
            <?php if (empty($_SESSION['cart'])): ?>
                <div class="flex flex-col items-center justify-center h-full text-center">
                    <div class="w-24 h-24 rounded-full bg-gray-100 dark:bg-white/5 flex items-center justify-center mb-4">
                        <svg class="w-10 h-10 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <p class="text-gray-500 dark:text-gray-400 font-medium">Your cart is empty</p>
                    <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Start shopping to add items</p>
                </div>
            <?php else: ?>
                <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                <div class="cart-item flex gap-4 p-3 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-100 dark:border-white/5 transition-all hover:shadow-md" data-id="<?= $id ?>">
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-20 h-20 rounded-xl object-cover">
                    <div class="flex-1 min-w-0">
                        <h4 class="font-semibold text-sm text-navy-900 dark:text-white truncate"><?= htmlspecialchars($item['name']) ?></h4>
                        <p class="text-gold-500 font-bold text-sm mt-1">$<?= number_format($item['price'], 2) ?></p>
                        <div class="flex items-center gap-2 mt-2">
                            <button onclick="updateCart(<?= $id ?>, 'decrease')" class="w-7 h-7 rounded-lg bg-gray-200 dark:bg-white/10 flex items-center justify-center hover:bg-gray-300 dark:hover:bg-white/20 transition-all text-sm font-bold">−</button>
                            <span class="text-sm font-medium w-6 text-center"><?= $item['quantity'] ?></span>
                            <button onclick="updateCart(<?= $id ?>, 'increase')" class="w-7 h-7 rounded-lg bg-gray-200 dark:bg-white/10 flex items-center justify-center hover:bg-gray-300 dark:hover:bg-white/20 transition-all text-sm font-bold">+</button>
                        </div>
                    </div>
                    <button onclick="updateCart(<?= $id ?>, 'remove')" class="self-start w-8 h-8 rounded-lg flex items-center justify-center hover:bg-red-50 dark:hover:bg-red-500/10 transition-all group">
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-red-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Cart Footer -->
        <div class="border-t border-gray-100 dark:border-white/10 px-6 py-5 space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-gray-500 dark:text-gray-400 font-medium">Subtotal</span>
                <span id="cart-total" class="font-display font-bold text-xl text-navy-900 dark:text-white">$<?= number_format(getCartTotal(), 2) ?></span>
            </div>
            <a href="checkout.php" id="checkout-btn" class="block w-full py-4 rounded-2xl bg-gradient-to-r from-gold-400 to-gold-600 text-navy-900 font-display font-bold text-center text-sm tracking-wide hover:shadow-lg hover:shadow-gold-400/30 transform hover:-translate-y-0.5 transition-all duration-300 <?= getCartCount() === 0 ? 'opacity-50 pointer-events-none' : '' ?>">
                Proceed to Checkout
            </a>
            <button onclick="closeCart()" class="block w-full py-3 rounded-2xl border-2 border-gray-200 dark:border-white/10 text-gray-600 dark:text-gray-400 font-medium text-sm text-center hover:border-gray-300 dark:hover:border-white/20 transition-all">
                Continue Shopping
            </button>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <main class="pt-20">
