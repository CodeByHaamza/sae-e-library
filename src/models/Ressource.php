<?php
class Ressource
{
    /**
     * Récupère toutes les ressources avec leur moyenne de note.
     */
    public static function all(PDO $pdo): array {
        $sql = "
            SELECT r.id, r.titre, r.genre, r.typeRessource, r.image_url,
                   COALESCE(ROUND(AVG(e.note),1), 0) AS moyenne
            FROM Ressource r
            LEFT JOIN Evaluation e ON e.id_ressource = r.id
            GROUP BY r.id, r.titre, r.genre, r.typeRessource, r.image_url
            ORDER BY r.titre ASC
        ";
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les ressources les plus populaires.
     */
    public static function getPopular(PDO $pdo, int $limit = 10): array {
        $sql = "
            SELECT r.id, r.titre, r.genre, r.typeRessource, r.image_url,
                   COALESCE(ROUND(AVG(e.note),1), 0) AS moyenne
            FROM Ressource r
            LEFT JOIN Evaluation e ON e.id_ressource = r.id
            GROUP BY r.id, r.titre, r.genre, r.typeRessource, r.image_url
            ORDER BY moyenne DESC, r.titre ASC
            LIMIT :lim
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne l’image ou un placeholder.
     */
    public static function getPosterUrl(array $r): string {
        return !empty($r['image_url'])
            ? $r['image_url']
            : '/img/poster-placeholder.png';
    }

    /**
     * Trouve une ressource complète par ID.
     */
    public static function find(PDO $pdo, int $id): ?array {
        $sql = "
            SELECT r.*, 
                   COALESCE(ROUND(AVG(e.note),1), 0) AS moyenne,
                   l.auteur, l.editeur, l.nbrPage, l.isbn,
                   f.synopsis, f.castingEtInfoTechnique, f.duree
            FROM Ressource r
            LEFT JOIN Evaluation e ON e.id_ressource = r.id
            LEFT JOIN Livre l ON l.id = r.id
            LEFT JOIN Film f ON f.id = r.id
            WHERE r.id = :id
            GROUP BY r.id
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Répartition des notes (1 à 5)
     */
    public static function getNoteStats(PDO $pdo, int $idRessource): array {
        $sql = "
            SELECT note, COUNT(*) AS total
            FROM Evaluation
            WHERE id_ressource = :id
            GROUP BY note
            ORDER BY note DESC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $idRessource]);
        $stats = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        $fullStats = [];
        for ($i = 5; $i >= 1; $i--) {
            $fullStats[$i] = $stats[$i] ?? 0;
        }
        return $fullStats;
    }

    /**
     * 🔍 Recherche AJAX (autocomplétion) - CORRIGÉE
     */
    public static function searchAjax(PDO $pdo, string $query): array {
        $query = mb_strtolower(trim($query));
        $searchTerm = "%$query%"; // On prépare le terme avec les %
        $columns = self::getExistingColumns($pdo);

        $conditions = [];
        $params = []; // Ce tableau va stocker les valeurs pour remplacer les ?

        // 1. Titre
        $conditions[] = "LOWER(titre) LIKE ?";
        $params[] = $searchTerm;

        // 2. Genre
        $conditions[] = "LOWER(genre) LIKE ?";
        $params[] = $searchTerm;

        // 3. Autres colonnes si elles existent
        if (in_array('theme', $columns)) {
            $conditions[] = "LOWER(theme) LIKE ?";
            $params[] = $searchTerm;
        }
        if (in_array('themes', $columns)) {
            $conditions[] = "LOWER(themes) LIKE ?";
            $params[] = $searchTerm;
        }
        if (in_array('auteur', $columns)) {
            $conditions[] = "LOWER(auteur) LIKE ?";
            $params[] = $searchTerm;
        }

        $sql = "
            SELECT id, titre,
                   COALESCE(image_url, '/img/poster-placeholder.png') AS image_url
            FROM Ressource
            WHERE " . implode(' OR ', $conditions) . "
            ORDER BY titre ASC
            LIMIT 10
        ";

        $stmt = $pdo->prepare($sql);
        // On passe le tableau $params qui contient exactement le bon nombre de valeurs
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    /**
     * 🏷️ Filtrage par tag (genre/thème)
     */
    public static function filterByTag(PDO $pdo, string $tag): array {
        $tag = mb_strtolower(trim($tag));
        $searchTerm = "%$tag%"; // On prépare le terme de recherche
        $columns = self::getExistingColumns($pdo);

        $conditions = [];
        $params = []; // Tableau pour stocker les valeurs

        // 1. Condition sur le genre
        $conditions[] = "LOWER(genre) LIKE ?";
        $params[] = $searchTerm;

        // 2. Condition sur 'theme' (si la colonne existe)
        if (in_array('theme', $columns)) {
            $conditions[] = "LOWER(theme) LIKE ?";
            $params[] = $searchTerm;
        }

        // 3. Condition sur 'themes' (si la colonne existe)
        if (in_array('themes', $columns)) {
            $conditions[] = "LOWER(themes) LIKE ?";
            $params[] = $searchTerm;
        }

        $sql = "
            SELECT id, titre, genre, typeRessource,
                   COALESCE(image_url, '/img/poster-placeholder.png') AS image_url,
                   (SELECT COALESCE(ROUND(AVG(note), 1), 0) FROM Evaluation WHERE id_ressource = Ressource.id) as moyenne
            FROM Ressource
            WHERE " . implode(' OR ', $conditions) . "
            ORDER BY titre ASC
        ";

        $stmt = $pdo->prepare($sql);
        
        // On donne à execute le tableau contenant exactement le bon nombre de valeurs
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Vérifie les colonnes existantes dans la table Ressource.
     */
    private static function getExistingColumns(PDO $pdo): array {
        $stmt = $pdo->query("SHOW COLUMNS FROM Ressource");
        return $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
    }

    public static function filterAdvanced(PDO $pdo, array $filters): array {
    $sql = "
        SELECT r.id, r.titre, r.genre, r.typeRessource,
               COALESCE(ROUND(AVG(e.note), 1), 0) AS moyenne,
               COALESCE(r.image_url, '/img/poster-placeholder.png') AS image_url
        FROM Ressource r
        LEFT JOIN Evaluation e ON e.id_ressource = r.id
        WHERE 1=1
    ";
    $params = [];

    // 🔍 Mot-clé
    if (!empty($filters['q'])) {
        $sql .= " AND (LOWER(r.titre) LIKE :q OR LOWER(r.genre) LIKE :q)";
        $params[':q'] = '%' . mb_strtolower($filters['q']) . '%';
    }

    // 🎬 Type
    if (!empty($filters['type']) && in_array($filters['type'], ['Film', 'Livre'])) {
        $sql .= " AND r.typeRessource = :type";
        $params[':type'] = $filters['type'];
    }

    // 🏷️ Genre
    if (!empty($filters['genre'])) {
        $sql .= " AND LOWER(r.genre) LIKE :genre";
        $params[':genre'] = '%' . mb_strtolower($filters['genre']) . '%';
    }

    // 🔢 Groupement avant HAVING
    $sql .= " GROUP BY r.id";

    // ⭐ Note minimale
    if (!empty($filters['note_min'])) {
        $sql .= " HAVING moyenne >= :note_min";
        $params[':note_min'] = (float)$filters['note_min'];
    }

    // ⚙️ Tri
    $order = "r.titre ASC";
    if (!empty($filters['sort'])) {
        switch ($filters['sort']) {
            case 'note': $order = "moyenne DESC"; break;
            case 'alpha_desc': $order = "r.titre DESC"; break;
            case 'alpha_asc': $order = "r.titre ASC"; break;
        }
    }

    $sql .= " ORDER BY $order";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
