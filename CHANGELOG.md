# Changelog

## [1.2.1] - 2026-12-22
- Les dates suivent l'heure de Paris.
- Le mot « Note » est revenu devant les étoiles.
- README illustré par le vrai site.

## [1.2.0] - 2026-12-22
### Corrigé
- **Installation** : `docker compose up` sur un poste neuf laissait une base à moitié vide. Le premier émoji des commentaires arrêtait l'import, et le conteneur redémarrait sans la table des comptes.
- Supprimer une œuvre, un catalogue, une sélection ou un compte, changer un rôle et se déconnecter passaient par un simple lien, sans jeton CSRF. Créer ou modifier un rayon et changer sa photo n'en demandaient pas non plus.
- Un droit retiré ou un compte supprimé restait valable jusqu'à la déconnexion. L'identifiant de session change maintenant à la connexion.
- Un administrateur pouvait se rétrograder ou se supprimer lui-même, et laisser le site sans personne.
- Les filtres avec un mot-clé finissaient en erreur 500, et la barre de recherche ouvrait les catalogues sans rien chercher.
- La recherche par auteur ne trouvait rien, et les thèmes n'apparaissaient jamais sur les fiches.
- Deux livres sans ISBN ne pouvaient pas coexister ; un refus laissait une œuvre incomplète.
- Modifier une œuvre la retirait de ses autres catalogues, et changer un livre en film perdait sa fiche.
- Les œuvres d'avant 1800 ne pouvaient plus être modifiées.
- Supprimer un bibliothécaire faisait disparaître ses catalogues et ses sélections du site.
- Deux personnes du même nom voyaient les boutons « modifier » et « supprimer » sur l'avis de l'autre.
- Une photo de profil était acceptée d'après son nom, sans regarder son contenu.

### Ajouté
- Nouvelle interface, aux couleurs du README, utilisable au clavier et sur téléphone.
- Filtres par thème et par période, adresse à partager, recherche dans les listes de gestion.
- Couverture dessinée quand l'image manque ou ne charge pas.
- L'administration peut retirer un avis.
- 22 parcours HTTP dans `tests/test_http.py`, et une installation complète dans la CI.

### Modifié
- Catalogues et sélections partagent un modèle, un contrôleur et des vues. Le code passe par `src/bootstrap.php`, une base commune de contrôleurs et une de modèles.
- Les photos de profil sont dans un volume Docker : elles survivent à une reconstruction de l'image.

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
