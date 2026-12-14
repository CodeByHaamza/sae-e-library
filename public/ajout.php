<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/config/csrf.php';
require_once __DIR__ . '/../src/controllers/AjoutController.php';

// 1️⃣ Vérifie la connexion avant toute sortie HTML
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../src/views/includes/header.php';

// 2️⃣ Vérifie les droits (Admin ou Bibliothécaire)
$role = $_SESSION['user']['role'] ?? 'Normal';
if (!in_array($role, ['Administrateur', 'Bibliothecaire'])) {
    echo "<main class='container'><p>🚫 Accès réservé aux bibliothécaires ou administrateurs.</p></main>";
    require_once __DIR__ . '/../src/views/includes/footer.php';
    exit;
}

// 3️⃣ Traitement du formulaire
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        http_response_code(403);
        $message = '⚠️ Jeton CSRF invalide.';
    } else {
        $idBiblio = $_SESSION['user']['id'];
        $message = AjoutController::add($pdo, $idBiblio, $_POST);
    }
}
?>

<main class="container">
  <h1>➕ Ajouter une ressource</h1>

  <?php if ($message): ?>
    <p style="margin:1rem 0;"><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <form method="POST" class="form ajout-form">
    <?= csrf_field() ?>
    <label>Titre :</label>
    <input type="text" name="titre" required>

    <label>Type :</label>
    <select name="typeRessource" id="typeRessource" required>
      <option value="">-- Choisir --</option>
      <option value="Livre">Livre</option>
      <option value="Film">Film</option>
    </select>

    <label>Genre :</label>
    <input type="text" name="genre" placeholder="ex : Drame, Science-fiction..." required>

    <label>Thèmes :</label>
    <input type="text" name="themes" placeholder="ex : Amitié, Guerre...">

    <label>Année de production :</label>
    <input type="number" name="anneeProduction" min="1800" max="2099">

    <label>Pays de l'intrigue :</label>
    <input type="text" name="paysIntrigue" placeholder="ex : France">

    <label>URL image :</label>
    <input type="url" name="image_url" placeholder="https://...">

    <label>Catalogue associé :</label>
    <select name="catalogue">
      <option value="">Aucun</option>
      <?php
      $cats = $pdo->query("SELECT id, nom FROM Catalogue ORDER BY nom")->fetchAll();
      foreach ($cats as $cat):
      ?>
        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
      <?php endforeach; ?>
    </select>

    <div id="livreFields" style="display:none;">
      <h3>📚 Informations Livre</h3>
      <label>Auteur :</label><input type="text" name="auteur">
      <label>Éditeur :</label><input type="text" name="editeur">
      <label>Nombre de pages :</label><input type="number" name="nbrPage">
      <label>ISBN :</label><input type="text" name="isbn">
    </div>

    <div id="filmFields" style="display:none;">
      <h3>🎬 Informations Film</h3>
      <label>Synopsis :</label><textarea name="synopsis" rows="3"></textarea>
      <label>Casting & Infos techniques :</label><textarea name="castingEtInfoTechnique" rows="3"></textarea>
      <label>Durée (min) :</label><input type="number" name="duree">
    </div>

    <button type="submit" class="btn full">Ajouter</button>
  </form>
</main>

<script>
const typeSelect = document.getElementById("typeRessource");
const livreFields = document.getElementById("livreFields");
const filmFields = document.getElementById("filmFields");

typeSelect.addEventListener("change", () => {
  livreFields.style.display = typeSelect.value === "Livre" ? "block" : "none";
  filmFields.style.display = typeSelect.value === "Film" ? "block" : "none";
});
</script>

<?php require_once __DIR__ . '/../src/views/includes/footer.php'; ?>
