<h1>📚 Toutes les Ressources</h1>

<!-- 🔘 Bouton pour ouvrir le menu de filtres -->
<button id="open-filters" class="btn primary" style="margin-bottom:1rem;">
  🎛️ Filtres avancés
</button>

<!-- 🧮 Compteur -->
<p id="results-count" style="text-align:center; margin-bottom:1rem;">
  <?= isset($resources) ? count($resources) : 0 ?>
  ressource<?= (count($resources ?? []) > 1) ? 's' : '' ?>
  trouvée<?= (count($resources ?? []) > 1) ? 's' : '' ?>.
</p>

<!-- 🔍 Résultats -->
<div id="results">
  <?php if (empty($resources)): ?>
    <p style="text-align:center;margin-top:2rem;">Aucune ressource trouvée 😢</p>
  <?php else: ?>
    <div class="ressources-grid">
      <?php foreach ($resources as $r): ?>
        <?php $poster = Ressource::getPosterUrl($r); ?>
        <article class="card">
          <div class="card-media">
            <a href="details.php?id=<?= (int)$r['id'] ?>">
              <img src="<?= htmlspecialchars($poster) ?>" alt="Affiche <?= htmlspecialchars($r['titre']) ?>">
            </a>
          </div>
          <div class="card-body">
            <h3><?= htmlspecialchars($r['titre']) ?></h3>
            <p><strong>Genre :</strong> <?= htmlspecialchars($r['genre']) ?></p>
            <p><strong>Type :</strong> <?= htmlspecialchars($r['typeRessource']) ?></p>
<?php
  $note = $r['moyenne'] ?? null;
  if ($note !== null && $note > 0) {
      echo "<p>⭐ " . htmlspecialchars($note) . "/5</p>";
  } else {
      echo "<p>⭐ -/5</p>";
  }
?>
            <a href="details.php?id=<?= (int)$r['id'] ?>" class="btn small">Voir</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<!-- 🎚️ Fenêtre de filtres -->
<div id="filters-modal" class="filters-modal hidden">
  <div class="filters-content">
    <h2>🎛️ Filtres avancés</h2>

    <form id="filter-form">
      <label>🔍 Recherche :</label>
      <input type="text" name="q" placeholder="Titre, genre, mot-clé" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">

      <label>🎬 Type :</label>
      <div class="radio-group">
        <label><input type="radio" name="type" value="" <?= empty($_GET['type']) ? 'checked' : '' ?>> Tous</label>
        <label><input type="radio" name="type" value="Film" <?= (($_GET['type'] ?? '') === 'Film') ? 'checked' : '' ?>> Film</label>
        <label><input type="radio" name="type" value="Livre" <?= (($_GET['type'] ?? '') === 'Livre') ? 'checked' : '' ?>> Livre</label>
      </div>

      <label>🏷️ Genre :</label>
      <input type="text" name="genre" placeholder="ex: Action, Drame..." value="<?= htmlspecialchars($_GET['genre'] ?? '') ?>">

      <label>⭐ Note minimale :</label>
      <?php $noteMin = $_GET['note_min'] ?? '1'; ?>
      <input type="range" name="note_min" min="1" max="5" step="0.5" value="<?= htmlspecialchars($noteMin) ?>" id="note-range">
      <span id="note-value"><?= htmlspecialchars($noteMin) ?></span>

      <label>⚙️ Tri :</label>
      <?php $sort = $_GET['sort'] ?? ''; ?>
      <select name="sort">
        <option value="" <?= $sort === '' ? 'selected' : '' ?>>Aucun</option>
        <option value="note" <?= $sort === 'note' ? 'selected' : '' ?>>Meilleure note</option>
        <option value="alpha_asc" <?= $sort === 'alpha_asc' ? 'selected' : '' ?>>A → Z</option>
        <option value="alpha_desc" <?= $sort === 'alpha_desc' ? 'selected' : '' ?>>Z → A</option>
      </select>

      <div class="filter-buttons">
        <button type="button" id="apply-filters" class="btn primary">✅ Appliquer</button>
        <button type="button" id="reset-filters" class="btn secondary">♻️ Réinitialiser</button>
        <button type="button" id="close-filters" class="btn danger">❌ Fermer</button>
      </div>
    </form>
  </div>
</div>
