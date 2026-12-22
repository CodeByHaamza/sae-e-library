<section class="narrow">
  <h1>Inscription</h1>
  <form method="post" class="form panel">
    <?= csrf_field() ?>
    <label>Prénom <input name="prenom" value="<?= e(posted('prenom')) ?>" maxlength="100" required autocomplete="given-name"></label>
    <label>Nom <input name="nom" value="<?= e(posted('nom')) ?>" maxlength="100" required autocomplete="family-name"></label>
    <label>E-mail <input type="email" name="email" value="<?= e(posted('email')) ?>" maxlength="150" required autocomplete="email"></label>
    <label>Mot de passe <input type="password" name="password" minlength="6" required autocomplete="new-password"><small>6 caractères au minimum.</small></label>
    <button type="submit" class="btn">Créer mon compte</button>
  </form>
  <p class="center">Déjà inscrit ? <a href="login.php">Connexion</a></p>
</section>
