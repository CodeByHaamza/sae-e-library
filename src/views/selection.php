<main class="container">
  <h1>🎯 Nos Sélections</h1>

  <?php if (empty($selections)): ?>
    <p style="text-align:center;margin-top:2rem;">Aucune sélection disponible 😢</p>
  <?php else: ?>
    <?php foreach ($selections as $sel): ?>
      <section class="selection-block">
        <div class="selection-header">
          <h2><?= htmlspecialchars($sel['selection_nom']) ?></h2>
          <small class="createur">
            Créée par <?= htmlspecialchars($sel['createur_prenom'] . ' ' . $sel['createur_nom']) ?>
          </small>
          <?php if (!empty($sel['description'])): ?>
            <p class="selection-desc"><?= htmlspecialchars($sel['description']) ?></p>
          <?php endif; ?>
        </div>

        <?php if (empty($sel['ressources'])): ?>
          <p style="text-align:center;">Aucune ressource dans cette sélection.</p>
        <?php else: ?>
          
          <div class="ressources-grid">
            <?php foreach ($sel['ressources'] as $r): ?>
              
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
      </section>
    <?php endforeach; ?>
  <?php endif; ?>
</main>