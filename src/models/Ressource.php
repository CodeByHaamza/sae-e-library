<?php
declare(strict_types=1);

final class Ressource extends Model
{
    public const TYPES = ['Livre', 'Film'];
    public const BOOK_KINDS = ['Roman', 'Essai', 'Philosophie', 'Poésie', 'BD', 'Manga', 'Policier', 'Polar'];
    public const SORTS = [
        'alpha_asc' => ['De A à Z', 'r.titre'],
        'alpha_desc' => ['De Z à A', 'r.titre DESC'],
        'note' => ['Les mieux notées', 'moyenne DESC, votes DESC, r.titre'],
        'recent' => ['Les plus récentes', 'r.anneeProduction DESC, r.titre'],
    ];

    private const FIELDS = ['titre', 'genre', 'themes', 'anneeProduction', 'paysIntrigue', 'langues', 'sousTitres',
        'typeRessource', 'prix', 'image_url'];
    private const DETAILS = [
        'Livre' => ['auteur', 'editeur', 'typeLivre', 'nbrPage', 'isbn'],
        'Film' => ['synopsis', 'castingEtInfoTechnique', 'duree'],
    ];

    /** Les colonnes d'une carte. Tout ce qui affiche une liste d'œuvres part d'ici. */
    public const CARD = "
        SELECT r.id, r.titre, r.genre, r.typeRessource, r.image_url, r.date_ajout, r.anneeProduction, l.auteur,
               COALESCE(n.moyenne, 0) AS moyenne, COALESCE(n.votes, 0) AS votes
        FROM Ressource r
        LEFT JOIN Livre l ON l.id = r.id
        LEFT JOIN (SELECT id_ressource, ROUND(AVG(note), 1) AS moyenne, COUNT(*) AS votes
                   FROM Evaluation GROUP BY id_ressource) n ON n.id_ressource = r.id";

    public static function all(PDO $pdo): array
    {
        return self::rows($pdo, self::CARD . ' ORDER BY r.titre');
    }

    /** Les plus commentées. Le classement par note est dans top(). */
    public static function popular(PDO $pdo, int $limit = 12): array
    {
        return self::rows($pdo, self::CARD . ' ORDER BY votes DESC, moyenne DESC, r.titre LIMIT ' . $limit);
    }

    public static function top(PDO $pdo, int $limit = 10): array
    {
        return self::rows($pdo, self::CARD . ' ORDER BY moyenne DESC, votes DESC, r.titre LIMIT ' . $limit);
    }

    public static function latest(PDO $pdo, int $limit = 8): array
    {
        return self::rows($pdo, self::CARD . ' ORDER BY r.date_ajout DESC, r.id DESC LIMIT ' . $limit);
    }

    public static function search(PDO $pdo, string $text): array
    {
        $like = self::like($text);
        return self::rows($pdo, '
            SELECT r.id, r.titre, r.image_url, r.typeRessource, l.auteur
            FROM Ressource r LEFT JOIN Livre l ON l.id = r.id
            WHERE r.titre LIKE ? OR l.auteur LIKE ? OR r.genre LIKE ? OR r.themes LIKE ?
            ORDER BY r.titre LIKE ? DESC, r.titre LIMIT 8', [$like, $like, $like, $like, $like]);
    }

    /** Les œuvres qui portent exactement cette étiquette, en genre ou en thème. */
    public static function withTag(PDO $pdo, string $tag): array
    {
        return self::rows($pdo, self::CARD . "
            WHERE FIND_IN_SET(?, REPLACE(r.genre, ', ', ',')) OR FIND_IN_SET(?, REPLACE(r.themes, ', ', ','))
            ORDER BY r.titre", [$tag, $tag]);
    }

    /** Chaque filtre vide est ignoré ; les autres se cumulent. */
    public static function filter(PDO $pdo, array $filters): array
    {
        $where = $params = [];
        $add = static function (string $condition, mixed ...$values) use (&$where, &$params): void {
            $where[] = "($condition)";
            array_push($params, ...$values);
        };

        if ($filters['q'] !== '') {
            $like = self::like($filters['q']);
            $add('r.titre LIKE ? OR l.auteur LIKE ? OR r.genre LIKE ? OR r.themes LIKE ?', $like, $like, $like, $like);
        }
        if (in_array($filters['type'], self::TYPES, true)) {
            $add('r.typeRessource = ?', $filters['type']);
        }
        foreach (['genre' => 'r.genre', 'theme' => 'r.themes'] as $key => $column) {
            if ($filters[$key] !== '') {
                $add("$column LIKE ?", self::like($filters[$key]));
            }
        }
        foreach (['annee_min' => 'r.anneeProduction >= ?', 'annee_max' => 'r.anneeProduction <= ?',
            'note_min' => 'COALESCE(n.moyenne, 0) >= ?'] as $key => $condition) {
            if (is_numeric($filters[$key])) {
                $add($condition, $filters[$key]);
            }
        }

        $order = self::SORTS[$filters['sort']][1] ?? self::SORTS['alpha_asc'][1];
        return self::rows($pdo, self::CARD . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY $order", $params);
    }

    public static function find(PDO $pdo, int $id): ?array
    {
        return self::row($pdo, '
            SELECT r.*, l.auteur, l.editeur, l.typeLivre, l.nbrPage, l.isbn, f.synopsis, f.castingEtInfoTechnique, f.duree,
                   (SELECT ROUND(AVG(note), 1) FROM Evaluation WHERE id_ressource = r.id) AS moyenne
            FROM Ressource r
            LEFT JOIN Livre l ON l.id = r.id
            LEFT JOIN Film f ON f.id = r.id
            WHERE r.id = ?', [$id]);
    }

    /** Nombre de votes pour chaque note, de 5 à 1. */
    public static function votes(PDO $pdo, int $id): array
    {
        $votes = self::run($pdo, 'SELECT note, COUNT(*) FROM Evaluation WHERE id_ressource = ? GROUP BY note', [$id])
            ->fetchAll(PDO::FETCH_KEY_PAIR);
        return array_replace([5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0], $votes);
    }

    /** L'œuvre d'avant et celle d'après, dans l'ordre des identifiants. */
    public static function neighbours(PDO $pdo, int $id): array
    {
        return [
            'previous' => self::row($pdo, 'SELECT id, titre FROM Ressource WHERE id < ? ORDER BY id DESC LIMIT 1', [$id]),
            'next' => self::row($pdo, 'SELECT id, titre FROM Ressource WHERE id > ? ORDER BY id LIMIT 1', [$id]),
        ];
    }

    public static function catalogueIds(PDO $pdo, int $id): array
    {
        return self::run($pdo, 'SELECT id_catalogue FROM CatalogueRessource WHERE id_ressource = ?', [$id])
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Crée l'œuvre, ou la met à jour si $id est donné. Rend son identifiant. */
    public static function save(PDO $pdo, ?int $id, array $data, array $catalogues, int $author): int
    {
        return self::transaction($pdo, static function () use ($pdo, $id, $data, $catalogues, $author): int {
            $values = array_map(static fn(string $field) => $data[$field], self::FIELDS);
            $set = implode(' = ?, ', self::FIELDS) . ' = ?';
            if ($id === null) {
                self::run($pdo, "INSERT INTO Ressource SET $set, id_bibliothecaire = ?", [...$values, $author]);
                $id = (int) $pdo->lastInsertId();
            } else {
                self::run($pdo, "UPDATE Ressource SET $set WHERE id = ?", [...$values, $id]);
            }

            // Un livre peut devenir un film : la fiche de l'autre type s'en va.
            foreach (self::DETAILS as $type => $fields) {
                if ($type !== $data['typeRessource']) {
                    self::run($pdo, "DELETE FROM $type WHERE id = ?", [$id]);
                    continue;
                }
                $values = array_map(static fn(string $field) => $data[$field], $fields);
                $set = implode(' = ?, ', $fields) . ' = ?';
                // Pas de ON DUPLICATE KEY : avec un ISBN déjà pris, il écraserait la fiche de l'autre livre.
                $exists = self::row($pdo, "SELECT id FROM $type WHERE id = ?", [$id]) !== null;
                self::run($pdo, $exists ? "UPDATE $type SET $set WHERE id = ?" : "INSERT INTO $type SET $set, id = ?", [...$values, $id]);
            }

            self::run($pdo, 'DELETE FROM CatalogueRessource WHERE id_ressource = ?', [$id]);
            foreach ($catalogues as $catalogue) {
                self::run($pdo, 'INSERT INTO CatalogueRessource (id_catalogue, id_ressource) SELECT id, ? FROM Catalogue WHERE id = ?',
                    [$id, $catalogue]);
            }
            return $id;
        });
    }

    /** Les avis, la fiche et les rayons suivent, par les clés étrangères. */
    public static function delete(PDO $pdo, int $id): bool
    {
        return self::run($pdo, 'DELETE FROM Ressource WHERE id = ?', [$id])->rowCount() > 0;
    }

    /** « % » et « _ » tapés dans la recherche restent de simples caractères. */
    private static function like(string $text): string
    {
        return '%' . addcslashes($text, '%_\\') . '%';
    }
}
