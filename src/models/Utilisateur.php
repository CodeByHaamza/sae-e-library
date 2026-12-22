<?php
declare(strict_types=1);

final class Utilisateur extends Model
{
    /** Du moins au plus de droits. */
    public const ROLES = ['Normal', 'Bibliothecaire', 'Administrateur'];
    public const LABELS = ['Normal' => 'Lecteur', 'Bibliothecaire' => 'Bibliothécaire', 'Administrateur' => 'Administrateur'];

    public static function all(PDO $pdo): array
    {
        return self::rows($pdo, '
            SELECT u.id, u.nom, u.prenom, u.role, u.est_mute, u.raison_mute,
                   (SELECT COUNT(*) FROM Evaluation WHERE id_utilisateur = u.id) AS avis
            FROM Utilisateur u ORDER BY FIELD(u.role, "Administrateur", "Bibliothecaire", "Normal"), u.nom, u.prenom');
    }

    public static function find(PDO $pdo, int $id): ?array
    {
        return self::row($pdo, '
            SELECT id, nom, prenom, email, role, date_inscription, est_mute, raison_mute, image_profil
            FROM Utilisateur WHERE id = ?', [$id]);
    }

    public static function authenticate(PDO $pdo, string $email, string $password): ?array
    {
        $user = self::row($pdo, 'SELECT id, role, mdp FROM Utilisateur WHERE email = ?', [$email]);
        return $user !== null && password_verify($password, $user['mdp']) ? $user : null;
    }

    /** Rend l'identifiant du nouveau compte. L'unicité de l'e-mail est vérifiée par la base. */
    public static function create(PDO $pdo, string $lastName, string $firstName, string $email, string $password): int
    {
        self::run($pdo, 'INSERT INTO Utilisateur (nom, prenom, email, mdp) VALUES (?, ?, ?, ?)',
            [$lastName, $firstName, $email, password_hash($password, PASSWORD_BCRYPT)]);
        return (int) $pdo->lastInsertId();
    }

    public static function setRole(PDO $pdo, int $id, string $role): void
    {
        self::run($pdo, 'UPDATE Utilisateur SET role = ? WHERE id = ?', [$role, $id]);
    }

    /** Sans raison, le compte peut de nouveau écrire. */
    public static function setMute(PDO $pdo, int $id, ?string $reason): void
    {
        self::run($pdo, 'UPDATE Utilisateur SET est_mute = ?, raison_mute = ? WHERE id = ?', [(int) ($reason !== null), $reason, $id]);
    }

    public static function setAvatar(PDO $pdo, int $id, ?string $file): void
    {
        self::run($pdo, 'UPDATE Utilisateur SET image_profil = ? WHERE id = ?', [$file, $id]);
    }

    public static function delete(PDO $pdo, int $id): void
    {
        self::run($pdo, 'DELETE FROM Utilisateur WHERE id = ?', [$id]);
    }
}
