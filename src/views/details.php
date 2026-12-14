<?php include __DIR__ . '/includes/header.php'; ?>

<?php
// 🕒 Fonction utilitaire pour afficher "il y a X..."
function timeAgo(string $datetime): string {
  $timestamp = strtotime($datetime);
  $diff = time() - $timestamp;

  if ($diff < 60) return "à l’instant";
  if ($diff < 3600) return "il y a " . floor($diff / 60) . " min";
  if ($diff < 86400) return "il y a " . floor($diff / 3600) . " h";
  if ($diff < 604800) return "il y a " . floor($diff / 86400) . " jours";
  return date("d/m/Y", $timestamp);
}
?>

<main class="fiche-ressource">
<?php if ($ressource): ?>
  <section class="details">
    <img src="<?= htmlspecialchars(Ressource::getPosterUrl($ressource)); ?>" 
         alt="Image de la ressource" class="visuel">

    <div class="infos">
      <h2><?= htmlspecialchars($ressource['titre']); ?></h2>
      <p><strong>Type :</strong> <?= htmlspecialchars($ressource['typeRessource']); ?></p>
      <!-- 🔹 Infos spécifiques selon le type -->
<?php if ($ressource['typeRessource'] === 'Livre'): ?>
  <p><strong>Auteur :</strong> <?= htmlspecialchars($ressource['auteur'] ?? 'Inconnu'); ?></p>
  <p><strong>Éditeur :</strong> <?= htmlspecialchars($ressource['editeur'] ?? 'Non précisé'); ?></p>
  <p><strong>Nombre de pages :</strong> <?= htmlspecialchars($ressource['nbrPage'] ?? '—'); ?></p>
  
<?php elseif ($ressource['typeRessource'] === 'Film'): ?>
  <p><strong>Synopsis :</strong> <?= nl2br(htmlspecialchars($ressource['synopsis'] ?? 'Non renseigné')); ?></p>
  <p><strong>Casting & Infos techniques :</strong> <?= htmlspecialchars($ressource['castingEtInfoTechnique'] ?? '—'); ?></p>
  <?php if (!empty($ressource['duree'])): ?>
    <p><strong>Durée :</strong> <?= htmlspecialchars($ressource['duree']); ?> min</p>
  <?php endif; ?>
<?php endif; ?>


      <!-- 🏷️ GENRES CLIQUABLES -->
      <p><strong>Genre :</strong>
        <?php foreach (explode(',', $ressource['genre']) as $g): ?>
          <a href="genre.php?name=<?= urlencode(trim($g)) ?>" class="tag-link">
            <?= htmlspecialchars(trim($g)) ?>
          </a>
        <?php endforeach; ?>
      </p>

      <!-- 🏷️ THEMES CLIQUABLES -->
      <?php if (!empty($ressource['theme'])): ?>
        <p><strong>Thèmes :</strong>
          <?php foreach (explode(',', $ressource['theme']) as $t): ?>
<a href="genre.php?name=<?= urlencode(trim($t)) ?>" class="tag-link">
              <?= htmlspecialchars(trim($t)) ?>
            </a>
          <?php endforeach; ?>
        </p>
      <?php endif; ?>

      <p><strong>Note moyenne :</strong> <?= htmlspecialchars($ressource['moyenne']); ?>/5 ⭐</p>

      <!-- 📊 Statistiques de notes -->
      <?php if (!empty($noteStats)): ?>
        <div class="note-stats">
          <h4>📊 Statistiques des notes</h4>
          <?php
            $totalVotes = array_sum($noteStats);
            foreach ($noteStats as $note => $count):
              $percentage = $totalVotes > 0 ? round(($count / $totalVotes) * 100) : 0;
          ?>
            <div class="note-row">
              <span class="stars-label"><?= $note ?>⭐</span>
              <div class="bar">
                <div class="bar-fill" style="width: <?= $percentage ?>%"></div>
              </div>
              <span class="count"><?= $count ?> vote<?= $count > 1 ? 's' : '' ?></span>
            </div>
          <?php endforeach; ?>
          <p class="total">Total : <?= $totalVotes ?> vote<?= $totalVotes > 1 ? 's' : '' ?></p>
        </div>
      <?php endif; ?>
      <?php if (!empty($ressource['prix'])): ?>
  <hr>
  <p class="prix-ressource">
    <strong>💰 Prix :</strong> <?= htmlspecialchars(number_format($ressource['prix'], 2, ',', ' ')); ?> €
  </p>
<?php endif; ?>

    </div>
  </section>

  <!-- 💬 COMMENTAIRES -->
  <section class="commentaires">
    <h3>💬 Commentaires</h3>

    <!-- Tri des commentaires -->
    <form method="GET" class="sort-form" style="margin-bottom:1rem;">
      <input type="hidden" name="id" value="<?= (int)$ressource['id'] ?>">
      <label for="sort">Trier par :</label>
      <select name="sort" id="sort" onchange="this.form.submit()">
        <option value="recent" <?= ($_GET['sort'] ?? 'recent') === 'recent' ? 'selected' : '' ?>>🕒 Plus récents</option>
        <option value="top" <?= ($_GET['sort'] ?? '') === 'top' ? 'selected' : '' ?>>⭐ Mieux notés</option>
        <option value="low" <?= ($_GET['sort'] ?? '') === 'low' ? 'selected' : '' ?>>🔽 Moins bien notés</option>
      </select>
    </form>

    <?php if (empty($commentaires)): ?>
      <p>Aucun commentaire pour cette ressource.</p>
    <?php else: ?>
      <?php foreach ($commentaires as $c): ?>
        <?php $isUserComment = isset($_SESSION['user']) && $_SESSION['user']['prenom'] === $c['prenom'] && $_SESSION['user']['nom'] === $c['nom']; ?>

        <article class="commentaire <?= $isUserComment ? 'commentaire-user' : '' ?>">
          <header>
            <strong><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']); ?></strong>
            <span class="note">⭐ <?= htmlspecialchars($c['note']); ?>/5</span>

            <?php if ($isUserComment): ?>
              <div class="comment-actions">
                <button class="edit-btn" 
                        data-note="<?= htmlspecialchars($c['note']) ?>" 
                        data-comment="<?= htmlspecialchars($c['commentaire']) ?>">
                  ✏️ Modifier
                </button>

                <form method="POST" class="delete-form"
                      onsubmit="return confirm('Supprimer ton commentaire ?');"
                      style="display:inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <button type="submit" class="delete-btn">🗑️ Supprimer</button>
                </form>
              </div>
            <?php endif; ?>
          </header>

          <p><?= nl2br(htmlspecialchars($c['commentaire'])); ?></p>
          <small>Posté <?= htmlspecialchars(timeAgo($c['date_evaluation'])); ?></small>
        </article>
      <?php endforeach; ?>

      <!-- Formulaire d'édition -->
      <section id="edit-section" class="hidden">
        <h4>✏️ Modifier ton commentaire</h4>
        <form method="POST" id="edit-form" class="form-commentaire">
          <?= csrf_field() ?>
          <div class="rating" id="edit-rating">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <span class="star" data-value="<?= $i ?>">★</span>
            <?php endfor; ?>
          </div>
          <input type="hidden" name="note" id="edit-note" required>
          <textarea name="commentaire" id="edit-commentaire" rows="4" required></textarea>
          <button type="submit">💾 Enregistrer</button>
          <button type="button" id="cancel-edit">❌ Annuler</button>
        </form>
      </section>
    <?php endif; ?>

    <!-- Messages -->
    <?php if (isset($_GET['success'])): ?>
      <p class="success">✅ Commentaire enregistré avec succès.</p>
    <?php elseif (isset($_GET['updated'])): ?>
      <p class="info">✏️ Commentaire mis à jour.</p>
    <?php elseif (isset($_GET['deleted'])): ?>
      <p class="info">🗑️ Commentaire supprimé avec succès.</p>
    <?php elseif (isset($_GET['error'])): ?>
      <p class="error">⚠️ Remplis tous les champs correctement.</p>
    <?php endif; ?>

    <!-- Formulaire d'ajout -->
   <!-- Formulaire d'ajout -->
<?php if (isset($_SESSION['user'])): ?>
  <?php
  // 🔍 Vérifie si l'utilisateur est mute
  $muteStmt = $pdo->prepare("SELECT est_mute, raison_mute FROM Utilisateur WHERE id = ?");
  $muteStmt->execute([$_SESSION['user']['id']]);
  $muteData = $muteStmt->fetch(PDO::FETCH_ASSOC);
  ?>

  <?php if ($muteData && $muteData['est_mute']): ?>
    <div class="mute-warning">
      🚫 Vous ne pouvez pas laisser de commentaire.<br>
      <strong>Raison :</strong> <?= htmlspecialchars($muteData['raison_mute']) ?>
    </div>
  <?php else: ?>
    <hr>
    <h4>🖊️ Laisser un commentaire</h4>

    <form method="POST" class="form-commentaire">
      <?= csrf_field() ?>
      <label>Note :</label>
      <div class="rating" id="rating">
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <span class="star" data-value="<?= $i ?>">★</span>
        <?php endfor; ?>
      </div>
      <input type="hidden" name="note" id="note" required>

      <label for="commentaire">Commentaire :</label>
      <textarea name="commentaire" id="commentaire" rows="4" required></textarea>

      <button type="submit">Publier</button>
    </form>
  <?php endif; ?>
<?php else: ?>
  <p><a href="login.php">Connecte-toi</a> pour laisser un commentaire.</p>
<?php endif; ?>

  </section>
<?php else: ?>
  <p>⚠️ Ressource introuvable.</p>
<?php endif; ?>
</main>

<!-- 🔁 Navigation entre les ressources -->
<?php if ($prev || $next): ?>
  <nav class="nav-details">
    <?php if ($prev): ?>
      <a href="details.php?id=<?= $prev['id'] ?>" class="nav-link prev">⬅ <?= htmlspecialchars($prev['titre']) ?></a>
    <?php endif; ?>
    <?php if ($next): ?>
      <a href="details.php?id=<?= $next['id'] ?>" class="nav-link next"><?= htmlspecialchars($next['titre']) ?> ➡</a>
    <?php endif; ?>
  </nav>
<?php endif; ?>

<!-- ⭐ JS des notes + édition -->
<script>
// === Formulaire d'ajout ===
document.addEventListener('DOMContentLoaded', () => {
  const addStars = document.querySelectorAll('#rating .star');
  const addHiddenInput = document.getElementById('note');
  addStars.forEach(star => {
    star.addEventListener('click', () => {
      const value = parseInt(star.dataset.value);
      addHiddenInput.value = value;
      addStars.forEach(s => s.classList.toggle('active', parseInt(s.dataset.value) <= value));
    });
  });
});

// === Formulaire d'édition ===
document.addEventListener('DOMContentLoaded', () => {
  const editButtons = document.querySelectorAll('.edit-btn');
  const editSection = document.getElementById('edit-section');
  const editTextarea = document.getElementById('edit-commentaire');
  const editHiddenInput = document.getElementById('edit-note');
  const cancelBtn = document.getElementById('cancel-edit');
  const editStars = document.querySelectorAll('#edit-rating .star');

  editStars.forEach(star => {
    star.addEventListener('click', () => {
      const value = parseInt(star.dataset.value);
      editHiddenInput.value = value;
      editStars.forEach(s => s.classList.toggle('active', parseInt(s.dataset.value) <= value));
    });
  });

  editButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      editSection.classList.remove('hidden');
      window.scrollTo({ top: editSection.offsetTop, behavior: 'smooth' });
      editTextarea.value = btn.dataset.comment;
      const noteValue = parseInt(btn.dataset.note);
      editHiddenInput.value = noteValue;
      editStars.forEach(s => s.classList.toggle('active', parseInt(s.dataset.value) <= noteValue));
    });
  });

  cancelBtn.addEventListener('click', () => {
    editSection.classList.add('hidden');
    editTextarea.value = '';
    editHiddenInput.value = '';
    editStars.forEach(s => s.classList.remove('active'));
  });
});
</script>

<!-- 🔔 Toast notifications -->
<script>
function showToast(message, type = 'info') {
  const toast = document.getElementById('toast');
  toast.textContent = message;
  toast.className = 'toast ' + type + ' show';
  setTimeout(() => toast.classList.remove('show'), 3500);
}

window.addEventListener('DOMContentLoaded', () => {
  const params = new URLSearchParams(window.location.search);
  if (params.has('success')) showToast('✅ Commentaire ajouté avec succès', 'success');
  if (params.has('updated')) showToast('✏️ Commentaire mis à jour', 'info');
  if (params.has('deleted')) showToast('🗑️ Commentaire supprimé', 'info');
  if (params.has('error')) showToast('⚠️ Erreur : vérifie les champs du formulaire', 'error');
});
</script>

<div id="toast" class="toast"></div>

<?php include __DIR__ . '/includes/footer.php'; ?>
