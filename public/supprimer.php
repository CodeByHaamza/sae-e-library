<?php
session_start();
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/controllers/RessourceController.php';

if (empty($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Bibliothecaire', 'Administrateur'])) {
    die("🚫 Accès refusé.");
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID invalide.");
}

if (RessourceController::delete($pdo, $id)) {
    header("Location: gestion.php?msg=deleted");
} else {
    echo "❌ Erreur lors de la suppression.";
}
exit;
