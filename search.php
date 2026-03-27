<?php
require_once 'includes/db.php';
header('Content-Type: application/json');

$query = trim($_GET['q'] ?? '');

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.id, p.name, p.price, p.image_url, c.name as category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.name LIKE ? OR c.name LIKE ?  OR p.description LIKE ?
    ORDER BY p.featured DESC, p.name ASC
    LIMIT 8
");

$like = "%{$query}%";
$stmt->execute([$like, $like, $like]);
$results = $stmt->fetchAll();

echo json_encode($results);
