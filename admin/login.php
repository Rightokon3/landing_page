<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login – Restore Holistic</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>body{font-family:'Inter',sans-serif;background:#efedf7;}</style>
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

startSecureSession();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $user = trim($_POST['username'] ?? '');
        $pass = $_POST['password'] ?? '';
        if ($user === ADMIN_USER && password_verify($pass, ADMIN_PASS)) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['last_activity']   = time();
            session_regenerate_id(true);
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
$csrf = generateCsrf();
?>
</head>
<body class="min-h-screen flex items-center justify-center">
  <div class="bg-white rounded-3xl shadow-lg p-10 w-full max-w-sm">
    <h1 class="text-2xl font-semibold text-gray-900 mb-1 text-center">Admin Login</h1>
    <p class="text-gray-400 text-sm text-center mb-6">Restore Holistic Remedies</p>
    <?php if ($error): ?>
      <div class="bg-red-50 text-red-600 rounded-xl px-4 py-2 text-sm mb-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= $csrf ?>" />
      <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
      <input type="text" name="username" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 mb-4 text-sm focus:outline-none focus:ring-2 focus:ring-purple-300" />
      <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
      <input type="password" name="password" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 mb-6 text-sm focus:outline-none focus:ring-2 focus:ring-purple-300" />
      <button type="submit" class="w-full bg-purple-400 hover:bg-purple-500 text-white font-semibold rounded-xl py-3 transition">Sign In</button>
    </form>
  </div>
</body>
</html>