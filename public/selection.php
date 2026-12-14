<?php
session_start();

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/controllers/SelectionController.php';
require_once __DIR__ . '/../src/views/includes/header.php';

// Récupération des sélections et leurs ressources
$selections = SelectionController::index($pdo);

require_once __DIR__ . '/../src/views/selection.php';
require_once __DIR__ . '/../src/views/includes/footer.php';
