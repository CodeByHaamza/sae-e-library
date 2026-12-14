<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Ressource.php';

header('Content-Type: application/json; charset=utf-8');

try {
    if (!isset($_GET['q']) || trim($_GET['q']) === '') {
        echo json_encode([]);
        exit;
    }

    $q = trim($_GET['q']);
    $results = Ressource::searchAjax($pdo, $q);

    echo json_encode($results);
    exit;

} catch (Throwable $e) {
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}
