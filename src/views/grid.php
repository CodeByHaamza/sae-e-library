<h1><?= e($title) ?></h1>
<p class="intro"><?= e($intro) ?></p>
<?php if ($ressources === []): ?>
  <p class="empty">Aucune œuvre ici pour le moment.</p>
<?php endif; ?>
<div class="grid">
  <?php foreach ($ressources as $position => $r) {
      if (!empty($ranked)) {
          $rank = $position + 1;
      }
      require __DIR__ . '/includes/card.php';
  } ?>
</div>
