# Contribuer

```bash
docker compose up --build   # http://localhost:8080
python3 tests/test_http.py http://localhost:8080
```

## Conventions

- **PHP** : `declare(strict_types=1)`. Un contrôleur hérite de `Controller` et passe par `submitted()` ou `requirePost()` avant de modifier quoi que ce soit.
- **SQL** : dans les modèles seulement, par `run`, `row` ou `rows`.
- **Vues** : tout texte passe par `e()`, toute action par `post_button()`.
- **Commits** : [Conventional Commits](https://www.conventionalcommits.org/fr/) en français, un sujet par commit.
- **Bug corrigé** : un test qui échoue sans la correction.
