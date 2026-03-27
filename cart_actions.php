<?php
require_once 'includes/db.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$productId = (int)($_POST['product_id'] ?? 0);

$response = ['success' => false];

switch ($action) {
    case 'add':
        $stmt = $pdo->prepare("SELECT id, name, price, image_url FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if ($product) {
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity']++;
            } else {
                $_SESSION['cart'][$productId] = [
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image_url'],
                    'quantity' => 1,
                ];
            }
            $response['success'] = true;
            $response['product_name'] = $product['name'];
        }
        break;

    case 'increase':
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity']++;
            $response['success'] = true;
        }
        break;

    case 'decrease':
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity']--;
            if ($_SESSION['cart'][$productId]['quantity'] <= 0) {
                unset($_SESSION['cart'][$productId]);
            }
            $response['success'] = true;
        }
        break;

    case 'remove':
        if (isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            $response['success'] = true;
        }
        break;

    case 'clear':
        $_SESSION['cart'] = [];
        $response['success'] = true;
        break;
}

// Calculate totals
$response['cart_count'] = 0;
$response['cart_total'] = '0.00';
$cartTotal = 0;

foreach ($_SESSION['cart'] as $item) {
    $response['cart_count'] += $item['quantity'];
    $cartTotal += $item['price'] * $item['quantity'];
}
$response['cart_total'] = number_format($cartTotal, 2);

// Re-render cart HTML
ob_start();
if (empty($_SESSION['cart'])) {
    ?>
    <div class="flex flex-col items-center justify-center h-full text-center">
        <div class="w-24 h-24 rounded-full bg-gray-100 dark:bg-white/5 flex items-center justify-center mb-4">
            <svg class="w-10 h-10 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        </div>
        <p class="text-gray-500 dark:text-gray-400 font-medium">Your cart is empty</p>
        <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Start shopping to add items</p>
    </div>
    <?php
} else {
    foreach ($_SESSION['cart'] as $id => $item) {
        ?>
        <div class="cart-item flex gap-4 p-3 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-100 dark:border-white/5 transition-all hover:shadow-md" data-id="<?= $id ?>">
            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-20 h-20 rounded-xl object-cover loaded">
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
        <?php
    }
}
$response['cart_html'] = ob_get_clean();

echo json_encode($response);
