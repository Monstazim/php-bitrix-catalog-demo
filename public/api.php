<?php
declare(strict_types=1);

use Portfolio\Catalog;

require __DIR__ . '/../src/Catalog.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

try {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        header('Allow: GET');
        http_response_code(405);
        $body = ['error' => 'Only GET is supported'];
    } else {
        $body = (new Catalog(require __DIR__ . '/../src/demo-items.php'))->search($_GET);
    }
} catch (InvalidArgumentException $e) {
    http_response_code(400);
    $body = ['error' => $e->getMessage()];
}

echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
