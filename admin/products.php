<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Products – Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <style>body{font-family:'Inter',sans-serif;background:#efedf7;}</style>
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();
$csrf = generateCsrf();

$pdo = getDB();
$products = $pdo->query("SELECT * FROM products ORDER BY position ASC, created_at DESC")->fetchAll();

$msg = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
</head>
<body>
<?php include __DIR__ . '/partials/nav.php'; ?>
<div class="max-w-5xl mx-auto px-6 py-10">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">Products</h1>
    <a href="add-product.php" class="bg-purple-400 hover:bg-purple-500 text-white font-semibold rounded-xl px-5 py-2.5 text-sm transition">+ Add Product</a>
  </div>
  <?php if ($msg): ?><div class="bg-green-50 text-green-700 rounded-xl px-4 py-2 text-sm mb-4"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 border-b border-gray-100">
        <tr>
          <th class="text-left px-5 py-3 text-gray-500 font-medium">Product</th>
          <th class="text-left px-3 py-3 text-gray-500 font-medium">Price</th>
          <th class="text-left px-3 py-3 text-gray-500 font-medium">Status</th>
          <th class="text-right px-5 py-3 text-gray-500 font-medium">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($products as $p): ?>
        <tr class="border-b border-gray-50 hover:bg-purple-50/30">
          <td class="px-5 py-3">
            <div class="flex items-center gap-3">
              <?php if ($p['image_url']): ?>
                <img src="<?= htmlspecialchars($p['image_url']) ?>" class="w-10 h-10 rounded-lg object-cover" />
              <?php endif; ?>
              <div>
                <div class="font-medium text-gray-900"><?= htmlspecialchars($p['title']) ?></div>
                <div class="text-gray-400 text-xs"><?= htmlspecialchars($p['subtitle'] ?? '') ?></div>
              </div>
            </div>
          </td>
          <td class="px-3 py-3 text-gray-700">$<?= htmlspecialchars($p['price']) ?></td>
          <td class="px-3 py-3">
            <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $p['status']==='published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?>">
              <?= $p['status'] ?>
            </span>
          </td>
          <td class="px-5 py-3 text-right flex gap-2 justify-end">
            <a href="edit-product.php?id=<?= $p['id'] ?>" class="text-purple-500 hover:underline text-sm">Edit</a>
            <form method="POST" action="toggle-product.php" onsubmit="return confirm('Toggle status?')">
              <input type="hidden" name="csrf_token" value="<?= $csrf ?>" />
              <input type="hidden" name="id" value="<?= $p['id'] ?>" />
              <button class="text-blue-400 hover:underline text-sm"><?= $p['status']==='published' ? 'Unpublish' : 'Publish' ?></button>
            </form>
            <form method="POST" action="delete-product.php" onsubmit="return confirm('Delete this product?')">
              <input type="hidden" name="csrf_token" value="<?= $csrf ?>" />
              <input type="hidden" name="id" value="<?= $p['id'] ?>" />
              <button class="text-red-400 hover:underline text-sm">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($products)): ?>
        <tr><td colspan="4" class="text-center text-gray-400 py-10">No products yet. <a href="add-product.php" class="text-purple-500 hover:underline">Add one</a>.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>