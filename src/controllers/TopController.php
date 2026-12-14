<?php
require_once __DIR__ . '/../models/Ressource.php';

class TopController
{
    public static function index(PDO $pdo)
    {
        // 🔹 Classement par moyenne des notes (avec alias cohérent)
        $sql = "
            SELECT 
                r.id, r.titre, r.genre, r.typeRessource, r.image_url,
                COALESCE(ROUND(AVG(e.note), 1), 0) AS moyenne,
                COUNT(e.id) AS nb_eval
            FROM Ressource r
            LEFT JOIN Evaluation e ON r.id = e.id_ressource
            GROUP BY r.id, r.titre, r.genre, r.typeRessource, r.image_url
            ORDER BY moyenne DESC, nb_eval DESC, r.titre ASC
            LIMIT 10
        ";

        $stmt = $pdo->query($sql);
        $ressources = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../views/top.php';
    }
}
