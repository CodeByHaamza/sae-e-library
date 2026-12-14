<?php
class Commentaire
{
    /**
 * Liste les commentaires pour une ressource, avec tri dynamique.
 *
 * @param PDO $pdo
 * @param int $idRessource
 * @param string $orderType ('recent', 'top', 'low')
 */
public static function forRessource(PDO $pdo, int $idRessource, string $orderType = 'recent'): array {
    switch ($orderType) {
        case 'top':
            $order = 'c.note DESC, c.date_evaluation DESC';
            break;
        case 'low':
            $order = 'c.note ASC, c.date_evaluation DESC';
            break;
        default:
            $order = 'c.date_evaluation DESC';
    }

    $sql = "
        SELECT c.id, c.commentaire, c.note, c.date_evaluation,
               u.prenom, u.nom
        FROM Evaluation c
        JOIN Utilisateur u ON u.id = c.id_utilisateur
        WHERE c.id_ressource = :id
        ORDER BY $order
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $idRessource]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    /**
     * Ajoute ou met à jour un commentaire (1 seul par utilisateur).
     */
    public static function create(PDO $pdo, int $idRessource, int $idUser, string $texte, int $note): bool {
        $sql = "
            INSERT INTO Evaluation (id_utilisateur, id_ressource, note, commentaire, date_evaluation)
            VALUES (:user, :ress, :note, :com, NOW())
            ON DUPLICATE KEY UPDATE 
                note = VALUES(note),
                commentaire = VALUES(commentaire),
                date_evaluation = NOW()
        ";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':user' => $idUser,
            ':ress' => $idRessource,
            ':note' => $note,
            ':com'  => $texte
        ]);
    }

    /**
     * Supprime le commentaire d'un utilisateur pour une ressource donnée.
     */
    public static function delete(PDO $pdo, int $idRessource, int $idUser): bool {
        $sql = "DELETE FROM Evaluation WHERE id_utilisateur = :user AND id_ressource = :ress";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([':user' => $idUser, ':ress' => $idRessource]);
    }

        /**
     * Récupère tous les commentaires postés par un utilisateur.
     *
     * @param PDO $pdo
     * @param int $idUser
     * @return array
     */
    public static function getCommentairesByUser(PDO $pdo, int $idUser): array {
        $sql = "
            SELECT e.id AS id_evaluation,
                   e.note,
                   e.commentaire,
                   e.date_evaluation,
                   r.id AS id_ressource,
                   r.titre
            FROM Evaluation e
            JOIN Ressource r ON e.id_ressource = r.id
            WHERE e.id_utilisateur = :id
            ORDER BY e.date_evaluation DESC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $idUser]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
