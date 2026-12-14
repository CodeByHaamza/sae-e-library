<?php
// src/controllers/RessourceController.php
require_once __DIR__ . '/../models/Ressource.php';

class RessourceController
{

    
    /**
     * 🗂️ Affiche toutes les ressources ou applique les filtres avancés.
     */
    public static function index(PDO $pdo): array {
        // On vérifie si au moins un filtre a une valeur non vide
        $hasFilters = false;
        $filters = [
            'q' => $_GET['q'] ?? null,
            'type' => $_GET['type'] ?? null,
            'genre' => $_GET['genre'] ?? null,
            'note_min' => $_GET['note_min'] ?? null,
            'sort' => $_GET['sort'] ?? null,
        ];

        foreach ($filters as $val) {
            if (!empty($val)) {
                $hasFilters = true;
                break;
            }
        }

        if ($hasFilters) {
            $result = Ressource::filterAdvanced($pdo, $filters);
            return is_array($result) ? $result : [];
        }

        // Sinon, on affiche toutes les ressources
        $all = Ressource::all($pdo);
        return is_array($all) ? $all : [];
    }

    /**
     * 📘 Affiche une ressource avec ses détails complets.
     */
    public static function show(PDO $pdo, int $id): ?array {
        $sql = "
            SELECT r.*, COALESCE(ROUND(AVG(e.note),1), 0) AS moyenne
            FROM Ressource r
            LEFT JOIN Evaluation e ON e.id_ressource = r.id
            WHERE r.id = :id
            GROUP BY r.id
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);

        return $res ?: null;
    }

    /**
     * 🔎 Récupère une ressource complète via le modèle.
     */
    public static function find(PDO $pdo, int $id): ?array {
        return Ressource::find($pdo, $id);
    }

    /**
     * ✏️ Met à jour une ressource existante.
     */
    public static function update(PDO $pdo, int $id, array $data): string {
        $titre = trim($data['titre'] ?? '');
        $genre = trim($data['genre'] ?? '');
        $themes = trim($data['themes'] ?? '');
        $annee = (int)($data['anneeProduction'] ?? 0);
        $pays = trim($data['paysIntrigue'] ?? '');
        $type = $data['typeRessource'] ?? '';
        $image = trim($data['image_url'] ?? '');

        if (!$titre || !$type) {
            return "❌ Le titre et le type sont obligatoires.";
        }

        // Met à jour la table Ressource
        $sql = "UPDATE Ressource
                SET titre=:t, genre=:g, themes=:th, anneeProduction=:a,
                    paysIntrigue=:p, typeRessource=:ty, image_url=:img
                WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':t'=>$titre, ':g'=>$genre, ':th'=>$themes,
            ':a'=>$annee, ':p'=>$pays, ':ty'=>$type, ':img'=>$image, ':id'=>$id
        ]);

        // MAJ des détails spécifiques selon le type
        if ($type === 'Livre') {
            $sqlLivre = "UPDATE Livre 
                         SET auteur=:auteur, editeur=:editeur, nbrPage=:pages, isbn=:isbn 
                         WHERE id=:id";
            $stmt = $pdo->prepare($sqlLivre);
            $stmt->execute([
                ':auteur'=>$data['auteur'] ?? '',
                ':editeur'=>$data['editeur'] ?? '',
                ':pages'=>$data['nbrPage'] ?? 0,
                ':isbn'=>$data['isbn'] ?? '',
                ':id'=>$id
            ]);
        } elseif ($type === 'Film') {
            $sqlFilm = "UPDATE Film 
                        SET synopsis=:s, castingEtInfoTechnique=:c, duree=:d 
                        WHERE id=:id";
            $stmt = $pdo->prepare($sqlFilm);
            $stmt->execute([
                ':s'=>$data['synopsis'] ?? '',
                ':c'=>$data['castingEtInfoTechnique'] ?? '',
                ':d'=>$data['duree'] ?? 0,
                ':id'=>$id
            ]);
        }

        // MAJ du lien catalogue si présent
        if (!empty($data['catalogue'])) {
            $pdo->prepare("DELETE FROM CatalogueRessource WHERE id_ressource = ?")->execute([$id]);
            $pdo->prepare("INSERT INTO CatalogueRessource (id_catalogue, id_ressource, date_ajout) VALUES (?, ?, NOW())")
                ->execute([$data['catalogue'], $id]);
        }

        return "✅ Ressource mise à jour avec succès !";
    }
     /**
     * 🗑️ Supprime une ressource et toutes ses dépendances (évaluations, sélections, catalogues)
     */
    public static function delete(PDO $pdo, int $id): bool
    {
        try {
            // Supprime d’abord toutes les relations liées pour éviter les erreurs de contrainte
            $pdo->prepare("DELETE FROM Evaluation WHERE id_ressource = ?")->execute([$id]);
            $pdo->prepare("DELETE FROM SelectionRessource WHERE id_ressource = ?")->execute([$id]);
            $pdo->prepare("DELETE FROM CatalogueRessource WHERE id_ressource = ?")->execute([$id]);

            // Supprime ensuite les infos spécifiques au type
            $pdo->prepare("DELETE FROM Livre WHERE id = ?")->execute([$id]);
            $pdo->prepare("DELETE FROM Film WHERE id = ?")->execute([$id]);

            // Enfin, supprime la ressource principale
            $stmt = $pdo->prepare("DELETE FROM Ressource WHERE id = ?");
            $stmt->execute([$id]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erreur suppression ressource #$id : " . $e->getMessage());
            return false;
        }
    }
    
}
