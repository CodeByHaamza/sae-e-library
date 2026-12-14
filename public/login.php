<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/config/csrf.php';
require_once __DIR__ . '/../src/controllers/AuthController.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        http_response_code(403);
        $err = '⚠️ Session expirée ou jeton CSRF invalide. Rechargez la page.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (filter_var($email, FILTER_VALIDATE_EMAIL) && $password !== '') {
            if (AuthController::login($pdo, $email, $password)) {
                $role = $_SESSION['user']['role'] ?? 'Normal';
                if ($role === 'Administrateur' || $role === 'Bibliothecaire') {
                    header('Location: gestion.php');
                } else {
                    header('Location: profile.php');
                }
                exit;
            }
            $err = '❌ Identifiants incorrects.';
        } else {
            $err = '⚠️ Email ou mot de passe invalide.';
        }
    }
}

require_once __DIR__ . '/../src/views/includes/header.php';
?>
<main class="container auth">
  <div class="card auth-card">
    <h1>🔐 Connexion</h1>
    <?php if ($err): ?><p class="alert error"><?= htmlspecialchars($err) ?></p><?php endif; ?>
    <form method="post" class="form">
      <?= csrf_field() ?>
      <label>Email</label>
      <input type="email" name="email" required autocomplete="email">

      <label>Mot de passe</label>
      <input type="password" name="password" required autocomplete="current-password">

      <button type="submit" class="btn full">Se connecter</button>
    </form>
    <p class="muted">Pas encore de compte ? <a href="register.php">Inscription</a></p>
  </div>
</main>
<?php require_once __DIR__ . '/../src/views/includes/footer.php'; ?>
