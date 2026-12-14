<?php
// public/gestion.php
session_start();
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/models/Ressource.php';
require_once __DIR__ . '/../src/views/includes/header.php';

// 🔐 Vérifie le rôle utilisateur
if (empty($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Bibliothecaire', 'Administrateur'])) {
    echo "<main class='container'><p>🚫 Accès réservé aux bibliothécaires et administrateurs.</p></main>";
    require_once __DIR__ . '../src/views/includes/footer.php';
    exit;
}

// 📚 Récupère toutes les ressources
$resources = Ressource::all($pdo);
?>

<main class="container">
  <h1>⚙️ Gestion des Ressources</h1>

  <p><a href="ajout.php" class="btn">➕ Ajouter une ressource</a></p>

  <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <p class="alert success">✅ Ressource supprimée avec succès.</p>
  <?php endif; ?>

  <?php if (empty($resources)): ?>
    <p>Aucune ressource trouvée.</p>
  <?php else: ?>
    <table class="gestion-table">
      <thead>
        <tr>
          <th>Titre</th>
          <th>Type</th>
          <th>Genre</th>
          <th>Note</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($resources as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['titre']) ?></td>
            <td><?= htmlspecialchars($r['typeRessource']) ?></td>
            <td><?= htmlspecialchars($r['genre']) ?></td>
            <td><?= htmlspecialchars($r['moyenne']) ?>/5</td>
            <td>
              <a href="modifier.php?id=<?= $r['id'] ?>" class="btn small">✏️ Modifier</a>
              <a href="supprimer.php?id=<?= $r['id'] ?>" class="btn small danger" onclick="return confirm('Supprimer cette ressource ?')">🗑️ Supprimer</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</main>

<?php require_once __DIR__ . '../src/views/includes/footer.php'; ?>

<style>
main.container {
  margin-top: 2rem;
}

h1 {
  display: flex;
  align-items: center;
  gap: .5rem;
  margin-bottom: 1rem;
}

.btn {
  display: inline-block;
  background: #007bff;
  color: white;
  padding: .4rem .7rem;
  border-radius: 8px;
  text-decoration: none;
  transition: 0.3s;
}
.btn:hover { background: #0069d9; }

.btn.small {
  padding: .3rem .5rem;
  font-size: .9rem;
}
.btn.danger {
  background: #dc3545;
}
.btn.danger:hover {
  background: #c82333;
}

.alert.success {
  background: #e9f7ef;
  color: #1e7e34;
  border: 1px solid #c3e6cb;
  border-radius: 8px;
  padding: .6rem;
  margin: 1rem 0;
  font-weight: 500;
}

.gestion-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1rem;
}
.gestion-table th, .gestion-table td {
  border: 1px solid #eee;
  padding: .6rem;
  text-align: left;
}
.gestion-table th {
  background: #f8f9fa;
  font-weight: bold;
}
</style>
