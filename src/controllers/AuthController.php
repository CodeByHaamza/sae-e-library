<?php
require_once __DIR__ . '/../models/Utilisateur.php';

class AuthController
{
    public static function login(PDO $pdo, string $email, string $password): bool
    {
        $user = Utilisateur::authenticate($pdo, $email, $password);
        if (!$user) return false;

        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['user'] = [
            'id' => $user['id'],
            'nom' => $user['nom'],
            'prenom' => $user['prenom'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        return true;
    }

    public static function register(PDO $pdo, string $nom, string $prenom, string $email, string $password): bool
    {
        if (Utilisateur::findByEmail($pdo, $email)) return false;
        return Utilisateur::create($pdo, $nom, $prenom, $email, $password);
    }

    public static function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        header('Location: index.php');
        exit;
    }
}