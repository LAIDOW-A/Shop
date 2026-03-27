<?php
require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php');
    exit;
}

// Related products
$relStmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? AND p.id != ? LIMIT 4");
$relStmt->execute([$product['category_id'], $product['id']]);
$related = $relStmt->fetchAll();

$discount = $product['old_price'] ? round((($product['old_price'] - $product['price']) / $product['old_price']) * 100) : 0;
?>

<!-- Breadcrumb -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <nav class="flex items-center gap-2 text-sm text-gray-400">
        <a href="index.php" class="hover:text-gold-500 transition-colors">Home</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="index.php?category=<?= $product['category_id'] ?>#products" class="hover:text-gold-500 transition-colors"><?= htmlspecialchars($product['category_name']) ?></a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-navy-900 dark:text-white font-medium truncate max-w-[200px]"><?= htmlspecialchars($product['name']) ?></span>
    </nav>
</div>

<!-- Product Detail -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <div class="grid lg:grid-cols-2 gap-12 items-start">
        <!-- Image -->
        <div class="scroll-animate-left">
            <div class="relative rounded-3xl overflow-hidden bg-white dark:bg-white/5 border border-gray-100 dark:border-white/5 aspect-square">
                <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-full object-cover loaded">
                <?php if ($discount > 0): ?>
                    <div class="sale-badge absolute top-6 left-6 px-4 py-2 rounded-xl bg-gradient-to-r from-red-500 to-rose-600 text-white text-sm font-bold shadow-lg"><?= $discount ?>% OFF</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Info -->
        <div class="scroll-animate-right">
            <span class="inline-block px-3 py-1 rounded-full bg-gold-50 dark:bg-gold-900/20 text-gold-600 dark:text-gold-400 text-xs font-bold tracking-widest uppercase mb-4"><?= htmlspecialchars($product['category_name']) ?></span>

            <h1 class="font-display font-black text-3xl sm:text-4xl text-navy-900 dark:text-white leading-tight"><?= htmlspecialchars($product['name']) ?></h1>

            <!-- Rating -->
            <div class="flex items-center gap-2 mt-4">
                <div class="flex items-center gap-1">
                    <?php for ($s = 1; $s <= 5; $s++): ?>
                        <?php if ($s <= floor($product['rating'])): ?>
                            <svg class="w-5 h-5 star-filled" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <?php else: ?>
                            <svg class="w-5 h-5 star-empty" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
                <span class="text-sm text-gray-500">(<?= $product['rating'] ?>/5)</span>
                <span class="text-sm text-gray-400">•</span>
                <span class="text-sm text-<?= $product['stock'] > 10 ? 'green' : ($product['stock'] > 0 ? 'yellow' : 'red') ?>-600 dark:text-<?= $product['stock'] > 10 ? 'green' : ($product['stock'] > 0 ? 'yellow' : 'red') ?>-400 font-medium">
                    <?= $product['stock'] > 10 ? 'In Stock' : ($product['stock'] > 0 ? 'Only ' . $product['stock'] . ' left' : 'Out of Stock') ?>
                </span>
            </div>

            <!-- Price -->
            <div class="flex items-end gap-4 mt-6">
                <span class="font-display font-black text-4xl text-gold-500">$<?= number_format($product['price'], 2) ?></span>
                <?php if ($product['old_price']): ?>
                    <span class="text-xl text-gray-400 line-through mb-1">$<?= number_format($product['old_price'], 2) ?></span>
                    <span class="px-3 py-1 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-sm font-bold mb-1">Save $<?= number_format($product['old_price'] - $product['price'], 2) ?></span>
                <?php endif; ?>
            </div>

            <!-- Description -->
            <div class="mt-8 p-6 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-100 dark:border-white/5">
                <h3 class="font-display font-bold text-navy-900 dark:text-white mb-3">Description</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed"><?= htmlspecialchars($product['description']) ?></p>
            </div>

            <!-- Add to Cart -->
            <div class="mt-8 flex flex-col sm:flex-row gap-4">
                <button onclick="addToCart(<?= $product['id'] ?>)" class="flex-1 py-4 rounded-2xl bg-gradient-to-r from-gold-400 to-gold-600 text-navy-900 font-display font-bold text-sm tracking-wide hover:shadow-2xl hover:shadow-gold-400/30 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-3 <?= $product['stock'] == 0 ? 'opacity-50 pointer-events-none' : '' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    Add to Cart
                </button>
                <button onclick="addToCart(<?= $product['id'] ?>); setTimeout(()=>window.location='checkout.php', 400);" class="flex-1 py-4 rounded-2xl border-2 border-navy-900 dark:border-white text-navy-900 dark:text-white font-display font-bold text-sm tracking-wide hover:bg-navy-900 hover:text-white dark:hover:bg-white dark:hover:text-navy-900 transition-all duration-300 text-center <?= $product['stock'] == 0 ? 'opacity-50 pointer-events-none' : '' ?>">
                    Buy Now
                </button>
            </div>

            <!-- Guarantees -->
            <div class="grid grid-cols-3 gap-4 mt-8">
                <div class="text-center p-4 rounded-2xl bg-gray-50 dark:bg-white/5">
                    <span class="text-xl mb-1 block">🚚</span>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">Free Shipping</p>
                </div>
                <div class="text-center p-4 rounded-2xl bg-gray-50 dark:bg-white/5">
                    <span class="text-xl mb-1 block">🔄</span>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">30-Day Returns</p>
                </div>
                <div class="text-center p-4 rounded-2xl bg-gray-50 dark:bg-white/5">
                    <span class="text-xl mb-1 block">🛡️</span>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">2-Year Warranty</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($related)): ?>
    <div class="mt-24">
        <div class="text-center mb-12 scroll-animate">
            <span class="inline-block px-4 py-1.5 rounded-full bg-gold-50 dark:bg-gold-900/20 text-gold-600 dark:text-gold-400 text-xs font-bold tracking-widest uppercase mb-4">You May Also Like</span>
            <h2 class="font-display font-black text-3xl text-navy-900 dark:text-white">Related Products</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($related as $i => $rel): ?>
            <div class="scroll-animate delay-<?= $i * 100 ?>">
                <div class="product-card rounded-3xl bg-white dark:bg-white/5 border border-gray-100 dark:border-white/5 overflow-hidden group">
                    <div class="card-image relative overflow-hidden aspect-square bg-gray-50 dark:bg-navy-900/50">
                        <a href="product.php?id=<?= $rel['id'] ?>">
                            <img src="<?= htmlspecialchars($rel['image_url']) ?>" alt="<?= htmlspecialchars($rel['name']) ?>" class="w-full h-full object-cover loaded" loading="lazy">
                        </a>
                        <div class="absolute bottom-4 left-4 right-4">
                            <button onclick="addToCart(<?= $rel['id'] ?>)" class="add-to-cart-btn w-full py-3 rounded-2xl bg-navy-900/90 dark:bg-white/90 backdrop-blur-md text-white dark:text-navy-900 text-sm font-bold flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6"/></svg>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                    <div class="p-5">
                        <p class="text-xs text-gray-400 font-medium uppercase tracking-wider mb-1"><?= htmlspecialchars($rel['category_name']) ?></p>
                        <a href="product.php?id=<?= $rel['id'] ?>"><h3 class="font-display font-bold text-navy-900 dark:text-white truncate group-hover:text-gold-600 transition-colors"><?= htmlspecialchars($rel['name']) ?></h3></a>
                        <span class="font-display font-bold text-lg text-gold-500 mt-2 block">$<?= number_format($rel['price'], 2) ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>
