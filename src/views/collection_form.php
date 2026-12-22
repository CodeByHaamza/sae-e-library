<h1><?= e($title) ?></h1>
<form method="post" class="form">
  <?= csrf_field() ?>
  <div class="panel form">
    <label>Nom <input name="nom" value="<?= e($values['nom']) ?>" maxlength="150" required></label>
    <label>Description <textarea name="description" rows="3" maxlength="2000" required><?= e($values['description']) ?></textarea></label>
  </div>
  <?php if (isset($ressources)): ?>
    <div class="title-row">
      <h2>Œuvres du rayon</h2>
      <label class="quick">Trouver <input type="search" data-filter=".pick"></label>
    </div>
    <div class="grid picks">
      <?php foreach ($ressources as $r): ?>
        <label class="pick card">
          <input type="checkbox" name="ressources[]" value="<?= (int) $r['id'] ?>"<?= in_array($r['id'], $chosen) ? ' checked' : '' ?>>
          <?php require __DIR__ . '/includes/cover.php'; ?>
          <strong><?= e($r['titre']) ?></strong>
        </label>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <p class="save-bar"><button class="btn"><?= isset($ressources) ? 'Enregistrer' : 'Créer, puis choisir les œuvres' ?></button> <a href="<?= $texts['manage'] ?>" class="link">Annuler</a></p>
</form>
