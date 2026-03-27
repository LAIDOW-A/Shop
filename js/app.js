// =============================================
// AURA Store — Main JavaScript
// =============================================

document.addEventListener('DOMContentLoaded', () => {
    initDarkMode();
    initScrollAnimations();
    initNavbarScroll();
    initMobileMenu();
    initCart();
    initLiveSearch();
    initImageLazyLoad();
    initTiltEffect();
});

// =============================================
// DARK MODE
// =============================================
function initDarkMode() {
    const toggle = document.getElementById('dark-mode-toggle');
    const html = document.documentElement;

    // Check saved preference or system preference
    const saved = localStorage.getItem('darkMode');
    if (saved === 'true' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        html.classList.add('dark');
    }

    if (toggle) {
        toggle.addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.setItem('darkMode', html.classList.contains('dark'));
        });
    }
}

// =============================================
// SCROLL ANIMATIONS (Fade-in-up on scroll)
// =============================================
function initScrollAnimations() {
    const elements = document.querySelectorAll('.scroll-animate, .scroll-animate-left, .scroll-animate-right, .scroll-animate-scale');
    if (!elements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    elements.forEach(el => observer.observe(el));
}

// =============================================
// NAVBAR SCROLL EFFECT
// =============================================
function initNavbarScroll() {
    const navbar = document.getElementById('navbar');
    if (!navbar) return;

    let lastScroll = 0;
    window.addEventListener('scroll', () => {
        const currentScroll = window.scrollY;

        if (currentScroll > 80) {
            navbar.classList.add('shadow-lg', 'shadow-black/5');
        } else {
            navbar.classList.remove('shadow-lg', 'shadow-black/5');
        }

        lastScroll = currentScroll;
    }, { passive: true });
}

// =============================================
// MOBILE MENU
// =============================================
function initMobileMenu() {
    const toggle = document.getElementById('mobile-menu-toggle');
    const menu = document.getElementById('mobile-menu');
    if (!toggle || !menu) return;

    toggle.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });

    // Close on link click
    menu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => menu.classList.add('hidden'));
    });
}

// =============================================
// CART (Slide-in Sidebar)
// =============================================
function initCart() {
    const cartToggle = document.getElementById('cart-toggle');
    const cartClose = document.getElementById('cart-close');
    const cartOverlay = document.getElementById('cart-overlay');

    if (cartToggle) cartToggle.addEventListener('click', openCart);
    if (cartClose) cartClose.addEventListener('click', closeCart);
    if (cartOverlay) cartOverlay.addEventListener('click', closeCart);
}

function openCart() {
    const sidebar = document.getElementById('cart-sidebar');
    const overlay = document.getElementById('cart-overlay');
    if (!sidebar || !overlay) return;

    overlay.classList.remove('hidden');
    requestAnimationFrame(() => {
        overlay.classList.add('opacity-100');
        overlay.classList.remove('opacity-0');
        sidebar.classList.remove('translate-x-full');
    });
    document.body.style.overflow = 'hidden';
}

function closeCart() {
    const sidebar = document.getElementById('cart-sidebar');
    const overlay = document.getElementById('cart-overlay');
    if (!sidebar || !overlay) return;

    sidebar.classList.add('translate-x-full');
    overlay.classList.remove('opacity-100');
    overlay.classList.add('opacity-0');
    setTimeout(() => {
        overlay.classList.add('hidden');
    }, 300);
    document.body.style.overflow = '';
}

// Add to cart via AJAX
function addToCart(productId) {
    fetch('cart_actions.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=add&product_id=${productId}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            updateCartUI(data);
            showToast(`${data.product_name} added to cart!`, 'success');
            openCart();
        }
    })
    .catch(err => console.error('Cart error:', err));
}

// Update cart quantity
function updateCart(productId, action) {
    fetch('cart_actions.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=${action}&product_id=${productId}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            updateCartUI(data);
            if (action === 'remove') {
                showToast('Item removed from cart', 'info');
            }
        }
    })
    .catch(err => console.error('Cart error:', err));
}

// Update cart UI after AJAX
function updateCartUI(data) {
    // Update count badge
    const countBadge = document.getElementById('cart-count');
    if (countBadge) {
        countBadge.textContent = data.cart_count;
        countBadge.classList.toggle('scale-0', data.cart_count === 0);
        countBadge.classList.toggle('scale-100', data.cart_count > 0);
        // Bounce animation
        countBadge.classList.add('animate-bounce-in');
        setTimeout(() => countBadge.classList.remove('animate-bounce-in'), 600);
    }

    // Update item count text
    const itemCount = document.getElementById('cart-item-count');
    if (itemCount) itemCount.textContent = `${data.cart_count} items`;

    // Update total
    const totalEl = document.getElementById('cart-total');
    if (totalEl) totalEl.textContent = `$${data.cart_total}`;

    // Update checkout button
    const checkoutBtn = document.getElementById('checkout-btn');
    if (checkoutBtn) {
        checkoutBtn.classList.toggle('opacity-50', data.cart_count === 0);
        checkoutBtn.classList.toggle('pointer-events-none', data.cart_count === 0);
    }

    // Re-render cart items
    const cartItems = document.getElementById('cart-items');
    if (cartItems) {
        cartItems.innerHTML = data.cart_html;
    }
}

// =============================================
// LIVE SEARCH
// =============================================
function initLiveSearch() {
    const searchInput = document.getElementById('live-search');
    const searchResults = document.getElementById('search-results');
    if (!searchInput || !searchResults) return;

    let debounce;
    searchInput.addEventListener('input', function() {
        clearTimeout(debounce);
        const query = this.value.trim();

        if (query.length < 2) {
            searchResults.classList.add('hidden');
            searchResults.innerHTML = '';
            return;
        }

        debounce = setTimeout(() => {
            fetch(`search.php?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.length === 0) {
                        searchResults.innerHTML = `
                            <div class="p-6 text-center">
                                <p class="text-gray-400 text-sm">No products found for "<span class="font-semibold text-gray-600 dark:text-gray-300">${query}</span>"</p>
                            </div>`;
                    } else {
                        searchResults.innerHTML = data.map(product => `
                            <a href="product.php?id=${product.id}" class="flex items-center gap-4 p-4 hover:bg-gray-50 dark:hover:bg-white/5 transition-colors border-b border-gray-100/50 dark:border-white/5 last:border-0">
                                <img src="${product.image_url}" alt="${product.name}" class="w-12 h-12 rounded-xl object-cover loaded">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-navy-900 dark:text-white truncate">${product.name}</p>
                                    <p class="text-xs text-gray-400">${product.category_name}</p>
                                </div>
                                <span class="text-sm font-bold text-gold-500">$${parseFloat(product.price).toFixed(2)}</span>
                            </a>
                        `).join('');
                    }
                    searchResults.classList.remove('hidden');
                })
                .catch(err => console.error('Search error:', err));
        }, 300);
    });

    // Close search on click outside
    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('hidden');
        }
    });

    // Close search on Escape
    searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            searchResults.classList.add('hidden');
            searchInput.blur();
        }
    });
}

// =============================================
// IMAGE LAZY LOADING
// =============================================
function initImageLazyLoad() {
    document.querySelectorAll('img').forEach(img => {
        if (img.complete) {
            img.classList.add('loaded');
        } else {
            img.addEventListener('load', () => img.classList.add('loaded'));
            img.addEventListener('error', () => img.classList.add('loaded'));
        }
    });
}

// =============================================
// 3D TILT EFFECT
// =============================================
function initTiltEffect() {
    const cards = document.querySelectorAll('.product-card');
    cards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            const rotateX = ((y - centerY) / centerY) * -5;
            const rotateY = ((x - centerX) / centerX) * 5;

            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
        });
    });
}

// =============================================
// TOAST NOTIFICATIONS
// =============================================
function showToast(message, type = 'success') {
    // Remove existing toasts
    document.querySelectorAll('.toast').forEach(t => t.remove());

    const toast = document.createElement('div');
    const bgColor = type === 'success'
        ? 'bg-gradient-to-r from-emerald-500 to-green-600 text-white'
        : type === 'error'
            ? 'bg-gradient-to-r from-red-500 to-red-600 text-white'
            : 'bg-gradient-to-r from-navy-700 to-navy-800 text-white';

    toast.className = `toast ${bgColor} shadow-2xl flex items-center gap-3`;
    toast.innerHTML = `
        <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0">
            ${type === 'success' ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>' :
              type === 'error' ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>' :
              '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'}
        </div>
        <span class="text-sm font-medium">${message}</span>
    `;

    document.body.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.add('show');
    });

    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 500);
    }, 3000);
}

// =============================================
// CATEGORY FILTER
// =============================================
function filterProducts(categoryId, element) {
    // Update active state
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('bg-gradient-to-r', 'from-gold-400', 'to-gold-600', 'text-navy-900', 'shadow-lg', 'shadow-gold-400/20');
        btn.classList.add('bg-white/60', 'dark:bg-white/5', 'text-gray-700', 'dark:text-gray-300');
    });
    element.classList.add('bg-gradient-to-r', 'from-gold-400', 'to-gold-600', 'text-navy-900', 'shadow-lg', 'shadow-gold-400/20');
    element.classList.remove('bg-white/60', 'dark:bg-white/5', 'text-gray-700', 'dark:text-gray-300');

    // Filter products
    const cards = document.querySelectorAll('.product-grid-item');
    cards.forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        if (categoryId === 'all' || cardCategory === categoryId.toString()) {
            card.style.display = '';
            card.style.animation = 'fadeInUp 0.5s ease-out forwards';
        } else {
            card.style.display = 'none';
        }
    });
}

// =============================================
// CONFETTI (for thank-you page)
// =============================================
function launchConfetti() {
    const colors = ['#f5c518', '#d4a843', '#416ef0', '#1a3a8a', '#ef4444', '#10b981'];
    for (let i = 0; i < 60; i++) {
        const piece = document.createElement('div');
        piece.className = 'confetti-piece';
        piece.style.left = Math.random() * 100 + 'vw';
        piece.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
        piece.style.animationDuration = (Math.random() * 3 + 2) + 's';
        piece.style.animationDelay = Math.random() * 2 + 's';
        piece.style.width = Math.random() * 10 + 5 + 'px';
        piece.style.height = Math.random() * 15 + 8 + 'px';
        piece.style.borderRadius = Math.random() > 0.5 ? '50%' : '2px';
        document.body.appendChild(piece);
        setTimeout(() => piece.remove(), 6000);
    }
}
