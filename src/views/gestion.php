<div class="title-row"><h1>Gérer les œuvres</h1><a href="ajout.php" class="btn">Ajouter une œuvre</a></div>
<label class="quick">Trouver dans la liste <input type="search" data-filter="tbody tr"></label>
<div class="table">
  <table>
    <thead><tr><th>Titre</th><th>Type</th><th>Genre</th><th>Note</th><th><span class="hidden">Actions</span></th></tr></thead>
    <tbody>
      <?php foreach ($ressources as $r): ?>
        <tr>
          <td><a href="details.php?id=<?= (int) $r['id'] ?>"><?= e($r['titre']) ?></a></td>
          <td><?= e($r['typeRessource']) ?></td>
          <td><?= e($r['genre']) ?></td>
          <td class="stars"><?= rating($r['moyenne']) ?></td>
          <td class="actions">
            <a href="modifier.php?id=<?= (int) $r['id'] ?>">Modifier</a>
            <?= post_button('supprimer.php', 'Supprimer', ['id' => $r['id']], 'link danger', 'Supprimer « ' . $r['titre'] . ' » et ses avis ?') ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
