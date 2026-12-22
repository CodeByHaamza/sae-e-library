<p class="count"><?= plural(count($ressources), 'œuvre') ?></p>
<?php if ($ressources === []): ?>
  <p class="empty">Rien ne correspond. Essaie avec moins de filtres.</p>
<?php else: ?>
  <div class="grid">
    <?php foreach ($ressources as $r) { require __DIR__ . '/card.php'; } ?>
  </div>
<?php endif; ?>
