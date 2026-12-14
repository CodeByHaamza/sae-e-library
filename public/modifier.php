<?php
session_start();
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/config/csrf.php';
require_once __DIR__ . '/../src/controllers/RessourceController.php';
require_once __DIR__ . '/../src/views/includes/header.php';

// Vérifie droits d’accès
if (empty($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Bibliothecaire', 'Administrateur'])) {
    echo "<main class='container'><p>🚫 Accès refusé.</p></main>";
    require_once __DIR__ . '/../src/views/includes/footer.php';
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$message = '';
$ressource = RessourceController::find($pdo, $id);

if (!$ressource) {
    echo "<main class='container'><p>Ressource introuvable.</p></main>";
    require_once __DIR__ . '/../src/views/includes/footer.php';
    exit;
}

// Mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        http_response_code(403);
        $message = '⚠️ Jeton CSRF invalide.';
    } else {
        $message = RessourceController::update($pdo, $id, $_POST);
    }
}
?>

<main class="container">
  <h1>✏️ Modifier la ressource</h1>
  <?php if ($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>

  <form method="POST" class="form ajout-form">
    <?= csrf_field() ?>
    <label>Titre :</label>
    <input type="text" name="titre" value="<?= htmlspecialchars($ressource['titre']) ?>" required>

    <label>Genre :</label>
    <input type="text" name="genre" value="<?= htmlspecialchars($ressource['genre']) ?>" required>

    <label>Thèmes :</label>
    <input type="text" name="themes" value="<?= htmlspecialchars($ressource['themes'] ?? '') ?>">

    <label>Année de production :</label>
    <input type="number" name="anneeProduction" min="1800" max="2099" value="<?= htmlspecialchars($ressource['anneeProduction'] ?? '') ?>">

    <label>Pays de l'intrigue :</label>
    <input type="text" name="paysIntrigue" value="<?= htmlspecialchars($ressource['paysIntrigue'] ?? '') ?>">

    <label>URL image :</label>
    <input type="url" name="image_url" value="<?= htmlspecialchars($ressource['image_url'] ?? '') ?>">

    <label>Type :</label>
    <select name="typeRessource" id="typeRessource">
      <option value="Livre" <?= $ressource['typeRessource']==='Livre'?'selected':'' ?>>Livre</option>
      <option value="Film" <?= $ressource['typeRessource']==='Film'?'selected':'' ?>>Film</option>
    </select>

    <label>Catalogue associé :</label>
    <select name="catalogue">
      <option value="">Aucun</option>
      <?php
      $cats = $pdo->query("SELECT id, nom FROM Catalogue ORDER BY nom")->fetchAll();
      foreach ($cats as $cat):
      ?>
        <option value="<?= $cat['id'] ?>" <?= (!empty($ressource['id_catalogue']) && $ressource['id_catalogue']==$cat['id'])?'selected':'' ?>>
          <?= htmlspecialchars($cat['nom']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <!-- Infos Livre -->
    <div id="livreFields" style="<?= $ressource['typeRessource']==='Livre'?'block':'none' ?>;">
      <h3>📚 Informations Livre</h3>
      <label>Auteur :</label><input type="text" name="auteur" value="<?= htmlspecialchars($ressource['auteur'] ?? '') ?>">
      <label>Éditeur :</label><input type="text" name="editeur" value="<?= htmlspecialchars($ressource['editeur'] ?? '') ?>">
      <label>Nombre de pages :</label><input type="number" name="nbrPage" value="<?= htmlspecialchars($ressource['nbrPage'] ?? '') ?>">
      <label>ISBN :</label><input type="text" name="isbn" value="<?= htmlspecialchars($ressource['isbn'] ?? '') ?>">
    </div>

    <!-- Infos Film -->
    <div id="filmFields" style="<?= $ressource['typeRessource']==='Film'?'block':'none' ?>;">
      <h3>🎬 Informations Film</h3>
      <label>Synopsis :</label><textarea name="synopsis" rows="3"><?= htmlspecialchars($ressource['synopsis'] ?? '') ?></textarea>
      <label>Casting & Infos techniques :</label><textarea name="castingEtInfoTechnique" rows="3"><?= htmlspecialchars($ressource['castingEtInfoTechnique'] ?? '') ?></textarea>
      <label>Durée (min) :</label><input type="number" name="duree" value="<?= htmlspecialchars($ressource['duree'] ?? '') ?>">
    </div>

    <button type="submit" class="btn full">💾 Enregistrer</button>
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
