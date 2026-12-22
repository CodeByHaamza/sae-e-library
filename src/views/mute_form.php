<section class="narrow">
  <h1>Suspendre <?= e($target['prenom'] . ' ' . $target['nom']) ?></h1>
  <form method="post" action="admin.php?action=mute" class="form panel">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $target['id'] ?>">
    <label>Raison <textarea name="raison" rows="3" maxlength="255" required></textarea><small>La personne la verra à la place du formulaire d’avis.</small></label>
    <p><button class="btn">Suspendre</button> <a href="admin.php" class="link">Annuler</a></p>
  </form>
</section>
