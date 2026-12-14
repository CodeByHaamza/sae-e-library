<?php
// src/models/Catalogue.php

class Catalogue
{
    /** 🔹 Liste tous les catalogues avec créateur */
    public static function all(PDO $pdo): array {
        $sql = "
            SELECT 
                c.id,
                c.nom AS catalogue_nom,
                c.description,
                c.date_creation,
                u.prenom AS createur_prenom,
                u.nom AS createur_nom
            FROM Catalogue c
            JOIN Utilisateur u ON c.id_bibliothecaire = u.id
            ORDER BY c.date_creation DESC
        ";
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /** 🔹 Trouve un catalogue */
    public static function find(PDO $pdo, int $id): ?array {
        $stmt = $pdo->prepare("SELECT * FROM Catalogue WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /** ➕ Crée un catalogue */
    public static function create(PDO $pdo, string $nom, string $description, int $id_biblio): void {
        $stmt = $pdo->prepare("
            INSERT INTO Catalogue (nom, description, id_bibliothecaire, date_creation)
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->execute([$nom, $description, $id_biblio]);
    }

    /** ✏️ Met à jour */
    public static function update(PDO $pdo, int $id, string $nom, string $description): void {
        $stmt = $pdo->prepare("UPDATE Catalogue SET nom = ?, description = ? WHERE id = ?");
        $stmt->execute([$nom, $description, $id]);
    }

    /** ❌ Supprime */
    public static function delete(PDO $pdo, int $id): void {
        $pdo->prepare("DELETE FROM CatalogueRessource WHERE id_catalogue = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM Catalogue WHERE id = ?")->execute([$id]);
    }

    /** 📚 Ressources liées */
    public static function getRessources(PDO $pdo, int $id_catalogue): array {
        $sql = "
            SELECT r.id, r.titre, r.genre, r.typeRessource, r.image_url,
                   COALESCE(ROUND(AVG(e.note), 1), 0) AS moyenne
            FROM CatalogueRessource cr
            JOIN Ressource r ON cr.id_ressource = r.id
            LEFT JOIN Evaluation e ON e.id_ressource = r.id
            WHERE cr.id_catalogue = :id
            GROUP BY r.id, r.titre, r.genre, r.typeRessource, r.image_url
            ORDER BY r.titre ASC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id_catalogue]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** 🔁 Met à jour les ressources liées */
    public static function updateRessources(PDO $pdo, int $id_catalogue, array $ids_ressources): void {
        $pdo->prepare("DELETE FROM CatalogueRessource WHERE id_catalogue = ?")->execute([$id_catalogue]);
        if (!empty($ids_ressources)) {
            $stmt = $pdo->prepare("
                INSERT INTO CatalogueRessource (id_catalogue, id_ressource, date_ajout)
                VALUES (?, ?, NOW())
            ");
            foreach ($ids_ressources as $id_r) $stmt->execute([$id_catalogue, $id_r]);
        }
    }

    /** 🔄 Toggle d’une ressource */
    public static function toggleRessource(PDO $pdo, int $id_catalogue, int $id_ressource): void {
        $check = $pdo->prepare("SELECT 1 FROM CatalogueRessource WHERE id_catalogue = ? AND id_ressource = ?");
        $check->execute([$id_catalogue, $id_ressource]);
        if ($check->fetch()) {
            $pdo->prepare("DELETE FROM CatalogueRessource WHERE id_catalogue = ? AND id_ressource = ?")
                ->execute([$id_catalogue, $id_ressource]);
        } else {
            $pdo->prepare("INSERT INTO CatalogueRessource (id_catalogue, id_ressource, date_ajout) VALUES (?, ?, NOW())")
                ->execute([$id_catalogue, $id_ressource]);
        }
    }
}
