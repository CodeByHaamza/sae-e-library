<?php require __DIR__ . '/includes/header.php'; ?>

<main class="admin-container">
  <h1>👑 Gestion des utilisateurs</h1>
  <p class="subtitle">Administration des comptes et modération des évaluations.</p>

  <table class="admin-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Rôle</th>
        <th>Évaluations</th>
        <th>Statut</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($users)): ?>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['id']) ?></td>
            <td><?= htmlspecialchars($u['nom']) ?></td>
            <td><?= htmlspecialchars($u['prenom']) ?></td>
            <td class="role <?= htmlspecialchars(strtolower($u['role'])) ?>">
              <?= htmlspecialchars(ucfirst($u['role'])) ?>
            </td>
            <td><?= $u['nb_evaluations'] ?></td>
            <td>
              <?php if ($u['est_mute']): ?>
                🔇 <span class="muted">Bloqué</span><br>
                <small><?= htmlspecialchars($u['raison_mute']) ?></small>
              <?php else: ?>
                ✅ <span class="active">Actif</span>
              <?php endif; ?>
            </td>
            <td class="actions">
              <a href="admin.php?action=details&id=<?= $u['id'] ?>" class="btn view">👁️</a>
              <?php if (!$u['est_mute']): ?>
                <a href="admin.php?action=mute&id=<?= $u['id'] ?>" class="btn mute">🔇</a>
              <?php else: ?>
                <a href="admin.php?action=unmute&id=<?= $u['id'] ?>" class="btn unmute">🔊</a>
              <?php endif; ?>
              <a href="admin.php?action=promote&id=<?= $u['id'] ?>" class="btn promote">⬆️</a>
              <a href="admin.php?action=demote&id=<?= $u['id'] ?>" class="btn demote">⬇️</a>
              <a href="admin.php?action=delete&id=<?= $u['id'] ?>" class="btn delete"
                 onclick="return confirm('Supprimer cet utilisateur et toutes ses évaluations ?')">🗑️</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="7">Aucun utilisateur trouvé.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
