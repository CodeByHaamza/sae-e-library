<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/controllers/SelectionController.php';

// Vérifie l’ID transmis dans l’URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    die("<main class='container'><p>❌ ID de sélection invalide.</p></main>");
}

// Appelle le contrôleur pour gérer la logique
SelectionController::edit($pdo, $id);
