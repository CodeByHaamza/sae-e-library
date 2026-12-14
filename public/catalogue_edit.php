<?php
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/controllers/CatalogueController.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    CatalogueController::edit($pdo, $id);
} else {
    echo "<main class='container'><p>❌ ID de catalogue invalide.</p></main>";
}
