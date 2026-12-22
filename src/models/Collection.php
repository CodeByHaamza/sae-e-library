<?php
declare(strict_types=1);

/** Un rayon d'œuvres rangées à la main. Catalogue et Selection ne diffèrent que par leurs tables. */
abstract class Collection extends Model
{
    protected const TABLE = '';
    protected const LINKS = '';
    protected const KEY = '';

    /** Un rayon reste visible même si son auteur n'a plus de compte. */
    public static function all(PDO $pdo): array
    {
        return self::rows($pdo, "
            SELECT c.id, c.nom, c.description, c.date_creation, CONCAT(u.prenom, ' ', u.nom) AS auteur,
                   (SELECT COUNT(*) FROM " . static::LINKS . ' WHERE ' . static::KEY . ' = c.id) AS taille
            FROM ' . static::TABLE . ' c LEFT JOIN Utilisateur u ON u.id = c.id_bibliothecaire
            ORDER BY c.date_creation DESC, c.id DESC');
    }

    /** Tous les rayons, avec leurs œuvres. */
    public static function withRessources(PDO $pdo): array
    {
        $links = [];
        foreach (self::rows($pdo, 'SELECT ' . static::KEY . ' AS rayon, id_ressource FROM ' . static::LINKS) as $link) {
            $links[$link['rayon']][$link['id_ressource']] = true;
        }
        $ressources = Ressource::all($pdo);
        return array_map(static fn(array $collection) => $collection + ['ressources' => array_filter(
            $ressources, static fn(array $r) => isset($links[$collection['id']][$r['id']]))], static::all($pdo));
    }

    public static function find(PDO $pdo, int $id): ?array
    {
        return self::row($pdo, 'SELECT * FROM ' . static::TABLE . ' WHERE id = ?', [$id]);
    }

    public static function ressourceIds(PDO $pdo, int $id): array
    {
        return self::run($pdo, 'SELECT id_ressource FROM ' . static::LINKS . ' WHERE ' . static::KEY . ' = ?', [$id])
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function create(PDO $pdo, string $name, string $description, int $author): int
    {
        self::run($pdo, 'INSERT INTO ' . static::TABLE . ' (nom, description, id_bibliothecaire) VALUES (?, ?, ?)',
            [$name, $description, $author]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(PDO $pdo, int $id, string $name, string $description, array $ressources): void
    {
        self::transaction($pdo, static function () use ($pdo, $id, $name, $description, $ressources): void {
            self::run($pdo, 'UPDATE ' . static::TABLE . ' SET nom = ?, description = ? WHERE id = ?', [$name, $description, $id]);
            self::run($pdo, 'DELETE FROM ' . static::LINKS . ' WHERE ' . static::KEY . ' = ?', [$id]);
            foreach ($ressources as $ressource) {
                self::run($pdo, 'INSERT INTO ' . static::LINKS . ' (' . static::KEY . ', id_ressource)
                    SELECT ?, id FROM Ressource WHERE id = ?', [$id, $ressource]);
            }
        });
    }

    public static function delete(PDO $pdo, int $id): bool
    {
        return self::run($pdo, 'DELETE FROM ' . static::TABLE . ' WHERE id = ?', [$id])->rowCount() > 0;
    }
}
