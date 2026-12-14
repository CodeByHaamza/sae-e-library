<?php require __DIR__ . '/includes/header.php'; ?>
<main class="container">
  <h1>🗂️ Gérer les catalogues</h1>

  <?php if (isset($_GET['deleted'])): ?>
    <div class="alert-success" id="successMessage">🗑️ Catalogue supprimé avec succès</div>
  <?php endif; ?>

  <p><a class="btn" href="catalogue_create.php">➕ Nouveau catalogue</a></p>

  <?php if (empty($catalogues)): ?>
    <p>Aucun catalogue pour l’instant.</p>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr><th>ID</th><th>Nom</th><th>Créé par</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($catalogues as $c): ?>
          <tr>
            <td><?= (int)$c['id'] ?></td>
            <td><?= htmlspecialchars($c['catalogue_nom'] ?? $c['nom']) ?></td>
            <td><?= htmlspecialchars(($c['createur_prenom'] ?? '') . ' ' . ($c['createur_nom'] ?? '')) ?></td>
            <td><?= htmlspecialchars($c['date_creation']) ?></td>
            <td>
              <a class="btn" href="catalogue_edit.php?id=<?= (int)$c['id'] ?>">✏️ Modifier</a>
              <a class="btn btn-danger" href="catalogue_manage.php?delete=<?= (int)$c['id'] ?>" onclick="return confirm('Supprimer ce catalogue ?')">🗑️ Supprimer</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

<style>
.table{width:100%;border-collapse:collapse;margin-top:1rem}
.table th,.table td{border:1px solid #eee;padding:.6rem;text-align:left}
.btn{display:inline-block;background:#007bff;color:#fff;padding:.4rem .7rem;border-radius:8px;text-decoration:none}
.btn:hover{background:#0069d9}
.btn-danger{background:#dc3545}.btn-danger:hover{background:#c82333}
.alert-success{background:#e9f7ef;color:#1e7e34;border:1px solid #c3e6cb;padding:10px;border-radius:8px;margin:.6rem 0}
</style>
