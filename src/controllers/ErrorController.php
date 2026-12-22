<?php
declare(strict_types=1);

final class ErrorController extends Controller
{
    public function show(int $status, string $message): void
    {
        $this->render('error', "Erreur $status", compact('status', 'message'), $status);
    }
}
