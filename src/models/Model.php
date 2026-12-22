<?php
declare(strict_types=1);

abstract class Model
{
    protected static function run(PDO $pdo, string $sql, array $params = []): PDOStatement
    {
        $statement = $pdo->prepare($sql);
        $statement->execute($params);
        return $statement;
    }

    protected static function row(PDO $pdo, string $sql, array $params = []): ?array
    {
        return self::run($pdo, $sql, $params)->fetch() ?: null;
    }

    protected static function rows(PDO $pdo, string $sql, array $params = []): array
    {
        return self::run($pdo, $sql, $params)->fetchAll();
    }

    /** Écrit tout, ou rien si une étape échoue. */
    protected static function transaction(PDO $pdo, callable $work): mixed
    {
        $pdo->beginTransaction();
        try {
            $result = $work();
            $pdo->commit();
            return $result;
        } catch (Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }
    }

    /** Vrai si la base a refusé une valeur qui devait être unique. */
    public static function isDuplicate(PDOException $error): bool
    {
        return ($error->errorInfo[1] ?? 0) === 1062;
    }
}
