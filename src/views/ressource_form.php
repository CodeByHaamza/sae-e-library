<?php
/** Un champ simple du formulaire. */
$field = static function (string $name, string $label, string $attributes = '') use ($values): void {
    echo '<label>' . $label . ' <input name="' . $name . '" value="' . e($values[$name] ?? '') . '" ' . $attributes . '></label>';
};
$type = $values['typeRessource'];
?>
<section class="narrow large">
  <h1><?= e($title) ?></h1>
  <form method="post" class="form panel columns" id="work-form">
    <?= csrf_field() ?>
    <label>Type
      <select name="typeRessource">
        <?php foreach (Ressource::TYPES as $option): ?><option<?= $type === $option ? ' selected' : '' ?>><?= $option ?></option><?php endforeach; ?>
      </select>
    </label>
    <?php
    $field('titre', 'Titre', 'maxlength="255" required');
    $field('genre', 'Genres', 'maxlength="100" required placeholder="Drame, Science-fiction"');
    $field('themes', 'Thèmes', 'maxlength="255" placeholder="Amitié, Guerre"');
    $field('anneeProduction', 'Année', 'type="number" min="-3000" max="2100"');
    $field('paysIntrigue', 'Lieu de l’intrigue', 'maxlength="100"');
    $field('langues', 'Langues', 'maxlength="100" placeholder="FR, EN"');
    $field('prix', 'Prix en euros', 'inputmode="decimal" placeholder="12,90"');
    $field('image_url', 'Adresse de la couverture', 'type="url" maxlength="255" placeholder="https://…"');
    ?>
    <fieldset data-type="Livre"<?= $type === 'Livre' ? '' : ' hidden disabled' ?>>
      <legend>Livre</legend>
      <?php $field('auteur', 'Auteur', 'maxlength="150" required'); $field('editeur', 'Éditeur', 'maxlength="150"'); ?>
      <label>Format
        <select name="typeLivre">
          <?php foreach (Ressource::BOOK_KINDS as $kind): ?><option<?= ($values['typeLivre'] ?? '') === $kind ? ' selected' : '' ?>><?= $kind ?></option><?php endforeach; ?>
        </select>
      </label>
      <?php $field('nbrPage', 'Pages', 'type="number" min="1"'); $field('isbn', 'ISBN', 'maxlength="20"'); ?>
    </fieldset>
    <fieldset data-type="Film"<?= $type === 'Film' ? '' : ' hidden disabled' ?>>
      <legend>Film</legend>
      <?php $field('duree', 'Durée en minutes', 'type="number" min="1"'); $field('sousTitres', 'Sous-titres', 'maxlength="100"'); ?>
      <label class="wide">Synopsis <textarea name="synopsis" rows="4"><?= e($values['synopsis'] ?? '') ?></textarea></label>
      <label class="wide">Casting <textarea name="castingEtInfoTechnique" rows="2"><?= e($values['castingEtInfoTechnique'] ?? '') ?></textarea></label>
    </fieldset>
    <fieldset class="checks">
      <legend>Catalogues</legend>
      <?php foreach ($allCatalogues as $catalogue): ?>
        <label><input type="checkbox" name="catalogues[]" value="<?= (int) $catalogue['id'] ?>"<?= in_array($catalogue['id'], $catalogues) ? ' checked' : '' ?>> <?= e($catalogue['nom']) ?></label>
      <?php endforeach; ?>
    </fieldset>
    <p class="wide"><button class="btn"><?= $id === null ? 'Ajouter' : 'Enregistrer' ?></button> <a href="gestion.php" class="link">Annuler</a></p>
  </form>
</section>
