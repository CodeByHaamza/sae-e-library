<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>E-Library</title>
  <!-- ✅ Chemin corrigé -->
  <link rel="stylesheet" href="css/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- ✅ Favicon corrigé -->
  <link rel="icon" type="image/x-icon" href="img/E-Library-crop.ico">
</head>

<body>
<header class="site-header">
  <!-- 🟣 LOGO -->
  <div class="brand">
    <h1><a href="index.php">E-Library</a></h1>
  </div>

  <!-- 🔍 BARRE DE RECHERCHE -->
  <div class="search-container">
    <form action="catalogue.php" method="GET" class="search-bar" autocomplete="off">
      <input 
        type="text" 
        id="searchInput" 
        name="q" 
        placeholder="🔍 Rechercher un livre, film, auteur..." 
        value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
      >
    </form>
    <div id="searchResults" class="search-results"></div>
  </div>

  <!-- 🧭 NAVIGATION -->
  <nav>
    <a href="ressources.php">Ressources</a>
    <a href="catalogue.php">Catalogues</a>
    <a href="selection.php">Sélections</a>
    <a href="top.php">Top</a>
    <a href="nouveautes.php">Nouveautés</a>

    <?php if (
  !empty($_SESSION['user']) &&
  in_array($_SESSION['user']['role'], ['Bibliothecaire', 'Administrateur'])
): ?>
  <div class="dropdown">
    <button class="dropbtn">➕ Ajouter</button>
    <div class="dropdown-content">
      <a href="ajout.php">📘 Ressource</a>
      <a href="ajout_selection.php">📚 Sélection</a>
      <a href="catalogue_create.php">🗂️ Catalogue</a>
    </div>
  </div>
<?php endif; ?>

    <?php if (!empty($_SESSION['user'])): ?>
      <?php if ($_SESSION['user']['role'] === 'Administrateur'): ?>
        <a href="admin.php" class="btn small highlight">⚙️ Administration</a>
      <?php endif; ?>
      <a href="profile.php" class="btn small outline">👤 Mon profil</a>
      <a class="btn small secondary" href="logout.php">Déconnexion</a>
    <?php else: ?>
      <a class="btn small" href="login.php">Connexion</a>
      <a class="btn small secondary" href="register.php">Inscription</a>
    <?php endif; ?>
  </nav>

  <!-- 🖼️ Logo principal -->
  <header class="main-header">
    <a href="index.php" class="brand">
      <!-- ✅ Image corrigée -->
      <img src="img/E-Library.png" alt="Logo E-Library" class="logo">
      <span class="brand-name">E-Library</span>
    </a>
  </header>
  
  <script>
document.addEventListener("DOMContentLoaded", () => {
  const dropdown = document.querySelector(".dropdown");
  const button = dropdown?.querySelector(".dropbtn");

  if (button && dropdown) {
    button.addEventListener("click", (e) => {
      e.stopPropagation();
      dropdown.classList.toggle("active");
    });

    document.addEventListener("click", (e) => {
      if (!dropdown.contains(e.target)) {
        dropdown.classList.remove("active");
      }
    });
  }
});
</script>

</header>

<!-- 🔧 Script d'autocomplétion -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  const input = document.getElementById("searchInput");
  const resultsBox = document.getElementById("searchResults");
  let debounceTimer;

  input.addEventListener("input", () => {
    const query = input.value.trim();
    clearTimeout(debounceTimer);

    if (query.length < 2) {
      resultsBox.innerHTML = "";
      resultsBox.style.display = "none";
      return;
    }

    debounceTimer = setTimeout(() => {
      // ✅ Chemin corrigé
      fetch(`search.php?q=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(data => {
          if (!data.length) {
            resultsBox.innerHTML = "<p class='no-results'>Aucun résultat</p>";
            resultsBox.style.display = "block";
            return;
          }

          const escapeHtml = (str) => String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
          const escapeRegExp = (str) => str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
          const highlight = (text) => {
            const safeText = escapeHtml(text);
            const safeQuery = escapeRegExp(escapeHtml(query));
            const regex = new RegExp(`(${safeQuery})`, "gi");
            return safeText.replace(regex, "<mark>$1</mark>");
          };

          resultsBox.innerHTML = data.map(r => `
            <a href="details.php?id=${encodeURIComponent(r.id)}" class="search-item">
              <img src="${escapeHtml(r.image_url ? r.image_url : 'img/default_cover.png')}" alt="">
              <span>${highlight(r.titre)}</span>
            </a>
          `).join("");
          resultsBox.style.display = "block";
        })
        .catch(() => {
          resultsBox.innerHTML = "<p class='no-results'>Erreur de recherche</p>";
          resultsBox.style.display = "block";
        });
    }, 200);
  });

  document.addEventListener("click", e => {
    if (!resultsBox.contains(e.target) && e.target !== input) {
      resultsBox.innerHTML = "";
      resultsBox.style.display = "none";
    }
  });
});
</script>