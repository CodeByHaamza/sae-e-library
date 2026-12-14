<?php
class Utilisateur
{
    public static function authenticate(PDO $pdo, string $email, string $password): ?array {
        $stmt = $pdo->prepare("SELECT * FROM Utilisateur WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['mdp'])) {
            return $user;
        }
        return null;
    }

    public static function create(PDO $pdo, string $nom, string $prenom, string $email, string $password): bool {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO Utilisateur (nom, prenom, email, mdp, role)
                VALUES (:nom, :prenom, :email, :mdp, 'Normal')";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':nom' => $nom, ':prenom' => $prenom, ':email' => $email, ':mdp' => $hash
        ]);
    }

    public static function findByEmail(PDO $pdo, string $email): ?array {
        $stmt = $pdo->prepare("SELECT * FROM Utilisateur WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }
}
