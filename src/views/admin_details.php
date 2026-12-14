<?php require __DIR__ . '/includes/header.php'; ?>

<main class="admin-container">
  <h1>👤 Détails de l’utilisateur</h1>
  <p class="subtitle">Profil, évaluations, commentaires et œuvre favorite.</p>

  <a href="admin.php" class="btn back">⬅️ Retour à la liste</a>

  <!-- 🔹 Informations générales sur l'utilisateur -->
  <?php if (!empty($userInfo)): ?>
    <div class="user-header">
      <p><strong>Nom :</strong> <?= htmlspecialchars($userInfo['nom']) ?></p>
      <p><strong>Prénom :</strong> <?= htmlspecialchars($userInfo['prenom']) ?></p>
      <p><strong>Rôle :</strong> <?= htmlspecialchars(ucfirst($userInfo['role'])) ?></p>
      <p><strong>Date d’inscription :</strong> <?= htmlspecialchars($userInfo['date_inscription']) ?></p>
      <p><strong>Statut :</strong>
        <?php if ($userInfo['est_mute']): ?>
          <span class="muted">🔴 Bloqué</span> — <?= htmlspecialchars($userInfo['raison_mute']) ?>
        <?php else: ?>
          <span class="active">🟢 Actif</span>
        <?php endif; ?>
      </p>
    </div>
  <?php else: ?>
    <p class="no-data">Impossible de trouver cet utilisateur.</p>
  <?php endif; ?>

  <?php
  // Calcul de l'œuvre favorite à partir des évaluations
  $favori = null;
  if (!empty($details)) {
      $maxNote = max(array_column($details, 'note'));
      foreach ($details as $eval) {
          if ($eval['note'] == $maxNote) {
              $favori = $eval['titre'];
              break;
          }
      }
  }
  ?>

  <section class="user-details">
    <h2>🎯 Œuvre favorite</h2>
    <?php if ($favori): ?>
      <p class="fav">🏆 <?= htmlspecialchars($favori) ?> (<?= htmlspecialchars($maxNote) ?>/5)</p>
    <?php else: ?>
      <p class="no-data">Aucune évaluation enregistrée.</p>
    <?php endif; ?>
  </section>

  <section class="user-details">
    <h2>💬 Évaluations et commentaires</h2>
    <?php if (!empty($details)): ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>Ressource</th>
            <th>Note</th>
            <th>Commentaire</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($details as $e): ?>
            <tr>
              <td><?= htmlspecialchars($e['titre']) ?></td>
              <td><?= htmlspecialchars($e['note']) ?>/5</td>
              <td><?= $e['commentaire'] ? nl2br(htmlspecialchars($e['commentaire'])) : '<em>Aucun commentaire</em>' ?></td>
              <td><?= htmlspecialchars($e['date_evaluation']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="no-data">Aucune évaluation disponible pour cet utilisateur.</p>
    <?php endif; ?>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
