<?php
require_once 'includes/header.php';

// Get counts for dashboard
$productsCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$categoriesCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$ordersCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

// Get recent orders
$recentOrders = $pdo->query("
    SELECT id, customer_name, total, status, created_at 
    FROM orders 
    ORDER BY created_at DESC 
    LIMIT 5
")->fetchAll();
?>

<div class="mb-8">
    <h1 class="text-3xl font-display font-bold text-[#060e2a]">Welcome back, <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?> 👋</h1>
    <p class="text-gray-500 mt-2">Here's what's happening in your store today.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex items-center gap-5 slide-up">
        <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-500 mb-1">Total Products</p>
            <p class="text-3xl font-display font-bold text-[#060e2a]"><?= $productsCount ?></p>
        </div>
    </div>
    
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex items-center gap-5 slide-up" style="animation-delay: 0.1s">
        <div class="w-14 h-14 rounded-2xl bg-gold-50 text-gold-600 flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-500 mb-1">Categories</p>
            <p class="text-3xl font-display font-bold text-[#060e2a]"><?= $categoriesCount ?></p>
        </div>
    </div>
    
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex items-center gap-5 slide-up" style="animation-delay: 0.2s">
        <div class="w-14 h-14 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-500 mb-1">Total Orders</p>
            <p class="text-3xl font-display font-bold text-[#060e2a]"><?= $ordersCount ?></p>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden slide-up" style="animation-delay: 0.3s">
    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
        <h3 class="font-display font-bold text-lg text-[#060e2a]">Recent Orders</h3>
        <a href="orders.php" class="text-sm font-semibold text-blue-600 hover:text-blue-800">View All</a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Order ID</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Customer</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Date</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Status</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if (empty($recentOrders)): ?>
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">No orders found.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($recentOrders as $order): ?>
                    <tr class="hover:bg-gray-50/50 transition-colors group">
                        <td class="px-6 py-4 font-medium text-gray-900">#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></td>
                        <td class="px-6 py-4 text-gray-600 font-medium"><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td class="px-6 py-4 text-gray-500 text-sm"><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                        <td class="px-6 py-4">
                            <?php 
                                $statusStyles = [
                                    'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'processing' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    'shipped' => 'bg-purple-100 text-purple-800 border-purple-200',
                                    'delivered' => 'bg-green-100 text-green-800 border-green-200',
                                ];
                                $style = $statusStyles[$order['status']] ?? 'bg-gray-100 text-gray-800';
                            ?>
                            <span class="px-3 py-1 rounded-full text-xs font-bold border <?= $style ?> uppercase tracking-wider">
                                <?= $order['status'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 font-bold text-gray-900">$<?= number_format($order['total'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    .slide-up {
        animation: slideUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<?php require_once 'includes/footer.php'; ?>
