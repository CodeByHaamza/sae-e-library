<?php
session_start();
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/controllers/AuthController.php';
require_once __DIR__ . '/../src/views/includes/header.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nom && $prenom && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6) {
        if (AuthController::register($pdo, $nom, $prenom, $email, $password)) {
            // ✅ Connecte automatiquement après inscription
            AuthController::login($pdo, $email, $password);
            header('Location: index.php');
            exit;
        } else {
            $err = "⚠️ Email déjà utilisé ou erreur interne.";
        }
    } else {
        $err = "❌ Remplis tous les champs correctement (mot de passe ≥ 6 caractères).";
    }
}
?>
<main class="container auth">
  <div class="card auth-card">
    <h1>📝 Inscription</h1>
    <?php if ($err): ?><p class="alert error"><?= htmlspecialchars($err) ?></p><?php endif; ?>
    <form method="post" class="form">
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
