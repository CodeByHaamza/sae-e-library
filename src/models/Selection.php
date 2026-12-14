<?php
// src/models/Selection.php

class Selection
{
    /**
     * 🔹 Récupère toutes les sélections existantes
     */
    public static function all(PDO $pdo): array {
        $sql = "
            SELECT 
                s.id,
                s.nom AS selection_nom,
                s.description,
                s.date_creation,
                u.prenom AS createur_prenom,
                u.nom AS createur_nom
            FROM Selection s
            JOIN Utilisateur u ON s.id_bibliothecaire = u.id
            ORDER BY s.date_creation DESC
        ";
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * 🔹 Récupère les ressources liées à une sélection
     */
    public static function getRessources(PDO $pdo, int $selectionId): array {
        $sql = "
            SELECT r.id, r.titre, r.genre, r.typeRessource, r.image_url,
                   COALESCE(ROUND(AVG(e.note), 1), 0) AS moyenne
            FROM SelectionRessource sr
            JOIN Ressource r ON sr.id_ressource = r.id
            LEFT JOIN Evaluation e ON e.id_ressource = r.id
            WHERE sr.id_selection = :id
            GROUP BY r.id, r.titre, r.genre, r.typeRessource, r.image_url
            ORDER BY r.titre ASC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $selectionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * 🔹 Crée une nouvelle sélection
     */
    public static function create(PDO $pdo, string $nom, string $description, int $id_biblio): void {
        $sql = "
            INSERT INTO Selection (nom, description, id_bibliothecaire, date_creation)
            VALUES (:nom, :description, :id_biblio, NOW())
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':description' => $description,
            ':id_biblio' => $id_biblio
        ]);
    }

    /**
     * 🔹 Met à jour le nom et la description d’une sélection
     */
    public static function update(PDO $pdo, int $id, string $nom, string $description): void {
        $sql = "UPDATE Selection SET nom = :nom, description = :description WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':description' => $description,
            ':id' => $id
        ]);
    }

    /**
     * 🔹 Trouve une sélection par son ID
     */
    public static function find(PDO $pdo, int $id): ?array {
        $sql = "SELECT * FROM Selection WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ?: null;
    }

    /**
     * 🔹 Ajoute ou retire une ressource d'une sélection
     */
    public static function toggleRessource(PDO $pdo, int $id_selection, int $id_ressource): void {
        $check = $pdo->prepare("SELECT 1 FROM SelectionRessource WHERE id_selection = ? AND id_ressource = ?");
        $check->execute([$id_selection, $id_ressource]);

        if ($check->fetch()) {
            $sql = "DELETE FROM SelectionRessource WHERE id_selection = ? AND id_ressource = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_selection, $id_ressource]);
        } else {
            $sql = "INSERT INTO SelectionRessource (id_selection, id_ressource, date_ajout)
                    VALUES (?, ?, NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_selection, $id_ressource]);
        }
    }

    /**
     * 🔹 Met à jour toutes les ressources associées à une sélection
     */
    public static function updateRessources(PDO $pdo, int $id_selection, array $ids_ressources): void {
        $pdo->prepare("DELETE FROM SelectionRessource WHERE id_selection = ?")->execute([$id_selection]);

        $stmt = $pdo->prepare("INSERT INTO SelectionRessource (id_selection, id_ressource, date_ajout)
                               VALUES (?, ?, NOW())");
        foreach ($ids_ressources as $id_r) {
            $stmt->execute([$id_selection, $id_r]);
        }
    }
}
