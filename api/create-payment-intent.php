<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/config.php';

// ── Add your Stripe secret key to config.php:
// define('STRIPE_SECRET_KEY', 'sk_test_...');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$body       = json_decode(file_get_contents('php://input'), true);
$product_id = filter_var($body['product_id'] ?? null, FILTER_VALIDATE_INT);
$name       = trim($body['name'] ?? '');
$email      = filter_var($body['email'] ?? '', FILTER_VALIDATE_EMAIL);

if (!$product_id || !$name || !$email) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields.']);
    exit;
}

// Fetch product price from DB (never trust client-sent price)
$pdo  = getDB();
$stmt = $pdo->prepare("SELECT id, title, price FROM products WHERE id = :id AND status = 'published' LIMIT 1");
$stmt->execute([':id' => $product_id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    echo json_encode(['error' => 'Product not found.']);
    exit;
}

$amount_cents = (int) round((float) $product['price'] * 100);

// Call Stripe API
$ch = curl_init('https://api.stripe.com/v1/payment_intents');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_USERPWD        => STRIPE_SECRET_KEY . ':',
    CURLOPT_POSTFIELDS     => http_build_query([
        'amount'               => $amount_cents,
        'currency'             => 'usd',
        'description'          => $product['title'],
        'receipt_email'        => $email,
        'metadata[product_id]' => $product['id'],
        'metadata[buyer_name]' => $name,
        'metadata[buyer_email]'=> $email,
    ]),
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($response, true);

if ($httpCode !== 200 || isset($data['error'])) {
    http_response_code(500);
    echo json_encode(['error' => $data['error']['message'] ?? 'Payment failed. Please try again.']);
    exit;
}

// Log order to DB
try {
    $ins = $pdo->prepare(
        "INSERT INTO orders (product_id, buyer_name, buyer_email, amount_cents, stripe_payment_intent_id, status)
         VALUES (:product_id, :name, :email, :amount, :pi_id, 'pending')"
    );
    $ins->execute([
        ':product_id' => $product['id'],
        ':name'       => $name,
        ':email'      => $email,
        ':amount'     => $amount_cents,
        ':pi_id'      => $data['id'],
    ]);
} catch (Throwable) {
    // Non-fatal — payment can still proceed
}

echo json_encode(['client_secret' => $data['client_secret']]);