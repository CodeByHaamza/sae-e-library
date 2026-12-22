<?php
declare(strict_types=1);

/** Un avis : une note et un texte. Un seul par personne et par œuvre. */
final class Commentaire extends Model
{
    public const SORTS = [
        'recent' => ['Les plus récents', 'c.date_evaluation DESC'],
        'top' => ['Les mieux notés', 'c.note DESC, c.date_evaluation DESC'],
        'low' => ['Les moins bien notés', 'c.note, c.date_evaluation DESC'],
    ];

    public static function forRessource(PDO $pdo, int $ressource, string $sort): array
    {
        return self::rows($pdo, '
            SELECT c.id_utilisateur, c.note, c.commentaire, c.date_evaluation, u.prenom, u.nom
            FROM Evaluation c JOIN Utilisateur u ON u.id = c.id_utilisateur
            WHERE c.id_ressource = ? ORDER BY ' . (self::SORTS[$sort] ?? self::SORTS['recent'])[1], [$ressource]);
    }

    public static function forUser(PDO $pdo, int $user): array
    {
        return self::rows($pdo, '
            SELECT c.id_ressource, c.note, c.commentaire, c.date_evaluation, r.titre
            FROM Evaluation c JOIN Ressource r ON r.id = c.id_ressource
            WHERE c.id_utilisateur = ? ORDER BY c.date_evaluation DESC', [$user]);
    }

    public static function save(PDO $pdo, int $ressource, int $user, int $note, string $text): void
    {
        self::run($pdo, '
            INSERT INTO Evaluation (id_utilisateur, id_ressource, note, commentaire, date_evaluation) VALUES (?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE note = VALUES(note), commentaire = VALUES(commentaire), date_evaluation = NOW()',
            [$user, $ressource, $note, $text]);
    }

    public static function delete(PDO $pdo, int $ressource, int $user): bool
    {
        return self::run($pdo, 'DELETE FROM Evaluation WHERE id_ressource = ? AND id_utilisateur = ?', [$ressource, $user])
            ->rowCount() > 0;
    }
}
