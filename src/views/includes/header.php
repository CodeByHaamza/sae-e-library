<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> · E-Library</title>
  <link rel="icon" href="img/E-Library-crop.ico">
  <link rel="stylesheet" href="css/style.css">
  <script src="js/app.js" defer></script>
</head>
<body>
<a class="skip" href="#contenu">Aller au contenu</a>
<header class="site-header">
  <a href="index.php" class="brand">E<span>-</span>Library</a>
  <form action="ressources.php" method="get" role="search" class="search" autocomplete="off">
    <input type="search" name="q" id="search" placeholder="Titre, auteur, genre…" aria-label="Rechercher une œuvre"
           aria-controls="search-results" value="<?= e(query('q')) ?>">
    <div id="search-results" class="search-results" hidden></div>
  </form>
  <nav aria-label="Navigation principale">
    <?php foreach (['ressources.php' => 'Œuvres', 'catalogue.php' => 'Catalogues', 'selection.php' => 'Sélections',
        'top.php' => 'Top 10', 'nouveautes.php' => 'Nouveautés'] as $url => $label): ?>
      <a href="<?= $url ?>"<?= basename($_SERVER['SCRIPT_NAME']) === $url ? ' aria-current="page"' : '' ?>><?= $label ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="account">
    <?php if ($user === null): ?>
      <a href="login.php">Connexion</a>
      <a href="register.php" class="btn small">Inscription</a>
    <?php else: ?>
      <?php if ($isStaff): ?>
        <details class="menu">
          <summary class="btn small quiet">Gérer</summary>
          <div>
            <a href="ajout.php">Ajouter une œuvre</a>
            <a href="gestion.php">Œuvres</a>
            <a href="catalogue_manage.php">Catalogues</a>
            <a href="selection_manage.php">Sélections</a>
            <?php if ($user['role'] === 'Administrateur'): ?><a href="admin.php">Comptes</a><?php endif; ?>
          </div>
        </details>
      <?php endif; ?>
      <a href="profile.php">Mon profil</a>
      <?= post_button('logout.php', 'Déconnexion', class: 'link') ?>
    <?php endif; ?>
  </div>
</header>
<main id="contenu">
<?php if ($flash !== null): ?>
  <p class="notice <?= e($flash['type']) ?>" role="status"><?= e($flash['text']) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <p class="notice error" role="alert"><?= e($error) ?></p>
<?php endif; ?>
