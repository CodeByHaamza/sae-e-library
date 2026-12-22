<div class="title-row"><h1><?= e($title) ?></h1><a href="<?= $texts['create'] ?>" class="btn"><?= e($texts['createTitle']) ?></a></div>
<div class="table">
  <table>
    <thead><tr><th>Nom</th><th>Œuvres</th><th>Par</th><th>Date</th><th><span class="hidden">Actions</span></th></tr></thead>
    <tbody>
      <?php foreach ($collections as $collection): ?>
        <tr>
          <td><?= e($collection['nom']) ?></td>
          <td><?= (int) $collection['taille'] ?></td>
          <td><?= e($collection['auteur'] ?? 'Compte supprimé') ?></td>
          <td><?= format_date($collection['date_creation']) ?></td>
          <td class="actions">
            <a href="<?= $texts['edit'] ?>?id=<?= (int) $collection['id'] ?>">Modifier</a>
            <?= post_button($texts['manage'], 'Supprimer', ['id' => $collection['id']], 'link danger', $texts['confirm']) ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
