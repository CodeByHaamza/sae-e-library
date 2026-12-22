<?php
declare(strict_types=1);

abstract class Controller
{
    protected const STAFF = ['Bibliothecaire', 'Administrateur'];

    /** Relu dans la base à chaque page : un droit retiré l'est tout de suite. */
    protected ?array $user = null;

    public function __construct(protected PDO $pdo)
    {
        if (isset($_SESSION['user_id'])) {
            $this->user = Utilisateur::find($pdo, (int) $_SESSION['user_id']);
            if ($this->user === null) {
                unset($_SESSION['user_id']);
            }
        }
    }

    protected function requireLogin(): array
    {
        return $this->user ?? $this->redirect('login.php');
    }

    protected function requireRole(string ...$roles): array
    {
        $user = $this->requireLogin();
        if (!in_array($user['role'], $roles, true)) {
            throw new HttpError(403, 'Cette page est réservée à l’équipe de la médiathèque.');
        }
        return $user;
    }

    /** Vrai si un formulaire vient d'être envoyé, avec son jeton. */
    protected function submitted(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return false;
        }
        if (!csrf_verify()) {
            throw new HttpError(403, 'Ta session a expiré. Recharge la page précédente et recommence.');
        }
        return true;
    }

    /** Pour une action sans page : un simple lien ne suffit pas. */
    protected function requirePost(): void
    {
        if (!$this->submitted()) {
            header('Allow: POST');
            throw new HttpError(405, 'Cette action se fait depuis un bouton du site.');
        }
    }

    /** Le premier champ vide ou trop long, en clair, ou null si tout va bien. Une limite négative rend le champ facultatif. */
    protected function check(array $data, array $limits): ?string
    {
        foreach ($limits as $field => [$label, $limit]) {
            $length = mb_strlen((string) $data[$field]);
            if ($length === 0 && $limit > 0) {
                return "Il manque : $label.";
            }
            if ($length > abs($limit)) {
                return ucfirst($label) . ' : ' . abs($limit) . ' caractères au maximum.';
            }
        }
        return null;
    }

    protected function render(string $view, string $title, array $data = [], int $status = 200): void
    {
        $data += ['title' => $title, 'user' => $this->user, 'isStaff' => in_array($this->user['role'] ?? '', self::STAFF, true),
            'flash' => $_SESSION['flash'] ?? null, 'error' => null];
        unset($_SESSION['flash']);
        ob_start();
        self::view('includes/header', $data);
        self::view($view, $data);
        self::view('includes/footer', $data);
        http_response_code($status);
        ob_end_flush();
    }

    protected static function view(string $name, array $data): void
    {
        extract($data);
        require __DIR__ . "/../views/$name.php";
    }

    protected function redirect(string $url): never
    {
        header("Location: $url");
        exit;
    }
}
