<p><a href="admin.php">← Tous les comptes</a></p>
<h1><?= e($title) ?></h1>
<p class="intro"><?= Utilisateur::LABELS[$target['role']] ?>, inscription le <?= format_date($target['date_inscription']) ?>.
  <?php if ($target['est_mute']): ?><span class="danger">Suspendu : <?= e($target['raison_mute']) ?></span><?php endif; ?></p>
<h2><?= count($reviews) ?> avis</h2>
<?php require __DIR__ . '/includes/reviews.php'; ?>
