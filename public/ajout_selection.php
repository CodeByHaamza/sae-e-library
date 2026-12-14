<?php
// public/ajout_selection.php
session_start();

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/controllers/SelectionController.php';

// 1️⃣ Vérifie la connexion
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// 2️⃣ Vérifie les droits (Admin ou Bibliothécaire)
$role = $_SESSION['user']['role'] ?? 'Normal';
if (!in_array($role, ['Administrateur', 'Bibliothecaire'])) {
    echo "<main class='container'><p>🚫 Accès réservé aux bibliothécaires ou administrateurs.</p></main>";
    exit;
}

// 3️⃣ Appel du contrôleur pour gérer la création
SelectionController::create($pdo);

