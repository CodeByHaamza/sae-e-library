<?php
require_once __DIR__ . '/../models/Ressource.php';

class NouveautesController
{
    public static function index(PDO $pdo)
    {
        // 🔹 On récupère plus que 7 et on filtre les doublons côté PHP
        $sql = "
            SELECT r.id, r.titre, r.genre, r.typeRessource, r.image_url, r.date_ajout,
                   COALESCE(ROUND(AVG(e.note), 1), 0) AS moyenne
            FROM Ressource r
            LEFT JOIN Evaluation e ON e.id_ressource = r.id
            GROUP BY r.id, r.titre, r.genre, r.typeRessource, r.image_url, r.date_ajout
            ORDER BY r.date_ajout DESC, r.id DESC
            LIMIT 20
        ";

        $stmt = $pdo->query($sql);
        $all = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 🔹 Filtrage pour éviter les doublons de titre
        $seenTitles = [];
        $ressources = [];

        foreach ($all as $r) {
            $titre = trim(mb_strtolower($r['titre']));
            if (!isset($seenTitles[$titre])) {
                $seenTitles[$titre] = true;
                $r['ajoute_il_y_a'] = self::tempsDepuisAjout($r['date_ajout']);
                $ressources[] = $r;
            }
            if (count($ressources) >= 7) break;
        }

        require __DIR__ . '/../views/nouveautes.php';
    }

    private static function tempsDepuisAjout(string $dateAjout): string
    {
        $now = new DateTime();
        $ajout = new DateTime($dateAjout);
        $interval = $now->diff($ajout);

        if ($interval->y > 0) return "il y a {$interval->y} an" . ($interval->y > 1 ? "s" : "");
        if ($interval->m > 0) return "il y a {$interval->m} mois";
        if ($interval->d > 0) return "il y a {$interval->d} jour" . ($interval->d > 1 ? "s" : "");
        if ($interval->h > 0) return "il y a {$interval->h} heure" . ($interval->h > 1 ? "s" : "");
        if ($interval->i > 0) return "il y a {$interval->i} minute" . ($interval->i > 1 ? "s" : "");
        return "à l’instant";
    }
}
