<h1><?= e($title) ?></h1>
<p class="intro"><?= e($texts['intro']) ?></p>
<nav class="tags" aria-label="Aller à un rayon">
  <?php foreach ($collections as $collection): ?>
    <a href="#rayon-<?= (int) $collection['id'] ?>"><?= e($collection['nom']) ?></a>
  <?php endforeach; ?>
</nav>
<?php foreach ($collections as $collection): ?>
  <section id="rayon-<?= (int) $collection['id'] ?>">
    <h2><?= e($collection['nom']) ?></h2>
    <p class="intro"><?= e($collection['description']) ?><?php if ($collection['auteur'] !== null): ?> <span class="meta">Par <?= e($collection['auteur']) ?>.</span><?php endif; ?></p>
    <?php if ($collection['ressources'] === []): ?>
      <p class="empty">Ce rayon est encore vide.</p>
    <?php else: ?>
      <div class="shelf" tabindex="0" aria-label="<?= e($collection['nom']) ?>">
        <?php foreach ($collection['ressources'] as $r) { require __DIR__ . '/includes/card.php'; } ?>
      </div>
    <?php endif; ?>
  </section>
<?php endforeach; ?>
