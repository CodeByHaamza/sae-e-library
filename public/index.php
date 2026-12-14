<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/config/database.php';  // crée $pdo
require_once __DIR__ . '/../src/controllers/HomeController.php';
require_once __DIR__ . '/../src/views/includes/header.php';

// Récupération des ressources populaires (comme pour catalogue)
$resources = HomeController::getPopular($pdo);

require_once __DIR__ . '/../src/views/home.php';
require_once __DIR__ . '/../src/views/includes/footer.php';
