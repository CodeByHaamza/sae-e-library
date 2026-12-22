// Le site marche sans ce fichier : il ajoute seulement les suggestions, le tri immédiat et les confirmations.

const debounce = (wait, run) => {
  let timer;
  return (...args) => { clearTimeout(timer); timer = setTimeout(run, wait, ...args); };
};

// Une couverture qui ne charge pas laisse voir le titre dessiné derrière.
const dropBroken = (image) => image.closest('.cover') && image.remove();
document.addEventListener('error', (event) => event.target.tagName === 'IMG' && dropBroken(event.target), true);
document.querySelectorAll('.cover img').forEach((image) => image.complete && !image.naturalWidth && dropBroken(image));

document.addEventListener('submit', (event) => {
  const question = event.target.dataset.confirm;
  if (question && !confirm(question)) event.preventDefault();
});

document.addEventListener('change', (event) => {
  if ('autosubmit' in event.target.dataset) event.target.form.submit();
});

// Suggestions sous la barre de recherche.
const search = document.getElementById('search');
const suggestions = document.getElementById('search-results');
let asked = 0;

const suggest = debounce(180, async () => {
  const text = search.value.trim();
  const request = ++asked;
  if (text.length < 2) { suggestions.hidden = true; return; }
  const answer = await fetch(`search.php?q=${encodeURIComponent(text)}`).then((r) => r.json()).catch(() => []);
  if (request !== asked) return; // une frappe plus récente est déjà partie
  suggestions.replaceChildren(...(answer.length ? answer.map((work) => {
    const link = Object.assign(document.createElement('a'), { href: `details.php?id=${work.id}` });
    const title = Object.assign(document.createElement('strong'), { textContent: work.titre });
    const detail = Object.assign(document.createElement('span'), { textContent: work.auteur ?? work.typeRessource, className: 'meta' });
    link.append(title, detail);
    return link;
  }) : [Object.assign(document.createElement('p'), { textContent: 'Aucun résultat', className: 'meta' })]));
  suggestions.hidden = false;
});

search.addEventListener('input', suggest);
search.form.addEventListener('keydown', (event) => {
  const links = [...suggestions.querySelectorAll('a')];
  const step = { ArrowDown: 1, ArrowUp: -1 }[event.key];
  if (event.key === 'Escape') { suggestions.hidden = true; search.focus(); }
  if (!step || suggestions.hidden || !links.length) return;
  event.preventDefault();
  const next = links.indexOf(document.activeElement) + step;
  (next < 0 ? search : links[next % links.length]).focus();
});
document.addEventListener('click', (event) => {
  if (!search.form.contains(event.target)) suggestions.hidden = true;
  document.querySelectorAll('.menu[open]').forEach((menu) => menu.contains(event.target) || (menu.open = false));
});

// Filtres : les résultats suivent, et l'adresse aussi, pour pouvoir la partager.
const filters = document.getElementById('filters');
if (filters) {
  const results = document.getElementById('results');
  const refresh = debounce(250, async () => {
    const chosen = [...new FormData(filters)].filter(([, value]) => value !== '');
    const url = `ressources.php?${new URLSearchParams(chosen)}`;
    const answer = await fetch(url, { headers: { 'X-Requested-With': 'fetch' } });
    if (!answer.ok) { location.href = url; return; }
    results.innerHTML = await answer.text();
    history.replaceState(null, '', url);
  });
  filters.addEventListener('input', refresh);
  filters.addEventListener('submit', (event) => { event.preventDefault(); refresh(); });
}

// Filtre d'une liste déjà affichée.
const plain = (text) => text.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase();
document.querySelectorAll('[data-filter]').forEach((input) => {
  const items = [...document.querySelectorAll(input.dataset.filter)].map((item) => [item, plain(item.textContent)]);
  input.addEventListener('input', () => items.forEach(([item, text]) => { item.hidden = !text.includes(plain(input.value)); }));
});

// Fiche d'une œuvre : seuls les champs du type choisi restent, et partent.
document.querySelector('#work-form [name=typeRessource]')?.addEventListener('change', (event) => {
  document.querySelectorAll('[data-type]').forEach((group) => {
    group.hidden = group.disabled = group.dataset.type !== event.target.value;
  });
});
