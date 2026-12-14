<?php require __DIR__ . '/includes/header.php'; ?>

<main class="container">
  <h1>🏆 Top Ressources</h1>
  
  <section class="ressources-grid">
    <?php foreach ($ressources as $r): ?>
      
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
            // Gestion de l'affichage de la note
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
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>