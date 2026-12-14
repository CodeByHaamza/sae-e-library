<?php
session_start();

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/controllers/CatalogueController.php';
require_once __DIR__ . '/../src/views/includes/header.php';

// Récupère tous les catalogues et leurs ressources
$catalogues = CatalogueController::index($pdo);

require_once __DIR__ . '/../src/views/catalogue.php';
require_once __DIR__ . '/../src/views/includes/footer.php';
