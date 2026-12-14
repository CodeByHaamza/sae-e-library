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
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nom && $prenom && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6) {
            if (AuthController::register($pdo, $nom, $prenom, $email, $password)) {
                AuthController::login($pdo, $email, $password);
                header('Location: index.php');
                exit;
            }
            $err = '⚠️ Email déjà utilisé ou erreur interne.';
        } else {
            $err = '❌ Remplis tous les champs correctement (mot de passe ≥ 6 caractères).';
        }
    }
}

require_once __DIR__ . '/../src/views/includes/header.php';
?>
<main class="container auth">
  <div class="card auth-card">
    <h1>📝 Inscription</h1>
    <?php if ($err): ?><p class="alert error"><?= htmlspecialchars($err) ?></p><?php endif; ?>
    <form method="post" class="form">
      <?= csrf_field() ?>
      <label>Nom</label>
      <input type="text" name="nom" required>
      <label>Prénom</label>
      <input type="text" name="prenom" required>
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Mot de passe</label>
      <input type="password" name="password" required>
      <button type="submit" class="btn full">Créer un compte</button>
    </form>
    <p class="muted">Déjà inscrit ? <a href="login.php">Se connecter</a></p>
  </div>
</main>
<?php require_once __DIR__ . '/../src/views/includes/footer.php'; ?>
