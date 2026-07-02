<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard – Restore Holistic</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <style>body{font-family:'Inter',sans-serif;background:#efedf7;}</style>
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();

$pdo = getDB();
$total     = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$published = $pdo->query("SELECT COUNT(*) FROM products WHERE status='published'")->fetchColumn();
$drafts    = $total - $published;
?>
</head>
<body class="min-h-screen">
<?php include __DIR__ . '/partials/nav.php'; ?>
<div class="max-w-5xl mx-auto px-6 py-10">
  <h1 class="text-2xl font-semibold text-gray-900 mb-6">Dashboard</h1>
  <div class="grid grid-cols-3 gap-5 mb-8">
    <div class="bg-white rounded-2xl shadow-sm p-6 text-center"><div class="text-3xl font-bold text-purple-500"><?= $total ?></div><div class="text-gray-500 text-sm mt-1">Total Products</div></div>
    <div class="bg-white rounded-2xl shadow-sm p-6 text-center"><div class="text-3xl font-bold text-green-500"><?= $published ?></div><div class="text-gray-500 text-sm mt-1">Published</div></div>
    <div class="bg-white rounded-2xl shadow-sm p-6 text-center"><div class="text-3xl font-bold text-yellow-500"><?= $drafts ?></div><div class="text-gray-500 text-sm mt-1">Drafts</div></div>
  </div>
  <a href="products.php" class="inline-block bg-purple-400 hover:bg-purple-500 text-white font-semibold rounded-xl px-6 py-3 transition">Manage Products →</a>
</div>
</body>
</html>