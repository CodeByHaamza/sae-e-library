<?php
require_once __DIR__ . '/../models/Ressource.php';

class AjoutController
{
    public static function add(PDO $pdo, int $idBiblio, array $data): string
    {
        $titre = trim($data['titre']);
        $type = $data['typeRessource'];
        $genre = $data['genre'];
        $themes = $data['themes'];
        $annee = (int)$data['anneeProduction'];
        $pays = $data['paysIntrigue'];
        $image = trim($data['image_url']);

        if (empty($titre) || empty($type)) {
            return "❌ Le titre et le type sont obligatoires.";
        }

        // Insertion dans Ressource
        $sql = "INSERT INTO Ressource (titre, genre, themes, anneeProduction, paysIntrigue, typeRessource, id_bibliothecaire, image_url, date_ajout)
                VALUES (:titre, :genre, :themes, :annee, :pays, :typeRessource, :biblio, :img, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre' => $titre,
            ':genre' => $genre,
            ':themes' => $themes,
            ':annee' => $annee,
            ':pays' => $pays,
            ':typeRessource' => $type,
            ':biblio' => $idBiblio,
            ':img' => $image
        ]);

        $ressourceId = $pdo->lastInsertId();

        // Détails spécifiques
        if ($type === 'Livre') {
            $sql = "INSERT INTO Livre (id, auteur, editeur, nbrPage, isbn)
                    VALUES (:id, :auteur, :editeur, :pages, :isbn)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id' => $ressourceId,
                ':auteur' => $data['auteur'] ?? '',
                ':editeur' => $data['editeur'] ?? '',
                ':pages' => $data['nbrPage'] ?? 0,
                ':isbn' => $data['isbn'] ?? ''
            ]);
        } else {
            $sql = "INSERT INTO Film (id, synopsis, castingEtInfoTechnique, duree)
                    VALUES (:id, :synopsis, :casting, :duree)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id' => $ressourceId,
                ':synopsis' => $data['synopsis'] ?? '',
                ':casting' => $data['castingEtInfoTechnique'] ?? '',
                ':duree' => $data['duree'] ?? 0
            ]);
        }

        // Ajout au Catalogue
        if (!empty($data['catalogue'])) {
            $sql = "INSERT INTO CatalogueRessource (id_catalogue, id_ressource, date_ajout)
                    VALUES (:cat, :res, NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':cat' => $data['catalogue'],
                ':res' => $ressourceId
            ]);
        }

        return "✅ Ressource ajoutée avec succès !";
    }
}
