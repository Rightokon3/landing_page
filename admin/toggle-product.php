<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf($_POST['csrf_token'] ?? '')) {
    http_response_code(403); exit('Forbidden');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: products.php'); exit; }

$pdo = getDB();
$pdo->prepare(
    "UPDATE products SET status = IF(status='published','draft','published') WHERE id = :id"
)->execute([':id' => $id]);

$_SESSION['flash'] = 'Product status updated.';
header('Location: products.php');