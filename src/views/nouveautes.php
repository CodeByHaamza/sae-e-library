<?php require __DIR__ . '/includes/header.php'; ?>

<main class="container">
  <h1>🆕 Nouveautés</h1>
  <p class="subtitle">Les 7 dernières ressources ajoutées à la médiathèque.</p>

  <section class="ressources-grid">
    <?php foreach ($ressources as $r): ?>
      <div class="card-wrapper">
        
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
        <p class="added-date">📅 Ajouté <?= htmlspecialchars($r['ajoute_il_y_a']) ?></p>
      </div>
    <?php endforeach; ?>
  </section>
</main>

<style>
  /* On garde le style spécifique pour centrer la date sous la carte */
  .card-wrapper {
    display: flex;
    flex-direction: column;
    /* align-items: center;  <- Enlever ceci si vous voulez que la carte prenne toute la largeur */
  }

  .added-date {
    margin-top: 8px;
    font-size: 0.9rem;
    color: #666;
    font-style: italic;
    text-align: center;
  }
</style>

<?php require __DIR__ . '/includes/footer.php'; ?>