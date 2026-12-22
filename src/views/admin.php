<h1>Comptes</h1>
<label class="quick">Trouver dans la liste <input type="search" data-filter="tbody tr"></label>
<div class="table">
  <table>
    <thead><tr><th>Nom</th><th>Rôle</th><th>Avis</th><th>État</th><th><span class="hidden">Actions</span></th></tr></thead>
    <tbody>
      <?php foreach ($users as $account): $id = (int) $account['id']; ?>
        <tr>
          <td><a href="admin.php?action=details&amp;id=<?= $id ?>"><?= e($account['prenom'] . ' ' . $account['nom']) ?></a></td>
          <td data-role="<?= e($account['role']) ?>"><?= Utilisateur::LABELS[$account['role']] ?></td>
          <td><?= (int) $account['avis'] ?></td>
          <td><?= $account['est_mute'] ? '<span class="danger">Suspendu</span> ' . e($account['raison_mute']) : 'Actif' ?></td>
          <td class="actions">
            <?php if ($id !== (int) $user['id']): ?>
              <?php if ($account['role'] !== 'Administrateur'): ?><?= post_button('admin.php?action=promote', 'Promouvoir', ['id' => $id], 'link') ?><?php endif; ?>
              <?php if ($account['role'] !== 'Normal'): ?><?= post_button('admin.php?action=demote', 'Rétrograder', ['id' => $id], 'link') ?><?php endif; ?>
              <?php if ($account['est_mute']): ?><?= post_button('admin.php?action=unmute', 'Rétablir', ['id' => $id], 'link') ?>
              <?php else: ?><a href="admin.php?action=mute&amp;id=<?= $id ?>">Suspendre</a><?php endif; ?>
              <?= post_button('admin.php?action=delete', 'Supprimer', ['id' => $id], 'link danger', 'Supprimer ce compte et tous ses avis ?') ?>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
