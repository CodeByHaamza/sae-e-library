<?php
// --- AJOUTER CECI POUR DÉBUGGER ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// ----------------------------------

session_start();
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/models/Ressource.php';
require_once __DIR__ . '/../src/views/includes/header.php';

$genre = trim($_GET['name'] ?? '');
if ($genre === '') {
  echo "<main class='container'><p>⚠️ Aucun genre spécifié.</p></main>";
  require_once __DIR__ . '/../src/views/includes/footer.php';
  exit;
}

$ressources = Ressource::filterByTag($pdo, $genre);
?>

<main class="container">
  <h1>🎭 Ressources du genre : <?= htmlspecialchars($genre) ?></h1>

  <?php if (empty($ressources)): ?>
    <p>Aucune ressource trouvée pour ce genre.</p>
  <?php else: ?>
    <div class="catalogue-grid">
      <?php foreach ($ressources as $r): ?>
        <?php $poster = Ressource::getPosterUrl($r); ?>
        <article class="card">
          <a href="details.php?id=<?= (int)$r['id'] ?>" class="card-link">
            <div class="card-media">
              <img src="<?= htmlspecialchars($poster) ?>" alt="<?= htmlspecialchars($r['titre']) ?>">
            </div>
            <div class="card-body">
              <h3><?= htmlspecialchars($r['titre']) ?></h3>
              <p><strong>Genre :</strong> <?= htmlspecialchars($r['genre'] ?? '—') ?></p>
              <p><strong>Type :</strong> <?= htmlspecialchars($r['typeRessource'] ?? '—') ?></p>
<?php
  $note = $r['moyenne'] ?? null;
  if ($note !== null && $note > 0) {
      echo "<p>⭐ " . htmlspecialchars($note) . "/5</p>";
  } else {
      echo "<p>⭐ -/5</p>";
  }
?>            </div>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../src/views/includes/footer.php'; ?>

