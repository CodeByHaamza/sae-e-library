<h1>Toutes les œuvres</h1>
<form method="get" class="filters" id="filters">
  <label class="wide">Mot-clé <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Titre, auteur, genre…"></label>
  <label>Type
    <select name="type">
      <option value="">Livres et films</option>
      <?php foreach (Ressource::TYPES as $type): ?>
        <option<?= $filters['type'] === $type ? ' selected' : '' ?>><?= $type ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Genre <input name="genre" value="<?= e($filters['genre']) ?>" placeholder="Drame"></label>
  <label>Thème <input name="theme" value="<?= e($filters['theme']) ?>" placeholder="Magie"></label>
  <label>De <input type="number" name="annee_min" value="<?= e($filters['annee_min']) ?>" placeholder="1950"></label>
  <label>À <input type="number" name="annee_max" value="<?= e($filters['annee_max']) ?>" placeholder="2026"></label>
  <label>Note
    <select name="note_min">
      <option value="">Toutes</option>
      <?php foreach ([3, 4, 4.5] as $note): ?>
        <option value="<?= $note ?>"<?= $filters['note_min'] === (string) $note ? ' selected' : '' ?>><?= str_replace('.', ',', (string) $note) ?> et plus</option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Tri
    <select name="sort">
      <?php foreach (Ressource::SORTS as $key => [$label]): ?>
        <option value="<?= $key ?>"<?= $filters['sort'] === $key ? ' selected' : '' ?>><?= $label ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button class="btn">Filtrer</button>
  <a href="ressources.php" class="link">Tout effacer</a>
</form>
<div id="results" aria-live="polite"><?php require __DIR__ . '/includes/results.php'; ?></div>
