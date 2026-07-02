<?php
require_once __DIR__ . '/config.php';

/**
 * Upload a file to Cloudinary and return ['public_id', 'secure_url'].
 */
function cloudinaryUpload(string $filePath, string $folder = 'restore-holistic'): array {
    $timestamp = time();
    $params = [
        'folder'    => $folder,
        'timestamp' => $timestamp,
    ];
    $paramString = http_build_query(array_merge($params, ['api_secret' => CLOUDINARY_API_SECRET]), '', '&', PHP_QUERY_RFC3986);
    // Cloudinary signature is SHA1 of sorted param string (without api_secret in the final post)
    ksort($params);
    $toSign = '';
    foreach ($params as $k => $v) $toSign .= "$k=$v&";
    $toSign = rtrim($toSign, '&') . CLOUDINARY_API_SECRET;
    $signature = sha1($toSign);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL        => 'https://api.cloudinary.com/v1_1/' . CLOUDINARY_CLOUD_NAME . '/image/upload',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST       => true,
        CURLOPT_POSTFIELDS => [
            'file'       => new CURLFile($filePath),
            'api_key'    => CLOUDINARY_API_KEY,
            'timestamp'  => $timestamp,
            'folder'     => $folder,
            'signature'  => $signature,
        ],
    ]);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);
    if (isset($data['error'])) {
        throw new RuntimeException('Cloudinary upload error: ' . $data['error']['message']);
    }
    return [
        'public_id'  => $data['public_id'],
        'secure_url' => $data['secure_url'],
    ];
}

/**
 * Delete an image from Cloudinary by public_id.
 */
function cloudinaryDelete(string $publicId): bool {
    $timestamp = time();
    $toSign    = "public_id=$publicId&timestamp=$timestamp" . CLOUDINARY_API_SECRET;
    $signature = sha1($toSign);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL        => 'https://api.cloudinary.com/v1_1/' . CLOUDINARY_CLOUD_NAME . '/image/destroy',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST       => true,
        CURLOPT_POSTFIELDS => [
            'public_id' => $publicId,
            'api_key'   => CLOUDINARY_API_KEY,
            'timestamp' => $timestamp,
            'signature' => $signature,
        ],
    ]);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);
    return ($data['result'] ?? '') === 'ok';
}