<?php
require_once 'includes/db.php';

// Handle form submission
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($address)) $errors[] = 'Address is required';
    if (empty($_SESSION['cart'])) $errors[] = 'Cart is empty';

    if (empty($errors)) {
        $total = getCartTotal();

        // Insert order
        $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, address, total) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $address, $total]);
        $orderId = $pdo->lastInsertId();

        // Insert order items
        $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($_SESSION['cart'] as $productId => $item) {
            $itemStmt->execute([$orderId, $productId, $item['quantity'], $item['price']]);
        }

        // Clear cart
        $_SESSION['cart'] = [];

        // Redirect to thank-you page
        header("Location: thank_you.php?order=$orderId");
        exit;
    }
}

require_once 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <nav class="flex items-center gap-2 text-sm text-gray-400">
        <a href="index.php" class="hover:text-gold-500 transition-colors">Home</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-navy-900 dark:text-white font-medium">Checkout</span>
    </nav>
</div>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <!-- Progress Steps -->
    <div class="flex items-center justify-center mb-14 scroll-animate">
        <div class="flex items-center gap-4">
            <div class="progress-step active flex items-center gap-3">
                <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center font-display font-bold text-sm bg-gradient-to-br from-gold-400 to-gold-600 text-navy-900 shadow-lg shadow-gold-400/30">1</div>
                <span class="text-sm font-medium text-navy-900 dark:text-white hidden sm:inline">Cart</span>
            </div>
            <div class="w-12 h-0.5 bg-gradient-to-r from-gold-400 to-gold-600 rounded-full"></div>
            <div class="progress-step active flex items-center gap-3">
                <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center font-display font-bold text-sm bg-gradient-to-br from-gold-400 to-gold-600 text-navy-900 shadow-lg shadow-gold-400/30">2</div>
                <span class="text-sm font-medium text-navy-900 dark:text-white hidden sm:inline">Checkout</span>
            </div>
            <div class="w-12 h-0.5 bg-gray-200 dark:bg-white/10 rounded-full"></div>
            <div class="progress-step flex items-center gap-3">
                <div class="step-circle w-10 h-10 rounded-full flex items-center justify-center font-display font-bold text-sm bg-gray-200 dark:bg-white/10 text-gray-400">3</div>
                <span class="text-sm font-medium text-gray-400 hidden sm:inline">Confirmation</span>
            </div>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="mb-8 p-4 rounded-2xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800/30">
            <div class="flex items-center gap-3 mb-2">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h3 class="font-display font-bold text-red-700 dark:text-red-400">Please fix the following errors:</h3>
            </div>
            <ul class="list-disc list-inside text-sm text-red-600 dark:text-red-400 ml-8 space-y-1">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="grid lg:grid-cols-5 gap-10">
        <!-- Form -->
        <div class="lg:col-span-3 scroll-animate-left">
            <div class="rounded-3xl bg-white dark:bg-white/5 border border-gray-100 dark:border-white/5 p-8">
                <h2 class="font-display font-bold text-2xl text-navy-900 dark:text-white mb-8">Shipping Information</h2>

                <form method="POST" class="space-y-6" id="checkout-form">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Full Name *</label>
                        <input type="text" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                            class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-navy-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gold-400/50 focus:border-gold-400 transition-all text-sm"
                            placeholder="John Doe">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email Address *</label>
                        <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                            class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-navy-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gold-400/50 focus:border-gold-400 transition-all text-sm"
                            placeholder="john@example.com">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phone Number</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                            class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-navy-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gold-400/50 focus:border-gold-400 transition-all text-sm"
                            placeholder="+1 234 567 890">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Shipping Address *</label>
                        <textarea name="address" required rows="3"
                            class="w-full px-5 py-4 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-navy-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gold-400/50 focus:border-gold-400 transition-all text-sm resize-none"
                            placeholder="123 Main Street, Apt 4, New York, NY 10001"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                    </div>

                    <button type="submit"
                        class="w-full py-4 rounded-2xl bg-gradient-to-r from-gold-400 to-gold-600 text-navy-900 font-display font-bold text-sm tracking-wide hover:shadow-2xl hover:shadow-gold-400/30 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Place Order — $<?= number_format(getCartTotal(), 2) ?>
                    </button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-2 scroll-animate-right">
            <div class="rounded-3xl bg-white dark:bg-white/5 border border-gray-100 dark:border-white/5 p-8 sticky top-28">
                <h3 class="font-display font-bold text-lg text-navy-900 dark:text-white mb-6">Order Summary</h3>

                <div class="space-y-4 mb-6 max-h-64 overflow-y-auto pr-2">
                    <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                    <div class="flex items-center gap-4">
                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-14 h-14 rounded-xl object-cover loaded">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-navy-900 dark:text-white truncate"><?= htmlspecialchars($item['name']) ?></p>
                            <p class="text-xs text-gray-400">Qty: <?= $item['quantity'] ?></p>
                        </div>
                        <span class="text-sm font-bold text-gold-500">$<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="border-t border-gray-100 dark:border-white/5 pt-4 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-medium text-navy-900 dark:text-white">$<?= number_format(getCartTotal(), 2) ?></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Shipping</span>
                        <span class="font-medium text-green-600">Free</span>
                    </div>
                    <div class="border-t border-gray-100 dark:border-white/5 pt-3 flex justify-between">
                        <span class="font-display font-bold text-navy-900 dark:text-white">Total</span>
                        <span class="font-display font-bold text-xl text-gold-500">$<?= number_format(getCartTotal(), 2) ?></span>
                    </div>
                </div>

                <!-- Trust badges -->
                <div class="mt-6 p-4 rounded-2xl bg-gray-50 dark:bg-white/5">
                    <div class="flex items-center gap-3 text-xs text-gray-500">
                        <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Your payment information is secure and encrypted</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
