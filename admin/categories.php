<?php
require_once 'includes/header.php';

// Auto-fix fixing database corrupted symbols (run once implicitly)
$pdo->exec("
    UPDATE categories SET icon='📱' WHERE id=1 AND icon NOT LIKE '%📱%';
    UPDATE categories SET icon='💻' WHERE id=2 AND icon NOT LIKE '%💻%';
    UPDATE categories SET icon='🎧' WHERE id=3 AND icon NOT LIKE '%🎧%';
    UPDATE categories SET icon='⌚' WHERE id=4 AND icon NOT LIKE '%⌚%';
    UPDATE categories SET icon='📟' WHERE id=5 AND icon NOT LIKE '%📟%';
    UPDATE categories SET icon='🎒' WHERE id=6 AND icon NOT LIKE '%🎒%';
");

// Handle Add/Edit/Delete
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $icon = trim($_POST['icon'] ?? '📦');
        if (!empty($name)) {
            $stmt = $pdo->prepare("INSERT INTO categories (name, icon) VALUES (?, ?)");
            $stmt->execute([$name, $icon]);
            $message = "Category added successfully.";
        }
    } elseif ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $icon = trim($_POST['icon'] ?? '📦');
        if ($id && !empty($name)) {
            $stmt = $pdo->prepare("UPDATE categories SET name = ?, icon = ? WHERE id = ?");
            $stmt->execute([$name, $icon, $id]);
            $message = "Category updated successfully.";
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$id]);
            $message = "Category deleted successfully.";
        }
    }
}

// Fetch all categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>

<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-display font-bold text-[#060e2a]">Categories</h1>
        <p class="text-gray-500 mt-2">Manage your product categories.</p>
    </div>
    <button onclick="document.getElementById('add-modal').classList.remove('hidden')" class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#060e2a] to-[#0f2460] text-white font-semibold flex items-center gap-2 hover:shadow-lg transition-all">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
        Add Category
    </button>
</div>

<?php if ($message): ?>
    <div class="mb-6 p-4 rounded-xl bg-green-50 text-green-700 font-medium border border-green-200">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr>
                <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100 w-16 text-center">Icon</th>
                <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100">Name</th>
                <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-100 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php foreach ($categories as $cat): ?>
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4 text-2xl text-center"><?= htmlspecialchars($cat['icon']) ?></td>
                <td class="px-6 py-4 font-semibold text-[#060e2a]"><?= htmlspecialchars($cat['name']) ?></td>
                <td class="px-6 py-4 text-right">
                    <button onclick="openEditModal(<?= $cat['id'] ?>, '<?= htmlspecialchars(addslashes($cat['name'])) ?>', '<?= htmlspecialchars(addslashes($cat['icon'])) ?>')" class="text-blue-600 hover:text-blue-800 font-medium text-sm mr-3">Edit</button>
                    <form method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this category? Products in this category might be affected.');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                        <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-sm">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($categories)): ?>
            <tr>
                <td colspan="3" class="px-6 py-8 text-center text-gray-500">No categories found.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div id="add-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/50 backdrop-blur-sm">
    <div class="bg-white rounded-3xl p-8 max-w-md w-full mx-4 shadow-2xl">
        <h3 class="text-xl font-display font-bold text-[#060e2a] mb-6">Add New Category</h3>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Category Name</label>
                <input type="text" name="name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Icon (Emoji or Text)</label>
                <input type="text" name="icon" value="📦" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent">
            </div>
            <div class="flex items-center justify-end gap-3">
                <button type="button" onclick="document.getElementById('add-modal').classList.add('hidden')" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-colors">Cancel</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#060e2a] to-[#0f2460] text-white font-medium hover:shadow-lg transition-all">Save Category</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="edit-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/50 backdrop-blur-sm">
    <div class="bg-white rounded-3xl p-8 max-w-md w-full mx-4 shadow-2xl">
        <h3 class="text-xl font-display font-bold text-[#060e2a] mb-6">Edit Category</h3>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit-id">
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Category Name</label>
                <input type="text" name="name" id="edit-name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Icon (Emoji or Text)</label>
                <input type="text" name="icon" id="edit-icon" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent">
            </div>
            <div class="flex items-center justify-end gap-3">
                <button type="button" onclick="document.getElementById('edit-modal').classList.add('hidden')" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-colors">Cancel</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#060e2a] to-[#0f2460] text-white font-medium hover:shadow-lg transition-all">Update Category</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, name, icon) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-name').value = name;
    document.getElementById('edit-icon').value = icon;
    document.getElementById('edit-modal').classList.remove('hidden');
}
</script>

<?php require_once 'includes/footer.php'; ?>
