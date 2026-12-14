# Changelog

## [1.1.0] - 2026-12-14
### Ajouté
- Protection CSRF (`src/config/csrf.php`) sur l'authentification, les ressources et les commentaires.
- Endpoint de santé JSON `/health.php` et healthcheck Docker Compose sur `app`.
- Test HTTP authentifié de bout en bout dans la CI GitHub Actions.
- Cartouche académique officiel **IUT Nice Côte d'Azur · Université Côte d'Azur** (BUT 2), maquette UI animée (`assets/ui-preview.svg`) et galerie UML intégrée au README.

## [1.0.0] - 2026-12-14
### Remise au propre depuis l'archive SAÉ R307 (BUT 2)
- Externalisation des accès MariaDB vers variables d'environnement (`.env.example`).
- Nettoyage des données de démo dans `sql/e-library.sql`, ajout colonne `image_profil`, normalisation `utf8mb4_unicode_ci`.
- Correction de `DetailsController`, `SelectionController`, vue `404.php` et échappement XSS côté JS.
- Ajout `Dockerfile`, `docker-compose.yml`, tests d'intégration et CI GitHub Actions.
