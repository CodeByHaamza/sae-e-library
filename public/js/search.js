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
      fetch(`/src/controllers/SearchController.php?q=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(data => {
          if (!data.length) {
            resultsBox.innerHTML = "<p class='no-results'>Aucun résultat</p>";
            resultsBox.style.display = "block";
            return;
          }

          resultsBox.innerHTML = data.map(r => `
            <a href="/details.php?id=${r.id}" class="search-item">
              <img src="${r.image_url ? r.image_url : '/img/default_cover.png'}" alt="">
              <span>${r.titre}</span>
            </a>
          `).join("");
          resultsBox.style.display = "block";
        })
        .catch(() => {
          resultsBox.innerHTML = "<p class='no-results'>Erreur de recherche</p>";
          resultsBox.style.display = "block";
        });
    }, 250);
  });

  // Fermer le menu quand on clique ailleurs
  document.addEventListener("click", e => {
    if (!resultsBox.contains(e.target) && e.target !== input) {
      resultsBox.innerHTML = "";
      resultsBox.style.display = "none";
    }
  });
});
