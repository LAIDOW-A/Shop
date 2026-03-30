<?php
require_once 'includes/header.php';

$message = '';

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    
    $valid_statuses = ['pending', 'processing', 'shipped', 'delivered'];
    
    if ($order_id && in_array($status, $valid_statuses)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $order_id])) {
            $message = "Order #{$order_id} status updated to " . ucfirst($status) . ".";
        }
    }
}

// Handle Order Deletion (Optional, but good for cleanup)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $order_id = (int)($_POST['order_id'] ?? 0);
    if ($order_id) {
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        if ($stmt->execute([$order_id])) {
            $message = "Order #{$order_id} deleted successfully.";
        }
    }
}

// Fetch all orders
$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();

// We might want order items but listing them in the main table is too bulky.
// We'll just show the totals and status.
?>

<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-display font-bold text-[#060e2a]">Orders</h1>
        <p class="text-gray-500 mt-2">Manage and track customer orders.</p>
    </div>
</div>

<?php if ($message): ?>
    <div class="mb-6 p-4 rounded-xl bg-green-50 text-green-700 font-medium border border-green-200">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[1000px]">
            <thead>
                <tr>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Order ID & Date</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Customer Details</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Total Price</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Status</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php foreach ($orders as $order): ?>
                <tr class="hover:bg-gray-50/50 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="font-bold text-[#060e2a] text-lg">#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></div>
                        <div class="text-xs text-gray-500 mt-1"><?= date('M d, Y h:i A', strtotime($order['created_at'])) ?></div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-semibold text-gray-800"><?= htmlspecialchars($order['customer_name']) ?></div>
                        <div class="text-sm text-gray-500"><?= htmlspecialchars($order['customer_email']) ?></div>
                        <?php if ($order['customer_phone']): ?>
                            <div class="text-xs text-gray-400 mt-1">📞 <?= htmlspecialchars($order['customer_phone']) ?></div>
                        <?php endif; ?>
                        <?php if ($order['address']): ?>
                            <div class="text-xs text-gray-400 truncate max-w-[200px]" title="<?= htmlspecialchars($order['address']) ?>">📍 <?= htmlspecialchars($order['address']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 font-bold text-gray-900 text-lg">
                        $<?= number_format($order['total'], 2) ?>
                    </td>
                    <td class="px-6 py-4">
                        <form method="POST" class="flex items-center gap-2">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            
                            <?php 
                                $statusStyles = [
                                    'pending' => 'bg-yellow-50 text-yellow-800 border-yellow-200 focus:ring-yellow-500',
                                    'processing' => 'bg-blue-50 text-blue-800 border-blue-200 focus:ring-blue-500',
                                    'shipped' => 'bg-purple-50 text-purple-800 border-purple-200 focus:ring-purple-500',
                                    'delivered' => 'bg-green-50 text-green-800 border-green-200 focus:ring-green-500',
                                ];
                                $style = $statusStyles[$order['status']] ?? 'bg-gray-50 text-gray-800 border-gray-200';
                            ?>
                            
                            <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border appearance-none font-bold text-xs uppercase tracking-wider cursor-pointer outline-none <?= $style ?> transition-colors">
                                <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                                <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                            </select>
                            <div class="pointer-events-none -ml-6 mr-2 text-current flex items-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <!-- View details could be added in a modal, but keeping it simple with just delete for now -->
                        <form method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this order? This action cannot be undone.');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        No orders have been placed yet.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
