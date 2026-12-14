<?php
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/controllers/NouveautesController.php';

NouveautesController::index($pdo);
