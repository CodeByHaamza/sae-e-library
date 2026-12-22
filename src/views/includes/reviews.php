<?php /** Avis d'une personne ($reviews), avec le titre de chaque œuvre. */ ?>
<?php if ($reviews === []): ?>
  <p class="empty">Aucun avis pour le moment.</p>
<?php endif; ?>
<?php foreach ($reviews as $review): ?>
  <article class="review">
    <header>
      <a href="details.php?id=<?= (int) $review['id_ressource'] ?>"><strong><?= e($review['titre']) ?></strong></a>
      <span class="stars"><?= str_repeat('★', (int) $review['note']) ?></span>
      <time><?= format_date($review['date_evaluation']) ?></time>
    </header>
    <p><?= nl2br(e($review['commentaire'])) ?></p>
  </article>
<?php endforeach; ?>
