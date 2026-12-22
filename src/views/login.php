<section class="narrow">
  <h1>Connexion</h1>
  <form method="post" class="form panel">
    <?= csrf_field() ?>
    <label>E-mail <input type="email" name="email" value="<?= e(posted('email')) ?>" required autocomplete="email" autofocus></label>
    <label>Mot de passe <input type="password" name="password" required autocomplete="current-password"></label>
    <button type="submit" class="btn">Se connecter</button>
  </form>
  <p class="center">Pas encore de compte ? <a href="register.php">Inscription</a></p>
</section>
