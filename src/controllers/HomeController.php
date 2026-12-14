<?php
require_once __DIR__ . '/../models/Ressource.php';

class HomeController {
    public static function getPopular($pdo): array {
        return Ressource::getPopular($pdo, 10);
    }
}
