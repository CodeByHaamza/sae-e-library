<section class="hero">
  <div>
    <h1>Lis. Regarde. Dis ce que tu en penses.</h1>
    <p>Livres et films de la médiathèque, avec les avis de celles et ceux qui les ont terminés.</p>
    <p>
      <a href="ressources.php" class="btn">Parcourir les œuvres</a>
      <?php if ($user === null): ?><a href="register.php" class="btn quiet">Créer un compte</a><?php endif; ?>
    </p>
  </div>
  <div class="fan" aria-hidden="true">
    <?php foreach (array_slice($popular, 0, 5) as $r): ?>
      <div><?php require __DIR__ . '/includes/cover.php'; ?></div>
    <?php endforeach; ?>
  </div>
</section>

<section>
  <h2>Les plus commentées</h2>
  <div class="shelf" tabindex="0" aria-label="Les œuvres les plus commentées">
    <?php foreach ($popular as $r) { require __DIR__ . '/includes/card.php'; } ?>
  </div>
</section>

<section>
  <h2>Des sélections pour commencer</h2>
  <div class="tiles">
    <?php foreach ($selections as $selection): ?>
      <a href="selection.php#rayon-<?= (int) $selection['id'] ?>" class="tile">
        <strong><?= e($selection['nom']) ?></strong>
        <span><?= e($selection['description']) ?></span>
        <span class="meta"><?= plural((int) $selection['taille'], 'œuvre') ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section>
  <h2>Tout juste arrivées</h2>
  <div class="grid">
    <?php $dated = true; foreach ($latest as $r) { require __DIR__ . '/includes/card.php'; } ?>
  </div>
</section>
