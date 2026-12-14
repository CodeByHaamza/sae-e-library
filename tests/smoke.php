<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/controllers/HomeController.php';
require_once __DIR__ . '/../src/controllers/AuthController.php';
require_once __DIR__ . '/../src/models/Ressource.php';
require_once __DIR__ . '/../src/models/Catalogue.php';

$popular = HomeController::getPopular($pdo);
if (count($popular) === 0) {
    fwrite(STDERR, "FAIL: expected seeded resources in HomeController::getPopular\n");
    exit(1);
}

$catalogues = Catalogue::all($pdo);
if (count($catalogues) === 0) {
    fwrite(STDERR, "FAIL: expected seeded catalogues\n");
    exit(1);
}

$search = Ressource::searchAjax($pdo, 'Harry');
if (!is_array($search)) {
    fwrite(STDERR, "FAIL: searchAjax did not return array\n");
    exit(1);
}

$user = Utilisateur::authenticate($pdo, 'admin@elibrary.com', 'password');
if (!$user || $user['role'] !== 'Administrateur') {
    fwrite(STDERR, "FAIL: demo admin authentication failed\n");
    exit(1);
}

echo "OK: E-Library integration smoke tests passed (" . count($popular) . " popular items, " . count($catalogues) . " catalogues).\n";
