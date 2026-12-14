<main class="container">
  <section class="hero">
    <h1>📚 Bienvenue sur <span class="accent">E-Library</span></h1>
    <p>Explorez, notez et partagez vos coups de cœur culturels.</p>
    <div class="hero-buttons">
      <a href="ressources.php" class="btn">Découvrir les ressources</a>
      <?php if (empty($_SESSION['user'])): ?>
        <a href="register.php" class="btn secondary">Créer un compte</a>
      <?php endif; ?>
    </div>
  </section>

  <section class="highlights">
    <div class="highlights-header">
      <h2>🔥 Ressources populaires</h2>
    </div>

    <?php if (empty($resources)): ?>
      <p style="text-align:center;margin-top:2rem;">Aucune ressource populaire trouvée 😢</p>
    <?php else: ?>
      <div class="carousel-wrapper">
        <button class="carousel-btn prev" aria-label="Précédent">‹</button>
        <div class="carousel-track">
          <?php foreach ($resources as $res): ?>
            <?php $poster = Ressource::getPosterUrl($res); ?>
            <article class="card">
  <a href="details.php?id=<?= (int)$res['id'] ?>" class="card-link">
    <div class="card-media">
      <img src="<?= htmlspecialchars($poster) ?>" alt="Affiche <?= htmlspecialchars($res['titre']) ?>">
    </div>
    <div class="card-body">
      <h3><?= htmlspecialchars($res['titre']) ?></h3>
      <p><strong>Genre :</strong> <?= htmlspecialchars($res['genre']) ?></p>
      <p><strong>Type :</strong> <?= htmlspecialchars($res['typeRessource']) ?></p>
      <p>⭐ <?= htmlspecialchars($res['moyenne'] ?? '—') ?>/5</p>
    </div>
  </a>
</article>

          <?php endforeach; ?>
        </div>
        <button class="carousel-btn next" aria-label="Suivant">›</button>
      </div>
    <?php endif; ?>
  </section>
</main>

<script>
const track = document.querySelector('.carousel-track');
const prev = document.querySelector('.carousel-btn.prev');
const next = document.querySelector('.carousel-btn.next');
next?.addEventListener('click', () => track.scrollBy({ left: 400, behavior: 'smooth' }));
prev?.addEventListener('click', () => track.scrollBy({ left: -400, behavior: 'smooth' }));
</script>
