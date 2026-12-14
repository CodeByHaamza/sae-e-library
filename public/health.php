<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../src/config/database.php';

try {
    $pdo->query('SELECT 1');
    echo json_encode(['status' => 'ok', 'service' => 'sae-e-library', 'db' => 'connected']);
} catch (Throwable $e) {
    http_response_code(503);
    echo json_encode(['status' => 'error', 'service' => 'sae-e-library']);
}
