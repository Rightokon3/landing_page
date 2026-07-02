<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cloudinary.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? '')) {
    http_response_code(403); exit('Forbidden');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: /admin/products.php'); exit; }

$pdo = getDB();
$row = $pdo->prepare("SELECT cloudinary_public_id FROM products WHERE id = :id");
$row->execute([':id' => $id]);
$product = $row->fetch();

if ($product && $product['cloudinary_public_id']) {
    try { cloudinaryDelete($product['cloudinary_public_id']); } catch (Throwable) {}
}

$pdo->prepare("DELETE FROM products WHERE id = :id")->execute([':id' => $id]);
$_SESSION['flash'] = 'Product deleted.';
header('Location: products.php');