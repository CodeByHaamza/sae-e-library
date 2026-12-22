<?php
declare(strict_types=1);

final class ProfileController extends Controller
{
    private const FOLDER = __DIR__ . '/../../public/uploads/avatars/';
    private const MAX_SIZE = 2_000_000;
    private const EXTENSIONS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function show(): void
    {
        $user = $this->requireLogin();
        if ($this->submitted()) {
            $error = isset($_POST['delete_avatar']) ? $this->replaceAvatar(null) : $this->upload();
            flash($error === null ? 'success' : 'error', $error ?? 'Photo mise à jour.');
            $this->redirect('profile.php');
        }
        $this->render('profile', 'Mon profil', ['reviews' => Commentaire::forUser($this->pdo, (int) $user['id'])]);
    }

    public static function removeAvatarFile(?string $file): void
    {
        if ($file !== null && is_file(self::FOLDER . basename($file))) {
            unlink(self::FOLDER . basename($file));
        }
    }

    /** Le type vient du contenu du fichier, jamais du nom choisi par la personne. */
    private function upload(): ?string
    {
        $file = $_FILES['avatar'] ?? null;
        if (!is_string($file['tmp_name'] ?? null) || $file['error'] !== UPLOAD_ERR_OK) {
            return 'La photo n’est pas arrivée. Elle doit peser moins de 2 Mo.';
        }
        $extension = self::EXTENSIONS[(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'])] ?? null;
        if ($extension === null || $file['size'] > self::MAX_SIZE) {
            return 'La photo doit être en JPG, PNG ou WebP, et peser moins de 2 Mo.';
        }
        if (!is_dir(self::FOLDER)) {
            mkdir(self::FOLDER, 0755, true);
        }
        $name = 'avatar_' . $this->user['id'] . '_' . bin2hex(random_bytes(6)) . ".$extension";
        if (!move_uploaded_file($file['tmp_name'], self::FOLDER . $name)) {
            return 'La photo n’a pas pu être enregistrée.';
        }
        return $this->replaceAvatar($name);
    }

    private function replaceAvatar(?string $name): ?string
    {
        Utilisateur::setAvatar($this->pdo, (int) $this->user['id'], $name);
        self::removeAvatarFile($this->user['image_profil']);
        return null;
    }
}
