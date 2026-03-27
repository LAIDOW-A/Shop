<?php
require_once 'includes/header.php';

$orderId = isset($_GET['order']) ? (int)$_GET['order'] : 0;

// Fetch order details
$orderDetails = null;
$orderItems = [];
if ($orderId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$orderId]);
    $orderDetails = $stmt->fetch();

    if ($orderDetails) {
        $itemStmt = $pdo->prepare("
            SELECT oi.*, p.name, p.image_url 
            FROM order_items oi 
            LEFT JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id = ?
        ");
        $itemStmt->execute([$orderId]);
        $orderItems = $itemStmt->fetchAll();
    }
}
?>

<section class="min-h-[70vh] flex items-center justify-center py-20">
    <div class="max-w-2xl mx-auto px-4 text-center">
        <!-- Confetti will be launched by JS -->
        <script>document.addEventListener('DOMContentLoaded', () => { if (typeof launchConfetti === 'function') launchConfetti(); });</script>

        <!-- Success Icon -->
        <div class="relative inline-block mb-8">
            <div class="w-28 h-28 rounded-full bg-gradient-to-br from-green-400 to-emerald-600 flex items-center justify-center mx-auto animate-bounce-in shadow-2xl shadow-green-400/30">
                <svg class="w-14 h-14 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <!-- Glow -->
            <div class="absolute inset-0 w-28 h-28 rounded-full bg-green-400/20 mx-auto animate-ping"></div>
        </div>

        <h1 class="font-display font-black text-4xl sm:text-5xl text-navy-900 dark:text-white mb-4">Thank You!</h1>
        <p class="text-lg text-gray-500 dark:text-gray-400 mb-3">Your order has been placed successfully 🎉</p>

        <?php if ($orderDetails): ?>
        <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gold-50 dark:bg-gold-900/20 text-gold-700 dark:text-gold-400 font-display font-bold text-sm mb-10">
            Order #<?= str_pad($orderId, 6, '0', STR_PAD_LEFT) ?>
        </div>

        <!-- Order Progress -->
        <div class="mb-12">
            <div class="flex items-center justify-center gap-0 max-w-md mx-auto">
                <div class="flex flex-col items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center shadow-lg shadow-gold-400/30">
                        <svg class="w-5 h-5 text-navy-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="text-xs font-medium text-gold-600 dark:text-gold-400">Confirmed</span>
                </div>
                <div class="w-16 h-0.5 bg-gray-200 dark:bg-white/10 -mt-5"></div>
                <div class="flex flex-col items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-gray-200 dark:bg-white/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <span class="text-xs font-medium text-gray-400">Processing</span>
                </div>
                <div class="w-16 h-0.5 bg-gray-200 dark:bg-white/10 -mt-5"></div>
                <div class="flex flex-col items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-gray-200 dark:bg-white/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/></svg>
                    </div>
                    <span class="text-xs font-medium text-gray-400">Shipped</span>
                </div>
                <div class="w-16 h-0.5 bg-gray-200 dark:bg-white/10 -mt-5"></div>
                <div class="flex flex-col items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-gray-200 dark:bg-white/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <span class="text-xs font-medium text-gray-400">Delivered</span>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <?php if (!empty($orderItems)): ?>
        <div class="rounded-3xl bg-white dark:bg-white/5 border border-gray-100 dark:border-white/5 p-6 mb-8 text-left">
            <h3 class="font-display font-bold text-navy-900 dark:text-white mb-4">Order Items</h3>
            <div class="space-y-3">
                <?php foreach ($orderItems as $item): ?>
                <div class="flex items-center gap-4 p-3 rounded-2xl bg-gray-50 dark:bg-white/5">
                    <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-14 h-14 rounded-xl object-cover loaded">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-navy-900 dark:text-white truncate"><?= htmlspecialchars($item['name']) ?></p>
                        <p class="text-xs text-gray-400">Qty: <?= $item['quantity'] ?></p>
                    </div>
                    <span class="text-sm font-bold text-gold-500">$<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="border-t border-gray-100 dark:border-white/5 mt-4 pt-4 flex justify-between">
                <span class="font-display font-bold text-navy-900 dark:text-white">Total</span>
                <span class="font-display font-bold text-xl text-gold-500">$<?= number_format($orderDetails['total'], 2) ?></span>
            </div>
        </div>
        <?php endif; ?>

        <!-- Delivery Details -->
        <div class="rounded-3xl bg-white dark:bg-white/5 border border-gray-100 dark:border-white/5 p-6 mb-10 text-left">
            <h3 class="font-display font-bold text-navy-900 dark:text-white mb-4">Delivery Details</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-400 mb-1">Name</p>
                    <p class="font-medium text-navy-900 dark:text-white"><?= htmlspecialchars($orderDetails['customer_name']) ?></p>
                </div>
                <div>
                    <p class="text-gray-400 mb-1">Email</p>
                    <p class="font-medium text-navy-900 dark:text-white"><?= htmlspecialchars($orderDetails['customer_email']) ?></p>
                </div>
                <?php if ($orderDetails['customer_phone']): ?>
                <div>
                    <p class="text-gray-400 mb-1">Phone</p>
                    <p class="font-medium text-navy-900 dark:text-white"><?= htmlspecialchars($orderDetails['customer_phone']) ?></p>
                </div>
                <?php endif; ?>
                <div class="col-span-2">
                    <p class="text-gray-400 mb-1">Address</p>
                    <p class="font-medium text-navy-900 dark:text-white"><?= htmlspecialchars($orderDetails['address']) ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- CTA -->
        <a href="index.php" class="inline-flex items-center gap-3 px-8 py-4 rounded-2xl bg-gradient-to-r from-gold-400 to-gold-600 text-navy-900 font-display font-bold text-sm tracking-wide hover:shadow-2xl hover:shadow-gold-400/30 transform hover:-translate-y-1 transition-all duration-300">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
            Continue Shopping
        </a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
