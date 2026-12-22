<?php
/** Couverture de $r. Si l'image manque ou ne charge pas, le titre dessiné derrière reste visible. */
?>
<span class="cover" style="--hue: <?= crc32($r['titre']) % 360 ?>">
  <span class="cover-title" aria-hidden="true"><?= e($r['titre']) ?></span>
  <?php if (!empty($r['image_url'])): ?>
    <img src="<?= e($r['image_url']) ?>" alt="" loading="lazy" referrerpolicy="no-referrer">
  <?php endif; ?>
</span>
