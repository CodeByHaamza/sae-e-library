document.addEventListener("DOMContentLoaded", () => {
  const openBtn = document.getElementById("open-filters");
  const modal = document.getElementById("filters-modal");
  const closeBtn = document.getElementById("close-filters");
  const applyBtn = document.getElementById("apply-filters");
  const resetBtn = document.getElementById("reset-filters");
  const resultsDiv = document.getElementById("results");
  const counter = document.getElementById("results-count");
  const range = document.getElementById("note-range");
  const rangeVal = document.getElementById("note-value");
  const form = document.getElementById("filter-form");

  // 🎚️ Slider dynamique
  range?.addEventListener("input", () => (rangeVal.textContent = range.value));

  // 🎛️ Ouvrir / fermer la modale
  openBtn?.addEventListener("click", () => modal.classList.remove("hidden"));
  closeBtn?.addEventListener("click", () => modal.classList.add("hidden"));

  // ♻️ Réinitialiser (vide le formulaire et recharge tout)
  resetBtn?.addEventListener("click", async () => {
    form.reset();
    rangeVal.textContent = "1";
    await applyFilters(true);
  });

  // ✅ Appliquer les filtres
  applyBtn?.addEventListener("click", async () => applyFilters());

  // ⚙️ Fonction principale
  async function applyFilters(reset = false) {
    const params = new URLSearchParams(reset ? {} : new FormData(form));
    const url = `ressources.php?${params.toString()}`;
    console.log("➡️ URL envoyée :", url);

    resultsDiv.innerHTML = "<p style='text-align:center;'>⏳ Chargement...</p>";

    try {
      const response = await fetch(url, {
        headers: { "X-Requested-With": "XMLHttpRequest" },
      });
      if (!response.ok) throw new Error("HTTP " + response.status);

      const html = await response.text();
      const parser = new DOMParser();
      const doc = parser.parseFromString(html, "text/html");

      const newResults = doc.querySelector("#results");
      const newCount = doc.querySelector("#results-count");

      if (newResults) resultsDiv.innerHTML = newResults.innerHTML;
      if (newCount) counter.innerHTML = newCount.innerHTML;

      modal.classList.add("hidden");
    } catch (err) {
      console.error("Erreur AJAX :", err);
      resultsDiv.innerHTML =
        "<p style='text-align:center;color:red;'>❌ Erreur lors du filtrage.</p>";
    }
  }
});
