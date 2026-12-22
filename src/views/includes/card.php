<?php /** Carte de l'œuvre $r. $rank et $dated sont facultatifs. */ ?>
<a href="details.php?id=<?= (int) $r['id'] ?>" class="card">
  <?php require __DIR__ . '/cover.php'; ?>
  <?php if (isset($rank)): ?><span class="rank"><?= $rank ?></span><?php endif; ?>
  <strong><?= e($r['titre']) ?></strong>
  <span class="meta"><?= e($r['auteur'] ?? $r['typeRessource']) ?></span>
  <span class="meta"><span class="stars"><?= rating($r['moyenne']) ?></span><?php if (!empty($dated)): ?> · <?= time_ago($r['date_ajout']) ?><?php endif; ?></span>
</a>
