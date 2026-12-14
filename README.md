<div align="center">

<img src="assets/banner.svg" alt="E-Library — Médiathèque numérique PHP 8.3 MVC et MariaDB" width="100%">

<br><br>

<a href="https://github.com/CodeByHaamza/sae-e-library/actions/workflows/ci.yml">
  <img src="https://img.shields.io/github/actions/workflow/status/CodeByHaamza/sae-e-library/ci.yml?branch=main&style=for-the-badge&label=CI&labelColor=0f172a&color=22c55e" alt="CI">
</a>
<img src="https://img.shields.io/badge/PHP-8.3%20MVC-777BB4?style=for-the-badge&labelColor=0f172a&logo=php&logoColor=white" alt="PHP 8.3">
<img src="https://img.shields.io/badge/MariaDB-11.4-4479A1?style=for-the-badge&labelColor=0f172a&logo=mariadb&logoColor=white" alt="MariaDB">
<img src="https://img.shields.io/badge/Docker-Compose-0ea5e9?style=for-the-badge&labelColor=0f172a&logo=docker&logoColor=white" alt="Docker">
<img src="https://img.shields.io/badge/Licence-MIT-a78bfa?style=for-the-badge&labelColor=0f172a" alt="MIT">

### Plateforme de médiathèque numérique développée en **SAE R307** (BUT 2 Informatique — Université Côte d'Azur), remise au propre avec Docker, tests d'intégration et CI/CD.

</div>

---

## Aperçu & Architecture MVC

<div align="center">
  <img src="assets/architecture.svg" alt="Architecture MVC Dockerisée de E-Library" width="100%">
</div>

- **Catalogue multimédia** : livres, films et ressources thématiques, filtrage par genre/thème/année/type.
- **Moteur de recherche AJAX** : autocomplétion temps réel (`public/search.php`) avec échappement XSS côté client et requêtes PDO préparées côté serveur.
- **Sélections & Catalogues éditoriaux** : création et édition de sélections thématiques par les bibliothécaires.
- **Évaluations & Avis** : système de notes (1 à 5 étoiles) et commentaires avec modération (mute/unmute).
- **Gestion des rôles** : `Normal`, `Bibliothecaire` (ajout/édition de ressources, catalogues et sélections) et `Administrateur` (tableau de bord de modération et gestion des comptes).

---

## Démarrage rapide

### Avec Docker Compose (recommandé)

```bash
cp .env.example .env
docker compose up --build
```

L'application est immédiatement accessible sur **http://localhost:8080** avec la base pré-remplie (`sql/e-library.sql`).

### En local (PHP + MariaDB / MySQL)

1. Importer la base :
   ```bash
   mysql -u root -p -e "CREATE DATABASE elibrary CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p elibrary < sql/e-library.sql
   ```
2. Définir les variables d'environnement (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, voir `.env.example`).
3. Lancer le serveur PHP et exécuter le test d'intégration :
   ```bash
   php tests/smoke.php
   php -S localhost:8080 -t public
   ```

---

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | `admin@elibrary.com` | `password` |
| Bibliothécaire | `marie.dupont@elibrary.com` | `password` |
| Utilisateur | `jean.martin@elibrary.com` | `password` |

---

## Structure du dépôt

```text
sae-e-library/
├── .github/workflows/ci.yml   # Lint PHP, tests d'intégration MariaDB, smoke HTTP & build Docker
├── assets/                    # Bannières et schémas SVG animés
├── docs/                      # Cahier des charges, spécifications, UML, MLD & support oral
├── public/                    # Points d'entrée HTTP, CSS, JS et médias
├── sql/e-library.sql          # Schéma complet & jeu de données de démonstration
├── src/
│   ├── config/database.php    # Connexion PDO pilotée par variables d'environnement
│   ├── controllers/           # Contrôleurs MVC
│   ├── models/                # Modèles PDO
│   └── views/                 # Vues HTML/PHP (incluant 404.php)
├── tests/smoke.php            # Tests d'intégration CLI sur la base MariaDB
├── Dockerfile
├── docker-compose.yml
└── .env.example
```

---

## Équipe & Contexte

- **Hamza Karrouchi** — Back-End & Gestion Git
- **Nathan Lassaunière** — Front-End & UI/UX
- **Damien Le Dain** — Base de données & Conception UML
- **Encadrant** : Thanh-Phuong Nguyen — BUT 2 Informatique, IUT Nice Côte d'Azur
