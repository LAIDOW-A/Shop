<?php
require_once 'includes/header.php';

// Fetch categories
$catStmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $catStmt->fetchAll();

// Fetch products
$prodStmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.featured DESC, p.created_at DESC");
$products = $prodStmt->fetchAll();

// Featured products
$featuredProducts = array_filter($products, fn($p) => $p['featured']);

// Deal products (have old_price)
$dealProducts = array_filter($products, fn($p) => $p['old_price'] !== null);
?>

<!-- ============================================ -->
<!-- HERO SECTION -->
<!-- ============================================ -->
<section class="hero-gradient min-h-[600px] lg:min-h-[700px] flex items-center relative">
    <!-- Floating blobs -->
    <div class="hero-blob w-72 h-72 bg-gold-400/20 top-10 right-10 animate-float"></div>
    <div class="hero-blob w-56 h-56 bg-blue-400/15 bottom-20 left-20 animate-float-delayed"></div>
    <div class="hero-blob w-40 h-40 bg-purple-400/10 top-40 left-1/3 animate-float-slow"></div>

    <!-- Grid overlay -->
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle, rgba(255,255,255,0.3) 1px, transparent 1px); background-size: 40px 40px;"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-20">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Text -->
            <div class="text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 mb-8 animate-fade-in">
                    <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                    <span class="text-white/80 text-sm font-medium">New Arrivals Available Now</span>
                </div>

                <h1 class="font-display font-black text-5xl sm:text-6xl lg:text-7xl text-white leading-[1.1] mb-6">
                    Premium
                    <span class="block mt-2">
                        <span class="bg-gradient-to-r from-gold-300 via-gold-400 to-gold-600 bg-clip-text text-transparent">Electronics</span>
                    </span>
                    <span class="block text-3xl sm:text-4xl font-semibold text-white/60 mt-4">Curated for Excellence</span>
                </h1>

                <p class="text-white/60 text-lg max-w-xl mx-auto lg:mx-0 mb-10 leading-relaxed">
                    Discover the finest selection of premium electronics. From cutting-edge smartphones to powerful laptops — everything you need in one place.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#products" class="group px-8 py-4 rounded-2xl bg-gradient-to-r from-gold-400 to-gold-600 text-navy-900 font-display font-bold text-sm tracking-wide hover:shadow-2xl hover:shadow-gold-400/30 transform hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                        Shop Now
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="#deals" class="px-8 py-4 rounded-2xl border-2 border-white/20 text-white font-display font-semibold text-sm hover:bg-white/10 hover:border-white/40 transition-all duration-300 text-center">
                        View Deals
                    </a>
                </div>

                <!-- Trust badges -->
                <div class="flex items-center gap-8 mt-12 justify-center lg:justify-start">
                    <div class="text-center">
                        <p class="font-display font-bold text-2xl text-white">2K+</p>
                        <p class="text-white/40 text-xs">Products</p>
                    </div>
                    <div class="w-px h-10 bg-white/10"></div>
                    <div class="text-center">
                        <p class="font-display font-bold text-2xl text-white">50K+</p>
                        <p class="text-white/40 text-xs">Customers</p>
                    </div>
                    <div class="w-px h-10 bg-white/10"></div>
                    <div class="text-center">
                        <p class="font-display font-bold text-2xl text-white">4.9</p>
                        <p class="text-white/40 text-xs">Rating</p>
                    </div>
                </div>
            </div>

            <!-- Hero Image / Featured Product Showcase -->
            <div class="hidden lg:block relative">
                <div class="relative w-full aspect-square max-w-lg mx-auto">
                    <!-- Glow ring -->
                    <div class="absolute inset-0 rounded-full bg-gradient-to-br from-gold-400/20 to-navy-400/20 animate-pulse-gold blur-xl scale-110"></div>
                    <!-- Main circle -->
                    <div class="relative w-full h-full rounded-3xl overflow-hidden glass-card p-6 flex items-center justify-center">
                        <?php if (!empty($featuredProducts)): 
                            $hero = array_values($featuredProducts)[0];
                        ?>
                        <div class="text-center">
                            <img src="<?= htmlspecialchars($hero['image_url']) ?>" alt="<?= htmlspecialchars($hero['name']) ?>" class="w-64 h-64 object-cover rounded-2xl mx-auto mb-6 shadow-2xl loaded">
                            <h3 class="text-white font-display font-bold text-xl"><?= htmlspecialchars($hero['name']) ?></h3>
                            <p class="text-gold-400 font-display font-bold text-2xl mt-2">$<?= number_format($hero['price'], 2) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <!-- Floating badges -->
                    <div class="absolute -top-4 -right-4 w-20 h-20 rounded-2xl glass-card flex items-center justify-center animate-float">
                        <span class="text-3xl">🔥</span>
                    </div>
                    <div class="absolute -bottom-4 -left-4 w-24 h-14 rounded-2xl glass-card flex items-center justify-center animate-float-delayed">
                        <span class="text-gold-400 font-display font-bold text-sm">FREE SHIP</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave bottom -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 80" fill="none" preserveAspectRatio="none" class="w-full h-16 sm:h-20">
            <path d="M0,40 C240,80 480,0 720,40 C960,80 1200,0 1440,40 L1440,80 L0,80 Z" class="fill-gray-50 dark:fill-navy-950"/>
        </svg>
    </div>
</section>

<!-- ============================================ -->
<!-- CATEGORIES -->
<!-- ============================================ -->
<?php
// Fallback emoji mapping to fix encoding issues with database-stored emojis
$categoryIcons = [
    'Smartphones' => '📱',
    'Laptops' => '💻',
    'Headphones' => '🎧',
    'Smartwatches' => '⌚',
    'Tablets' => '📟',
    'Accessories' => '🎒',
];
?>
<section id="categories" class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14 scroll-animate">
            <span class="inline-block px-4 py-1.5 rounded-full bg-gold-50 dark:bg-gold-900/20 text-gold-600 dark:text-gold-400 text-xs font-bold tracking-widest uppercase mb-4">Categories</span>
            <h2 class="font-display font-black text-4xl text-navy-900 dark:text-white">Browse by Category</h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <?php foreach ($categories as $i => $cat): ?>
            <?php $icon = $categoryIcons[$cat['name']] ?? '📦'; ?>
            <a href="index.php?category=<?= $cat['id'] ?>#products" class="category-card group p-6 rounded-3xl bg-white dark:bg-white/5 border border-gray-100 dark:border-white/5 text-center hover:shadow-xl hover:shadow-gold-400/10 dark:hover:shadow-gold-400/5 scroll-animate delay-<?= min($i * 100, 500) ?>">
                <div class="category-icon text-4xl mb-4 inline-block"><?= $icon ?></div>
                <h3 class="font-display font-bold text-sm text-navy-900 dark:text-white group-hover:text-gold-600 dark:group-hover:text-gold-400 transition-colors"><?= htmlspecialchars($cat['name']) ?></h3>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- PRODUCTS GRID -->
<!-- ============================================ -->
<section id="products" class="py-20 bg-white/50 dark:bg-navy-900/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10 scroll-animate">
            <span class="inline-block px-4 py-1.5 rounded-full bg-gold-50 dark:bg-gold-900/20 text-gold-600 dark:text-gold-400 text-xs font-bold tracking-widest uppercase mb-4">Our Collection</span>
            <h2 class="font-display font-black text-4xl text-navy-900 dark:text-white">Featured Products</h2>
        </div>

        <!-- Category Filter Buttons -->
        <div class="flex flex-wrap justify-center gap-3 mb-12 scroll-animate">
            <button onclick="filterProducts('all', this)" class="filter-btn px-5 py-2.5 rounded-2xl text-sm font-semibold transition-all duration-300 border border-transparent bg-gradient-to-r from-gold-400 to-gold-600 text-navy-900 shadow-lg shadow-gold-400/20">
                All
            </button>
            <?php foreach ($categories as $cat): ?>
            <button onclick="filterProducts(<?= $cat['id'] ?>, this)" class="filter-btn px-5 py-2.5 rounded-2xl text-sm font-semibold transition-all duration-300 border border-gray-200 dark:border-white/10 bg-white/60 dark:bg-white/5 text-gray-700 dark:text-gray-300 hover:border-gold-400/50">
                <?= ($categoryIcons[$cat['name']] ?? '📦') ?> <?= htmlspecialchars($cat['name']) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($products as $i => $product): ?>
            <div class="product-grid-item scroll-animate delay-<?= min(($i % 4) * 100, 300) ?>" data-category="<?= $product['category_id'] ?>">
                <div class="product-card rounded-3xl bg-white dark:bg-white/5 border border-gray-100 dark:border-white/5 overflow-hidden group">
                    <!-- Image -->
                    <div class="card-image relative overflow-hidden aspect-square bg-gray-50 dark:bg-navy-900/50">
                        <a href="product.php?id=<?= $product['id'] ?>">
                            <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-full object-cover loaded" loading="lazy">
                        </a>
                        <?php if ($product['old_price']): ?>
                            <?php $discount = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100); ?>
                            <div class="sale-badge absolute top-4 left-4 px-3 py-1.5 rounded-xl bg-gradient-to-r from-red-500 to-rose-600 text-white text-xs font-bold shadow-lg"><?= $discount ?>% OFF</div>
                        <?php endif; ?>
                        <?php if ($product['featured']): ?>
                            <div class="absolute top-4 right-4 px-3 py-1.5 rounded-xl bg-gradient-to-r from-gold-400 to-gold-600 text-navy-900 text-xs font-bold shadow-lg">⭐ Featured</div>
                        <?php endif; ?>

                        <!-- Quick Add Button -->
                        <div class="absolute bottom-4 left-4 right-4">
                            <button onclick="addToCart(<?= $product['id'] ?>)" class="add-to-cart-btn w-full py-3 rounded-2xl bg-navy-900/90 dark:bg-white/90 backdrop-blur-md text-white dark:text-navy-900 text-sm font-bold flex items-center justify-center gap-2 hover:bg-navy-800 dark:hover:bg-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6"/></svg>
                                Add to Cart
                            </button>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="p-5">
                        <p class="text-xs text-gray-400 dark:text-gray-500 font-medium uppercase tracking-wider mb-1"><?= htmlspecialchars($product['category_name']) ?></p>
                        <a href="product.php?id=<?= $product['id'] ?>" class="block">
                            <h3 class="font-display font-bold text-navy-900 dark:text-white group-hover:text-gold-600 dark:group-hover:text-gold-400 transition-colors truncate"><?= htmlspecialchars($product['name']) ?></h3>
                        </a>

                        <!-- Rating -->
                        <div class="flex items-center gap-1.5 mt-2">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                <?php if ($s <= floor($product['rating'])): ?>
                                    <svg class="w-3.5 h-3.5 star-filled" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <?php else: ?>
                                    <svg class="w-3.5 h-3.5 star-empty" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <?php endif; ?>
                            <?php endfor; ?>
                            <span class="text-xs text-gray-400 ml-1">(<?= $product['rating'] ?>)</span>
                        </div>

                        <!-- Price -->
                        <div class="flex items-center gap-3 mt-3">
                            <span class="font-display font-bold text-xl text-gold-500">$<?= number_format($product['price'], 2) ?></span>
                            <?php if ($product['old_price']): ?>
                                <span class="text-sm text-gray-400 line-through">$<?= number_format($product['old_price'], 2) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- DEALS SECTION -->
<!-- ============================================ -->
<section id="deals" class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14 scroll-animate">
            <span class="inline-block px-4 py-1.5 rounded-full bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-xs font-bold tracking-widest uppercase mb-4">🔥 Hot Deals</span>
            <h2 class="font-display font-black text-4xl text-navy-900 dark:text-white">Today's Best Deals</h2>
            <p class="text-gray-500 dark:text-gray-400 mt-3 max-w-lg mx-auto">Limited time offers on premium products. Don't miss out!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php $dealIndex = 0; foreach ($dealProducts as $deal): if ($dealIndex >= 6) break; ?>
            <div class="scroll-animate delay-<?= min($dealIndex * 100, 300) ?>">
                <div class="relative rounded-3xl overflow-hidden bg-white dark:bg-white/5 border border-gray-100 dark:border-white/5 p-6 group hover:shadow-2xl hover:shadow-gold-400/10 dark:hover:shadow-gold-400/5 transition-all duration-500 hover:-translate-y-1">
                    <div class="flex gap-5">
                        <a href="product.php?id=<?= $deal['id'] ?>">
                            <img src="<?= htmlspecialchars($deal['image_url']) ?>" alt="<?= htmlspecialchars($deal['name']) ?>" class="w-28 h-28 rounded-2xl object-cover flex-shrink-0 loaded" loading="lazy">
                        </a>
                        <div class="flex-1 min-w-0">
                            <?php $discount = round((($deal['old_price'] - $deal['price']) / $deal['old_price']) * 100); ?>
                            <span class="inline-block px-2.5 py-1 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-xs font-bold mb-2">Save <?= $discount ?>%</span>
                            <a href="product.php?id=<?= $deal['id'] ?>">
                                <h3 class="font-display font-bold text-navy-900 dark:text-white truncate group-hover:text-gold-600 dark:group-hover:text-gold-400 transition-colors"><?= htmlspecialchars($deal['name']) ?></h3>
                            </a>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="font-display font-bold text-lg text-gold-500">$<?= number_format($deal['price'], 2) ?></span>
                                <span class="text-sm text-gray-400 line-through">$<?= number_format($deal['old_price'], 2) ?></span>
                            </div>
                            <button onclick="addToCart(<?= $deal['id'] ?>)" class="mt-3 px-4 py-2 rounded-xl bg-gradient-to-r from-gold-400 to-gold-600 text-navy-900 text-xs font-bold hover:shadow-lg hover:shadow-gold-400/30 transition-all">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php $dealIndex++; endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- FEATURES BANNER -->
<!-- ============================================ -->
<section class="py-16 bg-white/50 dark:bg-navy-900/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="flex items-center gap-4 scroll-animate">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </div>
                <div>
                    <h4 class="font-display font-bold text-navy-900 dark:text-white">Free Shipping</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400">On orders over $50</p>
                </div>
            </div>
            <div class="flex items-center gap-4 scroll-animate delay-100">
                <div class="w-14 h-14 rounded-2xl bg-green-50 dark:bg-green-900/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <h4 class="font-display font-bold text-navy-900 dark:text-white">Secure Payment</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400">100% protected</p>
                </div>
            </div>
            <div class="flex items-center gap-4 scroll-animate delay-200">
                <div class="w-14 h-14 rounded-2xl bg-purple-50 dark:bg-purple-900/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
                <div>
                    <h4 class="font-display font-bold text-navy-900 dark:text-white">Easy Returns</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400">30-day guarantee</p>
                </div>
            </div>
            <div class="flex items-center gap-4 scroll-animate delay-300">
                <div class="w-14 h-14 rounded-2xl bg-gold-50 dark:bg-gold-900/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-gold-600 dark:text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div>
                    <h4 class="font-display font-bold text-navy-900 dark:text-white">24/7 Support</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Always here to help</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
