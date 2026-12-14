<?php
/**
 * Composant de carte de ressource réutilisable
 * Attend une variable $r (ligne de Ressource)
 */
$poster = Ressource::getPosterUrl($r);
?>
<article class="card">
  <div class="card-media">
    <a href="details.php?id=<?= (int)$r['id'] ?>">
      <img src="<?= htmlspecialchars($poster) ?>" alt="Affiche <?= htmlspecialchars($r['titre']) ?>">
    </a>
  </div>
  <div class="card-body">
    <h3><?= htmlspecialchars($r['titre']) ?></h3>
<?php
$genre = trim($r['genre'] ?? '');
if ($genre !== ''):
?>
  <p>
    <strong>Genre :</strong>
    <a href="catalogue.php?tag=<?= urlencode($genre) ?>" class="tag-link">
      <?= htmlspecialchars($genre) ?>
    </a>
  </p>
<?php else: ?>
  <p><strong>Genre :</strong> <em>Non renseigné</em></p>
<?php endif; ?>
    <p><strong>Type :</strong> <?= htmlspecialchars($r['typeRessource']) ?></p>
<?php
$note = $r['moyenne'] ?? null;
if ($note !== null) {
    echo "<p>⭐ " . htmlspecialchars($note) . "/5</p>";
} else {
    echo "<p>⭐ -/5</p>";
}
?>

    <a href="details.php?id=<?= (int)$r['id'] ?>" class="btn small">Voir</a>
  </div>
</article>
