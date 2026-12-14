<?php
// src/config/database.php
// Connexion PDO configurable par variables d'environnement (Docker / local / CI)

$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '3306';
$dbname = getenv('DB_NAME') ?: 'elibrary';
$user = getenv('DB_USER') ?: 'elibrary';
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'elibrary';

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $dbname);

try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log('Database connection error: ' . $e->getMessage());
    http_response_code(500);
    if (getenv('APP_ENV') === 'development') {
        die(json_encode(['error' => 'Erreur de connexion : ' . $e->getMessage()]));
    }
    die('Erreur interne de connexion a la base de donnees.');
}
