<?php
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/controllers/SelectionController.php';

SelectionController::manage($pdo);
