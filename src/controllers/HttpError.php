<?php
declare(strict_types=1);

/** Arrête la page et affiche l'erreur : throw new HttpError(404, 'Œuvre introuvable.'); */
final class HttpError extends RuntimeException
{
    public function __construct(int $status, string $message)
    {
        parent::__construct($message, $status);
    }
}
