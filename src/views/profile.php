<section class="profile">
  <img src="<?= $user['image_profil'] ? 'uploads/avatars/' . e($user['image_profil']) : 'img/default_avatar.png' ?>" alt="" width="120" height="120">
  <div>
    <h1><?= e($user['prenom'] . ' ' . $user['nom']) ?></h1>
    <p class="meta"><?= Utilisateur::LABELS[$user['role']] ?> · <?= e($user['email']) ?> · inscription le <?= format_date($user['date_inscription']) ?></p>
    <form method="post" enctype="multipart/form-data" class="inline">
      <?= csrf_field() ?>
      <label class="btn small quiet">Changer la photo<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="hidden" data-autosubmit required></label>
      <noscript><button class="btn small">Envoyer</button></noscript>
    </form>
    <?php if ($user['image_profil'] !== null): ?>
      <?= post_button('profile.php', 'Retirer la photo', ['delete_avatar' => 1], 'link danger') ?>
    <?php endif; ?>
  </div>
</section>
<section>
  <h2>Mes avis</h2>
  <?php require __DIR__ . '/includes/reviews.php'; ?>
</section>
