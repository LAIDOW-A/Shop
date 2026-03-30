<?php
require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = [
    'name' => '', 'description' => '', 'price' => '', 'old_price' => '', 
    'image_url' => '', 'category_id' => '', 'featured' => 0, 'stock' => 50
];
$message = '';
$isEdit = false;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $fetched = $stmt->fetch();
    if ($fetched) {
        $product = $fetched;
        $isEdit = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product = [
        'name' => trim($_POST['name'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'price' => (float)($_POST['price'] ?? 0),
        'old_price' => !empty($_POST['old_price']) ? (float)$_POST['old_price'] : null,
        'image_url' => trim($_POST['image_url'] ?? ''),
        'category_id' => (int)($_POST['category_id'] ?? 0),
        'featured' => isset($_POST['featured']) ? 1 : 0,
        'stock' => (int)($_POST['stock'] ?? 0),
    ];

    // Handle file upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/products/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        // Sanitize filename to prevent issues
        $fileName = time() . '_' . preg_replace("/[^a-zA-Z0-9\.\-_]/", "", basename($_FILES['image_file']['name']));
        $targetFilePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetFilePath)) {
            $product['image_url'] = 'uploads/products/' . $fileName;
        }
    }

    if (empty($product['name']) || empty($product['price']) || empty($product['image_url'])) {
        $message = "Please fill in all required fields (Name, Price, Image).";
    } else {
        if ($isEdit) {
            $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, old_price=?, image_url=?, category_id=?, featured=?, stock=? WHERE id=?");
            $stmt->execute([
                $product['name'], $product['description'], $product['price'], $product['old_price'], 
                $product['image_url'], $product['category_id'], $product['featured'], $product['stock'], $id
            ]);
            $message = "Product updated successfully.";
            echo "<script>window.location.href='products.php';</script>";
            exit;
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, old_price, image_url, category_id, featured, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $product['name'], $product['description'], $product['price'], $product['old_price'], 
                $product['image_url'], $product['category_id'], $product['featured'], $product['stock']
            ]);
            echo "<script>window.location.href='products.php';</script>";
            exit;
        }
    }
}

// Fetch categories for select dropdown
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
?>

<div class="mb-8 flex items-center gap-4">
    <a href="products.php" class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-[#060e2a] hover:bg-gray-50 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <div>
        <h1 class="text-3xl font-display font-bold text-[#060e2a]"><?= $isEdit ? 'Edit Product' : 'Add New Product' ?></h1>
        <p class="text-gray-500 mt-1"><?= $isEdit ? 'Update product details below.' : 'Fill in the details to list a new product.' ?></p>
    </div>
</div>

<?php if ($message): ?>
    <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-700 font-medium border border-red-200">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 max-w-4xl">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Left Side: Basic Info -->
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Product Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Category</label>
                <div class="relative">
                    <select name="category_id" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent appearance-none bg-white">
                        <option value="">Select a Category</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="5" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent"><?= htmlspecialchars($product['description']) ?></textarea>
            </div>
            
            <label class="flex items-center gap-3 p-4 rounded-xl border border-gray-200 cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors">
                <input type="checkbox" name="featured" value="1" <?= $product['featured'] ? 'checked' : '' ?> class="w-5 h-5 text-[#f5c518] rounded border-gray-300 focus:ring-[#f5c518]">
                <div>
                    <span class="block text-sm font-semibold text-gray-900">Featured Product</span>
                    <span class="block text-xs text-gray-500">Show this product on the hero section and homepage highlights.</span>
                </div>
            </label>
        </div>

        <!-- Right Side: Pricing & Media -->
        <div class="space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Current Price ($) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Old Price ($) <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="number" step="0.01" name="old_price" value="<?= $product['old_price'] ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Stock Quantity</label>
                <input type="number" name="stock" value="<?= $product['stock'] ?>" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Product Image <span class="text-red-500">*</span></label>
                
                <div class="space-y-4">
                    <!-- File Upload Option -->
                    <div class="relative">
                        <input type="file" name="image_file" accept="image/*" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent text-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#060e2a] file:text-white hover:file:bg-[#0f2460] transition-all cursor-pointer bg-gray-50 hover:bg-white text-gray-500">
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="h-px flex-1 bg-gray-200"></div>
                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">OR ENTER URL</span>
                        <div class="h-px flex-1 bg-gray-200"></div>
                    </div>

                    <!-- URL Option -->
                    <input type="text" name="image_url" id="imageInput" value="<?= htmlspecialchars($product['image_url']) ?>" placeholder="https://... (Keep empty if uploading file)" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent text-gray-600">
                </div>
                <div class="mt-4 p-2 border border-gray-200 rounded-2xl bg-gray-50 h-48 flex items-center justify-center overflow-hidden">
                    <?php 
                        $imgPreviewSrc = htmlspecialchars($product['image_url']);
                        if ($imgPreviewSrc && !str_starts_with($imgPreviewSrc, 'http')) {
                            $imgPreviewSrc = '../' . $imgPreviewSrc;
                        }
                    ?>
                    <img id="imagePreview" src="<?= $imgPreviewSrc ?: 'data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%23ccc\'><path d=\'M4 4h16v16H4z\' opacity=\'0.2\'/><path d=\'M8.5 13.5l2.5 3 3.5-4.5 4.5 6H5l3.5-4.5z\'/></svg>' ?>" class="w-full h-full object-contain mix-blend-multiply">
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-8 pt-6 border-t border-gray-100 flex items-center justify-end gap-4">
        <a href="products.php" class="px-6 py-3 rounded-xl border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-colors">Cancel</a>
        <button type="submit" class="px-8 py-3 rounded-xl bg-gradient-to-r from-[#060e2a] to-[#0f2460] text-white font-semibold hover:shadow-lg transition-all">
            <?= $isEdit ? 'Save Changes' : 'Create Product' ?>
        </button>
    </div>
</form>

<script>
    // Image preview logic
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const fileInput = document.querySelector('input[type="file"]');
    
    // Preview URL
    imageInput.addEventListener('input', function() {
        if(this.value.trim() !== '') {
            imagePreview.src = this.value;
            fileInput.value = ''; // clear file if url is typed
        } else {
            // fallback generic svg
            if(fileInput.files.length === 0) {
                imagePreview.src = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ccc'><path d='M4 4h16v16H4z' opacity='0.2'/><path d='M8.5 13.5l2.5 3 3.5-4.5 4.5 6H5l3.5-4.5z'/></svg>";
            }
        }
    });

    // Preview Local File
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            imageInput.value = ''; // clear url if file is selected
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
    
    imagePreview.addEventListener('error', function() {
        this.src = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ef4444'><path d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z'/></svg>";
    });
</script>

<?php require_once 'includes/footer.php'; ?>
