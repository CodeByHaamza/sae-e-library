<?php require __DIR__ . '/includes/header.php'; ?>

<main class="container form-page">
  <h1>📚 Créer une nouvelle sélection</h1>
  <p class="subtitle">Regroupez plusieurs ressources autour d’un thème commun.</p>

  <form method="POST" class="form-creation">
    <div class="form-group">
      <label for="nom">Nom de la sélection :</label>
      <input type="text" id="nom" name="nom" placeholder="Ex : Classiques du cinéma" required>
    </div>

    <div class="form-group">
      <label for="description">Description :</label>
      <textarea id="description" name="description" rows="5" placeholder="Décrivez brièvement le contenu ou le thème de cette sélection..." required></textarea>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn primary">✅ Créer la sélection</button>
      <a href="selection.php" class="btn secondary">⬅️ Retour</a>
    </div>
  </form>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
