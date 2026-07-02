<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../includes/db.php';

try {
    $pdo  = getDB();
    $stmt = $pdo->prepare(
        "SELECT id, title, subtitle, price, image_url, button_text, button_link, downloadable
         FROM products
         WHERE status = 'published'
         ORDER BY position ASC, created_at ASC"
    );
    $stmt->execute();
    $rows = $stmt->fetchAll();

    // Cast types
    foreach ($rows as &$r) {
        $r['downloadable'] = (bool) $r['downloadable'];
    }

    echo json_encode($rows);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Could not load products']);
}