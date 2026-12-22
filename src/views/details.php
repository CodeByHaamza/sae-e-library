<?php
$id = (int) $ressource['id'];
$total = array_sum($votes);
$facts = $ressource['typeRessource'] === 'Livre'
    ? ['Auteur' => $ressource['auteur'], 'Éditeur' => $ressource['editeur'], 'Format' => $ressource['typeLivre'],
       'Pages' => $ressource['nbrPage'], 'ISBN' => $ressource['isbn']]
    : ['Durée' => $ressource['duree'] ? $ressource['duree'] . ' min' : null, 'Casting' => $ressource['castingEtInfoTechnique'],
       'Sous-titres' => $ressource['sousTitres']];
$facts += ['Année' => $ressource['anneeProduction'] === null ? null : format_year((int) $ressource['anneeProduction']),
    'Se passe à' => $ressource['paysIntrigue'], 'Langues' => $ressource['langues'],
    'Prix' => $ressource['prix'] === null ? null : number_format((float) $ressource['prix'], 2, ',', ' ') . ' €'];
?>
<article class="work">
  <?php $r = $ressource; require __DIR__ . '/includes/cover.php'; ?>
  <div>
    <p class="meta"><?= e($ressource['typeRessource']) ?></p>
    <h1><?= e($ressource['titre']) ?></h1>
    <p class="score"><span class="stars"><?= rating($ressource['moyenne']) ?></span> <span class="meta"><?= $total > 0 ? "$total avis" : '' ?></span></p>
    <?php if (!empty($ressource['synopsis'])): ?><p><?= nl2br(e($ressource['synopsis'])) ?></p><?php endif; ?>
    <dl>
      <?php foreach (array_filter($facts, static fn($value) => $value !== null && $value !== '') as $label => $value): ?>
        <dt><?= $label ?></dt><dd><?= e($value) ?></dd>
      <?php endforeach; ?>
    </dl>
    <p class="tags">
      <?php foreach (array_unique([...tags($ressource['genre']), ...tags($ressource['themes'])]) as $tag): ?>
        <a href="genre.php?name=<?= urlencode($tag) ?>"><?= e($tag) ?></a>
      <?php endforeach; ?>
    </p>
    <?php if ($isStaff): ?><p><a href="modifier.php?id=<?= $id ?>" class="btn small quiet">Modifier la fiche</a></p><?php endif; ?>
  </div>
</article>

<section class="reviews">
  <div>
    <h2>Avis</h2>
    <?php if ($total > 0): ?>
      <ul class="votes">
        <?php foreach ($votes as $note => $count): ?>
          <li><span><?= $note ?> ★</span><meter min="0" max="<?= $total ?>" value="<?= $count ?>"></meter><span><?= $count ?></span></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <?php if ($user === null): ?>
      <p><a href="login.php">Connecte-toi</a> pour donner ton avis.</p>
    <?php elseif ($user['est_mute']): ?>
      <p class="notice error">Tu ne peux plus publier d’avis pour le moment. Raison : <?= e($user['raison_mute']) ?></p>
    <?php else: ?>
      <form method="post" class="form" id="avis">
        <h3><?= $mine === null ? 'Donner mon avis' : 'Modifier mon avis' ?></h3>
        <?= csrf_field() ?>
        <?php $chosen = (int) (posted('note') ?: $mine['note'] ?? 0); ?>
        <fieldset class="rate">
          <legend>Note</legend>
          <?php for ($note = 5; $note >= 1; $note--): ?>
            <input type="radio" name="note" value="<?= $note ?>" id="note-<?= $note ?>" required<?= $chosen === $note ? ' checked' : '' ?>>
            <label for="note-<?= $note ?>" title="<?= $note ?> sur 5"><span class="hidden"><?= $note ?> sur 5</span></label>
          <?php endfor; ?>
        </fieldset>
        <label>Commentaire <textarea name="commentaire" rows="4" maxlength="2000" required><?= e(posted('commentaire') ?: $mine['commentaire'] ?? '') ?></textarea></label>
        <button class="btn"><?= $mine === null ? 'Publier' : 'Enregistrer' ?></button>
      </form>
    <?php endif; ?>
  </div>

  <div>
    <?php if (count($reviews) > 1): ?>
      <form method="get" class="sort">
        <input type="hidden" name="id" value="<?= $id ?>">
        <label>Trier <select name="sort" data-autosubmit>
          <?php foreach (Commentaire::SORTS as $key => [$label]): ?>
            <option value="<?= $key ?>"<?= $sort === $key ? ' selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select></label>
        <noscript><button class="btn small">Trier</button></noscript>
      </form>
    <?php endif; ?>
    <?php if ($reviews === []): ?>
      <p class="empty">Personne n’a encore donné son avis.</p>
    <?php endif; ?>
    <?php foreach ($reviews as $review): $isMine = $review === $mine; ?>
      <article class="review<?= $isMine ? ' mine' : '' ?>">
        <header>
          <strong><?= e($review['prenom'] . ' ' . $review['nom']) ?></strong>
          <span class="stars" title="<?= (int) $review['note'] ?> sur 5"><?= str_repeat('★', (int) $review['note']) ?></span>
          <time><?= time_ago($review['date_evaluation']) ?></time>
        </header>
        <p><?= nl2br(e($review['commentaire'])) ?></p>
        <?php if ($isMine): ?>
          <?= post_button("details.php?id=$id", 'Supprimer mon avis', ['action' => 'delete'], 'link danger', 'Supprimer ton avis ?') ?>
        <?php elseif (($user['role'] ?? '') === 'Administrateur'): ?>
          <?= post_button("details.php?id=$id", 'Retirer cet avis', ['action' => 'delete', 'auteur' => $review['id_utilisateur']], 'link danger', 'Retirer cet avis ?') ?>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<nav class="neighbours" aria-label="Autres œuvres">
  <?php if ($previous !== null): ?><a href="details.php?id=<?= (int) $previous['id'] ?>" rel="prev">← <?= e($previous['titre']) ?></a><?php endif; ?>
  <?php if ($next !== null): ?><a href="details.php?id=<?= (int) $next['id'] ?>" rel="next"><?= e($next['titre']) ?> →</a><?php endif; ?>
</nav>
