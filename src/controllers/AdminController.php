<?php
declare(strict_types=1);

final class AdminController extends Controller
{
    public function handle(): void
    {
        $admin = $this->requireRole('Administrateur');
        if ($this->submitted()) {
            $this->act($admin, query('action'), $this->target((int) posted('id')));
            $this->redirect('admin.php');
        }
        match (query('action')) {
            '' => $this->render('admin', 'Comptes', ['users' => Utilisateur::all($this->pdo)]),
            'details' => $this->details(),
            'mute' => $this->render('mute_form', 'Suspendre un compte', ['target' => $this->target((int) query('id'))]),
            default => throw new HttpError(405, 'Cette action se fait depuis un bouton du site.'),
        };
    }

    private function details(): void
    {
        $target = $this->target((int) query('id'));
        $reviews = Commentaire::forUser($this->pdo, (int) $target['id']);
        $this->render('admin_details', $target['prenom'] . ' ' . $target['nom'], compact('target', 'reviews'));
    }

    private function act(array $admin, string $action, array $target): void
    {
        $id = (int) $target['id'];
        // Sans cette règle, le dernier administrateur pourrait fermer la porte derrière lui.
        if ($id === (int) $admin['id']) {
            flash('error', 'Tu ne peux pas agir sur ton propre compte.');
            return;
        }
        match ($action) {
            'promote' => $this->move($target, 1),
            'demote' => $this->move($target, -1),
            'mute' => Utilisateur::setMute($this->pdo, $id, $this->reason()),
            'unmute' => Utilisateur::setMute($this->pdo, $id, null),
            'delete' => $this->delete($target),
            default => throw new HttpError(404, 'Action inconnue.'),
        };
        flash('success', $target['prenom'] . ' ' . $target['nom'] . ' : ' . [
            'promote' => 'droits augmentés.', 'demote' => 'droits réduits.', 'mute' => 'compte suspendu.',
            'unmute' => 'compte rétabli.', 'delete' => 'compte supprimé.',
        ][$action]);
    }

    private function move(array $target, int $step): void
    {
        $rank = array_search($target['role'], Utilisateur::ROLES, true) + $step;
        if (isset(Utilisateur::ROLES[$rank])) {
            Utilisateur::setRole($this->pdo, (int) $target['id'], Utilisateur::ROLES[$rank]);
        }
    }

    private function reason(): string
    {
        $reason = posted('raison');
        $error = $this->check(['raison' => $reason], ['raison' => ['raison', 255]]);
        return $error === null ? $reason : throw new HttpError(422, $error);
    }

    private function delete(array $target): void
    {
        Utilisateur::delete($this->pdo, (int) $target['id']);
        ProfileController::removeAvatarFile($target['image_profil']);
    }

    private function target(int $id): array
    {
        return Utilisateur::find($this->pdo, $id) ?? throw new HttpError(404, 'Ce compte n’existe pas.');
    }
}
