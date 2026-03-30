<?php
require_once 'includes/header.php';

// Handle Delete
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Product deleted successfully.";
    }
}

// Fetch all products
$products = $pdo->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC
")->fetchAll();
?>

<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-display font-bold text-[#060e2a]">Products</h1>
        <p class="text-gray-500 mt-2">Manage your catalog of items.</p>
    </div>
    <a href="product_form.php" class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#060e2a] to-[#0f2460] text-white font-semibold flex items-center gap-2 hover:shadow-lg transition-all">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
        Add Product
    </a>
</div>

<?php if ($message): ?>
    <div class="mb-6 p-4 rounded-xl bg-green-50 text-green-700 font-medium border border-green-200">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Product</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Category</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Price</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100 text-center">Stock</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100 text-center">Featured</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php foreach ($products as $p): ?>
                <tr class="hover:bg-gray-50/50 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <?php 
                                $imgSrc = htmlspecialchars($p['image_url']);
                                if ($imgSrc && !str_starts_with($imgSrc, 'http')) {
                                    $imgSrc = '../' . $imgSrc;
                                }
                            ?>
                            <img src="<?= $imgSrc ?>" alt="Image" class="w-12 h-12 rounded-xl object-cover shrink-0 bg-gray-100">
                            <div>
                                <h4 class="font-semibold text-sm text-[#060e2a] line-clamp-1"><?= htmlspecialchars($p['name']) ?></h4>
                                <span class="text-xs text-gray-500">ID: <?= $p['id'] ?></span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 font-medium"><?= htmlspecialchars($p['category_name']) ?></td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">$<?= number_format($p['price'], 2) ?></div>
                        <?php if($p['old_price']): ?>
                            <div class="text-xs text-red-500 line-through">$<?= number_format($p['old_price'], 2) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 text-xs font-bold rounded-full <?= $p['stock'] > 10 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' ?>">
                            <?= $p['stock'] ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <?php if($p['featured']): ?>
                            <span class="inline-flex text-[#f5c518]"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg></span>
                        <?php else: ?>
                            <span class="inline-flex text-gray-300"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg></span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="product_form.php?id=<?= $p['id'] ?>" class="text-blue-600 hover:text-blue-800 font-medium text-sm mr-3">Edit</a>
                        <form method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this product?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">No products found. Add your first product!</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
