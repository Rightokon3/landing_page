<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Product – Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Inter',sans-serif;background:#eef4ee;}
    label{display:block;font-size:.85rem;font-weight:500;color:#374151;margin-bottom:4px;}
    input,textarea,select{width:100%;border:1px solid #e5e7eb;border-radius:12px;padding:10px 14px;font-size:.9rem;outline:none;transition:box-shadow .15s;}
    input:focus,textarea:focus,select:focus{box-shadow:0 0 0 3px #6aab7a44;}
  </style>
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cloudinary.php';
requireLogin();
$csrf = generateCsrf();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
   ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) { header('Location: /admin/products.php'); exit; }

$pdo     = getDB();
$product = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$product->execute([':id' => $id]);
$p = $product->fetch();
if (!$p) { header('Location: /admin/products.php'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token.';
    } else {
        $title        = trim($_POST['title'] ?? '');
        $subtitle     = trim($_POST['subtitle'] ?? '');
        $description  = trim($_POST['description'] ?? '');
        $price        = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
        $button_text  = trim($_POST['button_text'] ?? '');
        $button_link  = trim($_POST['button_link'] ?? '');
        $downloadable = isset($_POST['downloadable']) ? 1 : 0;
        $status       = in_array($_POST['status'] ?? '', ['published','draft']) ? $_POST['status'] : 'draft';
        $position     = filter_input(INPUT_POST, 'position', FILTER_VALIDATE_INT) ?: 0;

        if (!$title || $price === false) {
            $error = 'Title and price are required.';
        } else {
            $image_url = $p['image_url'];
            $public_id = $p['cloudinary_public_id'];

            // Handle new image upload
            if (!empty($_FILES['image']['tmp_name'])) {
                try {
                    // Delete old image from Cloudinary
                    if ($public_id) cloudinaryDelete($public_id);
                    $result    = cloudinaryUpload($_FILES['image']['tmp_name']);
                    $image_url = $result['secure_url'];
                    $public_id = $result['public_id'];
                } catch (RuntimeException $e) {
                    $error = $e->getMessage();
                }
            }

            if (!$error) {
                $stmt = $pdo->prepare(
                    "UPDATE products SET
                       title=:title, subtitle=:subtitle, description=:description,
                       price=:price, image_url=:image_url, cloudinary_public_id=:public_id,
                       button_text=:button_text, button_link=:button_link,
                       downloadable=:downloadable, status=:status, position=:position
                     WHERE id=:id"
                );
                $stmt->execute(compact(
                    'title','subtitle','description','price','image_url','public_id',
                    'button_text','button_link','downloadable','status','position','id'
                ));
                $_SESSION['flash'] = 'Product updated successfully.';
                header('Location: /admin/products.php');
                exit;
            }
        }
    }
}
?>
</head>
<body>
<?php include __DIR__ . '/partials/nav.php'; ?>
<div class="max-w-2xl mx-auto px-6 py-10">
  <h1 class="text-2xl font-semibold text-gray-900 mb-6">Edit Product</h1>
  <?php if ($error): ?>
    <div class="bg-red-50 text-red-600 rounded-xl px-4 py-2 text-sm mb-4"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm p-8 space-y-5">
    <input type="hidden" name="csrf_token" value="<?= $csrf ?>" />
    <input type="hidden" name="id" value="<?= $p['id'] ?>" />

    <div><label>Title *</label>
      <input type="text" name="title" required value="<?= htmlspecialchars($p['title']) ?>" /></div>

    <div><label>Subtitle</label>
      <input type="text" name="subtitle" value="<?= htmlspecialchars($p['subtitle'] ?? '') ?>" /></div>

    <div><label>Description</label>
      <textarea name="description" rows="5"><?= htmlspecialchars($p['description'] ?? '') ?></textarea></div>

    <div><label>Price *</label>
      <input type="number" name="price" step="0.01" min="0" required value="<?= htmlspecialchars($p['price']) ?>" /></div>

    <div><label>Button Text</label>
      <input type="text" name="button_text" value="<?= htmlspecialchars($p['button_text'] ?? '') ?>" /></div>

    <div><label>Button Link</label>
      <input type="url" name="button_link" value="<?= htmlspecialchars($p['button_link'] ?? '') ?>" /></div>

    <div><label>Display Position</label>
      <input type="number" name="position" value="<?= (int)$p['position'] ?>" min="0" /></div>

    <div><label>Status</label>
      <select name="status">
        <option value="draft" <?= $p['status']==='draft' ? 'selected' : '' ?>>Draft</option>
        <option value="published" <?= $p['status']==='published' ? 'selected' : '' ?>>Published</option>
      </select>
    </div>

    <div class="flex items-center gap-2">
      <input type="checkbox" name="downloadable" id="downloadable"
        class="w-auto" style="width:18px;height:18px;border-radius:6px;"
        <?= $p['downloadable'] ? 'checked' : '' ?> />
      <label for="downloadable" class="mb-0 cursor-pointer">Ready to Download</label>
    </div>

    <div>
      <label>Product Image</label>
      <?php if ($p['image_url']): ?>
        <div class="mb-2">
          <img src="<?= htmlspecialchars($p['image_url']) ?>" class="w-24 h-24 rounded-xl object-cover border border-gray-100" />
          <p class="text-xs text-gray-400 mt-1">Current image — upload a new one to replace it.</p>
        </div>
      <?php endif; ?>
      <input type="file" name="image" accept="image/*" />
    </div>

    <div class="flex gap-3 pt-2">
      <button type="submit" class="bg-green-700 hover:bg-green-800 text-white font-semibold rounded-xl px-6 py-2.5 text-sm transition">
        Save Changes
      </button>
      <a href="products.php" class="text-gray-400 hover:text-gray-600 text-sm self-center">Cancel</a>
    </div>
  </form>
</div>
</body>
</html>