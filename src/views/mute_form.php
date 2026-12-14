<?php require __DIR__ . '/includes/header.php'; ?>

<main class="admin-container">
  <h1>🔇 Bloquer un utilisateur</h1>
  <p class="subtitle">Indiquez la raison du blocage avant de confirmer.</p>

  <form action="admin.php?action=mute&id=<?= htmlspecialchars($_GET['id']) ?>" method="POST" class="mute-form">
    <label for="raison">Raison du blocage :</label>
    <textarea id="raison" name="raison" required placeholder="Ex : propos inappropriés, spam, comportement irrespectueux..."></textarea>

    <div class="btn-group">
      <button type="submit" class="btn confirm">✅ Confirmer le blocage</button>
      <a href="admin.php" class="btn cancel">❌ Annuler</a>
    </div>
  </form>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
