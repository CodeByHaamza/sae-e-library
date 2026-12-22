<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    public function login(): void
    {
        $error = null;
        if ($this->submitted()) {
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            $user = Utilisateur::authenticate($this->pdo, posted('email'), $password);
            if ($user !== null) {
                $this->open((int) $user['id']);
                $this->redirect(in_array($user['role'], self::STAFF, true) ? 'gestion.php' : 'profile.php');
            }
            $error = 'E-mail ou mot de passe incorrect.';
        }
        $this->render('login', 'Connexion', compact('error'), $error ? 422 : 200);
    }

    public function register(): void
    {
        $error = null;
        if ($this->submitted()) {
            $error = $this->createAccount();
        }
        $this->render('register', 'Inscription', compact('error'), $error ? 422 : 200);
    }

    public function logout(): void
    {
        $this->requirePost();
        session_destroy();
        $this->redirect('index.php');
    }

    /** Rend ce qui ne va pas, ou ouvre la session du nouveau compte. */
    private function createAccount(): string
    {
        $data = ['nom' => posted('nom'), 'prenom' => posted('prenom'), 'email' => posted('email')];
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $error = $this->check($data, ['nom' => ['nom', 100], 'prenom' => ['prénom', 100], 'email' => ['e-mail', 150]]);
        if ($error !== null) {
            return $error;
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Cet e-mail n’est pas valide.';
        }
        // bcrypt ignore tout ce qui dépasse 72 octets.
        if (mb_strlen($password) < 6 || strlen($password) > 72) {
            return 'Le mot de passe doit faire entre 6 et 72 caractères.';
        }
        try {
            $id = Utilisateur::create($this->pdo, $data['nom'], $data['prenom'], $data['email'], $password);
        } catch (PDOException $problem) {
            return Model::isDuplicate($problem) ? 'Un compte existe déjà avec cet e-mail.' : throw $problem;
        }
        $this->open($id);
        $this->redirect('index.php');
    }

    /** Un nouvel identifiant de session, pour qu'un identifiant posé avant la connexion ne serve à rien. */
    private function open(int $id): void
    {
        session_regenerate_id(true);
        $_SESSION = ['user_id' => $id];
    }
}
