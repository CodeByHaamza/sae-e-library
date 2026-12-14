<?php
require_once __DIR__ . '/../src/controllers/ProfileController.php';
require_once __DIR__ . '/../src/config/database.php';

ProfileController::show($pdo);
