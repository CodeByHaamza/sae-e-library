<?php require __DIR__ . '/includes/header.php'; ?>

<main class="container">
  <h1>📚 Gérer les Sélections</h1>

  <?php if (isset($_GET['deleted'])): ?>
    <p class="success">✅ Sélection supprimée avec succès.</p>
  <?php endif; ?>

  <div class="actions-bar">
    <a href="ajout_selection.php" class="btn primary">➕ Créer une sélection</a>
  </div>

  <?php if (empty($selections)): ?>
    <p>Aucune sélection trouvée.</p>
  <?php else: ?>
    <table class="gestion-table">
      <thead>
        <tr>
          <th>Nom</th>
          <th>Description</th>
          <th>Créée par</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($selections as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s['selection_nom']) ?></td>
            <td><?= htmlspecialchars($s['description']) ?></td>
            <td><?= htmlspecialchars($s['createur_prenom'] . ' ' . $s['createur_nom']) ?></td>
            <td><?= htmlspecialchars(date('d/m/Y', strtotime($s['date_creation']))) ?></td>
            <td>
              <a href="selection_edit.php?id=<?= $s['id'] ?>" class="btn small">✏️ Modifier</a>
              <a href="selection_manage.php?delete=<?= $s['id'] ?>"
                 class="btn small danger"
                 onclick="return confirm('Supprimer cette sélection ?')">🗑️ Supprimer</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</main>


<?php require __DIR__ . '/includes/footer.php'; ?>
