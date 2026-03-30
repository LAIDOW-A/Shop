<?php
require_once __DIR__ . '/../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter username and password.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, password_hash FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                // Login successful
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $username;
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            // Check if error is 'table not found'
            if ($e->getCode() === '42S02') {
                try {
                    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        username VARCHAR(100) NOT NULL UNIQUE,
                        password_hash VARCHAR(255) NOT NULL,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB;");
                    
                    $hash = password_hash('password123', PASSWORD_DEFAULT);
                    $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES (?, ?)")
                        ->execute(['admin', $hash]);
                        
                    // Seamlessly auto-login if they entered the default credentials
                    if ($username === 'admin' && $password === 'password123') {
                        $_SESSION['admin_id'] = $pdo->lastInsertId();
                        $_SESSION['admin_username'] = 'admin';
                        header('Location: index.php');
                        exit;
                    } else {
                        $error = 'تم إعداد قاعدة البيانات. برجاء تسجيل الدخول باستخدام البيانات الافتراضية.';
                    }
                } catch (PDOException $e2) {
                    $error = 'حدث خطأ أثناء الإنشاء التلقائي: ' . $e2->getMessage();
                }
            } else {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - AURA Store</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='25' fill='%23f5c518'/><text x='50' y='54' font-family='Arial, sans-serif' font-weight='bold' font-size='70' fill='%23060e2a' dominant-baseline='middle' text-anchor='middle'>A</text></svg>">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
        <div class="p-8">
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#f5c518] to-[#d4a843] flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <span class="text-[#060e2a] font-display font-black text-2xl">A</span>
                </div>
                <h1 class="font-display font-bold text-2xl text-[#060e2a]">AURA Admin Panel</h1>
                <p class="text-gray-500 text-sm mt-2">Sign in to manage your store</p>
            </div>

            <?php if ($error): ?>
            <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm font-medium">
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="login.php" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Username</label>
                    <input type="text" name="username" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent transition-all">
                    <p class="text-xs text-gray-400 mt-2">Login Username: <span class="font-bold text-[#060e2a] select-all">admin</span></p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:border-transparent transition-all">
                    <p class="text-xs text-gray-400 mt-2">Login Password: <span class="font-bold text-[#060e2a] select-all">password123</span></p>
                </div>
                <button type="submit" class="w-full py-3.5 mt-2 rounded-xl bg-gradient-to-r from-[#060e2a] to-[#0f2460] text-white font-semibold flex items-center justify-center gap-2 hover:shadow-lg transition-all">
                    Sign In
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <a href="../index.php" class="text-sm text-gray-500 hover:text-[#060e2a] transition-colors">← Back to Store</a>
            </div>
        </div>
    </div>
</body>
</html>
