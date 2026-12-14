<?php require __DIR__ . '/includes/header.php'; ?>
<main class="container">
  <h1>➕ Créer un catalogue</h1>

  <?php if (!empty($error)): ?>
    <div class="alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" action="catalogue_create.php" class="vertical-form">
    <label for="nom">Nom :</label>
    <input id="nom" name="nom" type="text" required>

    <label for="description">Description :</label>
    <textarea id="description" name="description" required></textarea>

    <button class="btn btn-big">✅ Créer le catalogue</button>
  </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

<style>
.vertical-form label{margin-top:.5rem;display:block}
.vertical-form input,.vertical-form textarea{width:100%;padding:.6rem;border:1px solid #ddd;border-radius:8px}
.alert-error{background:#fdecea;color:#c82333;border:1px solid #f5c6cb;padding:10px;border-radius:8px;margin-bottom:1rem}
.btn-big{display:block;width:100%;background:#28a745;color:#fff;border:none;padding:14px;font-size:1.1rem;border-radius:10px;margin-top:1rem}
.btn-big:hover{background:#218838}
</style>
