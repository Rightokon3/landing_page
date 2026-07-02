<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../includes/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product ID']);
    exit;
}

try {
    $pdo  = getDB();
    $stmt = $pdo->prepare(
        "SELECT id, title, subtitle, description, price, image_url, button_text, button_link, downloadable
         FROM products
         WHERE id = :id AND status = 'published'
         LIMIT 1"
    );
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch();

    if (!$product) {
        http_response_code(404);
        echo json_encode(['error' => 'Product not found']);
        exit;
    }

    $product['downloadable'] = (bool) $product['downloadable'];
    echo json_encode($product);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Could not load product']);
}