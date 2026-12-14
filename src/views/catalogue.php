<?php require_once __DIR__ . '/includes/header.php'; ?>

<main class="container">
    <h1>🗂️ Catalogue</h1>
  <?php if (empty($catalogues)): ?>
    <p style="text-align:center;margin-top:2rem;">Aucun contenu trouvé 😢</p>
  <?php else: ?>
    <?php foreach ($catalogues as $cat): ?>
      <section class="catalogue-block">
        <div class="catalogue-header">
          <h2><?= htmlspecialchars($cat['catalogue_nom']) ?></h2>
          <?php if (!empty($cat['description'])): ?>
            <p class="catalogue-desc"><?= htmlspecialchars($cat['description']) ?></p>
          <?php endif; ?>
        </div>

        <?php if (empty($cat['ressources'])): ?>
          <p style="text-align:center;">Aucune ressource trouvée.</p>
        <?php else: ?>
          
          <div class="ressources-grid">
            <?php foreach ($cat['ressources'] as $r): ?>
              
              <?php $poster = Ressource::getPosterUrl($r); ?>
              <article class="card">
                <div class="card-media">
                  <a href="details.php?id=<?= (int)$r['id'] ?>">
                    <img src="<?= htmlspecialchars($poster) ?>" alt="Affiche <?= htmlspecialchars($r['titre']) ?>">
                  </a>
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
                  ?>
                  <a href="details.php?id=<?= (int)$r['id'] ?>" class="btn small">Voir</a>
                </div>
              </article>
              <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>