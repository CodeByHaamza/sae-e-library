<?php require_once __DIR__ . '/includes/header.php'; ?>

<main class="container">
  <section class="profile-section">
    <h1>👤 Mon profil</h1>

    <?php if (isset($message)): ?>
      <p class="<?= htmlspecialchars($message['type']) ?>">
        <?= htmlspecialchars($message['text']) ?>
      </p>
    <?php endif; ?>

    <div class="profile-card">
      
      <div class="avatar-container" style="text-align:center;">
        <div style="position:relative; display:inline-block; cursor:pointer;" onclick="document.getElementById('avatarInput').click()">
            <img src="<?= htmlspecialchars($avatarPath) ?>" alt="Avatar" 
                 class="avatar-img" 
                 style="width:150px; height:150px; object-fit:cover; border-radius:50%; border:3px solid #eee;">
            
            <div class="avatar-overlay" style="margin-top:5px; font-size:0.9rem; text-decoration:underline; color:#007bff;">
               📷 Changer la photo
            </div>
        </div>
      </div>

      <form method="POST" enctype="multipart/form-data" class="avatar-form">
        <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none;" onchange="this.form.submit()">
      </form>

      <?php if (!empty($user['image_profil'])): ?>
        <form method="POST" class="avatar-delete-form" style="text-align:center; margin-top:10px;">
          <button type="submit" name="delete_avatar" class="btn danger small">🗑️ Supprimer la photo</button>
        </form>
      <?php endif; ?>
      
      <div class="user-details" style="margin-top:20px;">
          <p><strong>Prénom :</strong> <?= htmlspecialchars($user['prenom']) ?></p>
          <p><strong>Nom :</strong> <?= htmlspecialchars($user['nom']) ?></p>
          <p><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></p>
          <p><strong>Rôle :</strong> <?= htmlspecialchars($user['role']) ?></p>
      </div>

      <div class="profile-actions" style="margin-top:2rem;">
        <?php if (in_array($user['role'], ['Bibliothecaire', 'Administrateur'])): ?>
          <h3>⚙️ Gestion</h3>
          <div class="gestion-links">
            <a href="gestion.php" class="btn secondary">📘 Gérer les ressources</a>
            <a href="selection_manage.php" class="btn secondary">📚 Gérer les sélections</a>
            <a href="catalogue_manage.php" class="btn secondary">🗂️ Gérer les catalogues</a>
            <?php if ($user['role'] === 'Administrateur'): ?>
                 <a href="admin.php" class="btn secondary">🔑 Administration</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <a href="logout.php" class="btn danger" style="margin-top:15px; display:inline-block;">🚪 Déconnexion</a>
      </div>
    </div>
  </section>

  <section class="comments-history">
    <h2>🗒️ Mes commentaires</h2>

    <?php if (!empty($commentaires)): ?>
      <ul class="comment-list">
        <?php foreach ($commentaires as $com): ?>
          <li class="comment-item">
            <h3>
              <a href="details.php?id=<?= htmlspecialchars($com['id_ressource']) ?>">
                <?= htmlspecialchars($com['titre']) ?>
              </a>
              — ⭐ <?= htmlspecialchars($com['note']) ?>/5
            </h3>
            <p><?= nl2br(htmlspecialchars($com['commentaire'])) ?></p>
            <small>Posté le <?= date('d/m/Y à H:i', strtotime($com['date_evaluation'])) ?></small>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p>Aucun commentaire pour le moment.</p>
    <?php endif; ?>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>