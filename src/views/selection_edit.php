<?php require __DIR__ . '/includes/header.php'; ?>

<main class="container">
  <h1>✏️ Modifier la sélection : <?= htmlspecialchars($selection['nom'] ?? '') ?></h1>

  <!-- ✅ Message de confirmation -->
  <?php if (isset($_GET['success'])): ?>
    <div class="alert-success" id="successMessage">
      ✅ Modifications enregistrées avec succès
    </div>
  <?php endif; ?>

  <!-- Formulaire unique -->
  <form id="selectionForm" method="POST" action="selection_edit.php?id=<?= htmlspecialchars($selection['id']) ?>">

    <label for="nom">Titre :</label>
    <input type="text" id="nom" name="nom"
           value="<?= htmlspecialchars($selection['nom'] ?? '') ?>" required>

    <label for="description">Description :</label>
    <textarea id="description" name="description" required><?= htmlspecialchars($selection['description'] ?? '') ?></textarea>

    <hr>

    <h2>📚 Sélectionnez les ressources à inclure :</h2>
    <div class="ressources-grid">
      <?php if (!empty($ressources)): ?>
        <?php
          // IDs déjà liés à la sélection
          $idsSelectionnees = array_column($liens, 'id');
        ?>
        <?php foreach ($ressources as $r): ?>
          <?php $selected = in_array($r['id'], $idsSelectionnees); ?>
          <div 
            class="ressource-card <?= $selected ? 'selected' : '' ?>" 
            data-id="<?= $r['id'] ?>"
            onclick="toggleSelection(this)"
          >
            <img src="<?= htmlspecialchars($r['image_url'] ?? '/public/img/default_avatar.png') ?>" alt="<?= htmlspecialchars($r['titre']) ?>">
            <h3><?= htmlspecialchars($r['titre']) ?></h3>
            <p><em><?= htmlspecialchars($r['genre'] ?? '') ?></em></p>
            <p class="note">⭐ <?= htmlspecialchars($r['moyenne']) ?>/5</p>
            <span class="selected-badge">✅ Sélectionnée</span>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>Aucune ressource trouvée.</p>
      <?php endif; ?>
    </div>

    <input type="hidden" name="ressources" id="selectedRessourcesInput">

    <!-- 🟩 GROS BOUTON UNIQUE -->
    <button type="submit" id="saveButton" class="btn btn-big">💾 Enregistrer la sélection</button>
  </form>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>

<script>
  // 🧭 Initialisation : on récupère les cartes déjà sélectionnées
  let selectedIds = new Set(
    Array.from(document.querySelectorAll('.ressource-card.selected')).map(c => c.dataset.id)
  );

  function toggleSelection(card) {
    const id = card.dataset.id;
    card.classList.toggle('selected');
    if (card.classList.contains('selected')) {
      selectedIds.add(id);
    } else {
      selectedIds.delete(id);
    }
  }

  // 🟢 Gestion du formulaire
  const form = document.getElementById('selectionForm');
  const btn = document.getElementById('saveButton');

  form.addEventListener('submit', function () {
    // On désactive le bouton et change le texte
    btn.disabled = true;
    btn.innerHTML = '⏳ Enregistrement en cours...';
    btn.classList.add('loading');

    // On enregistre les IDs sélectionnés
    document.getElementById('selectedRessourcesInput').value = Array.from(selectedIds).join(',');
  });

  // ✅ Message de succès : fade out après 3 secondes
  const msg = document.getElementById('successMessage');
  if (msg) {
    setTimeout(() => {
      msg.style.opacity = '0';
      msg.style.transform = 'translateY(-10px)';
      setTimeout(() => msg.remove(), 600);
    }, 3000);
  }
</script>

<style>
  /* ✅ Message de confirmation */
  .alert-success {
    background: #e9f7ef;
    color: #1e7e34;
    border: 1px solid #c3e6cb;
    border-radius: 8px;
    padding: 10px 15px;
    margin-bottom: 1rem;
    font-weight: 500;
    transition: all 0.6s ease;
  }

  /* ✅ Grille des ressources */
  .ressources-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
  }

  /* ✅ Carte ressource */
  .ressource-card {
    position: relative;
    background: #fff;
    border: 2px solid #ddd;
    border-radius: 12px;
    padding: 0.5rem;
    text-align: center;
    cursor: pointer;
    transition: 0.25s ease;
  }

  .ressource-card:hover {
    transform: scale(1.03);
  }

  /* ✅ Carte sélectionnée (vert clair) */
  .ressource-card.selected {
    border-color: #28a745;
    background: #d4f8d4;
  }

  /* ✅ Badge “Sélectionnée” */
  .selected-badge {
    position: absolute;
    top: 8px;
    right: 8px;
    background: #28a745;
    color: white;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: bold;
    opacity: 0;
    transform: scale(0.9);
    transition: all 0.25s ease;
  }

  .ressource-card.selected .selected-badge {
    opacity: 1;
    transform: scale(1);
  }

  /* ✅ Image ressource */
  .ressource-card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
  }

  .note {
    font-size: 0.9rem;
    color: #666;
  }

  /* 🟩 GROS BOUTON D’ENREGISTREMENT */
  .btn-big {
    display: block;
    width: 100%;
    background: #28a745;
    color: white;
    border: none;
    padding: 15px;
    font-size: 1.3rem;
    border-radius: 10px;
    margin-top: 2rem;
    transition: background 0.3s ease, transform 0.2s ease;
  }

  .btn-big:hover:not(:disabled) {
    background: #218838;
    transform: translateY(-2px);
  }

  /* 💾 État loading */
  .btn-big.loading {
    background: #1e7e34;
    cursor: wait;
    opacity: 0.9;
  }
</style>
