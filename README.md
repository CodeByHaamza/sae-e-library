<div align="center">

<img src="assets/banner.svg" alt="E-Library — Médiathèque numérique PHP 8.3 MVC et MariaDB" width="100%">

<br><br>

<a href="https://univ-cotedazur.fr" target="_blank">
  <img src="assets/logo-UCA.webp" alt="Université Côte d'Azur" height="48">
</a>
&nbsp;&nbsp;&nbsp;&nbsp;
<a href="https://iut.univ-cotedazur.fr" target="_blank">
  <img src="assets/IUT.webp" alt="IUT Nice Côte d'Azur" height="48">
</a>

<br>

<sub><i>Projet d'année de <b>BUT 2 Informatique</b> (SAÉ R307) — IUT Nice Côte d'Azur · Université Côte d'Azur</i></sub>

<br><br>

<a href="https://github.com/CodeByHaamza/sae-e-library/actions/workflows/ci.yml">
  <img src="https://img.shields.io/github/actions/workflow/status/CodeByHaamza/sae-e-library/ci.yml?branch=main&style=for-the-badge&label=CI%20%2B%20MariaDB&labelColor=0f172a&color=22c55e" alt="CI">
</a>
<img src="https://img.shields.io/badge/PHP-8.3%20MVC-777BB4?style=for-the-badge&labelColor=0f172a&logo=php&logoColor=white" alt="PHP 8.3">
<img src="https://img.shields.io/badge/MariaDB-11.4-4479A1?style=for-the-badge&labelColor=0f172a&logo=mariadb&logoColor=white" alt="MariaDB">
<img src="https://img.shields.io/badge/CSRF-Protected-10b981?style=for-the-badge&labelColor=0f172a" alt="CSRF">
<img src="https://img.shields.io/badge/Docker-Compose-0ea5e9?style=for-the-badge&labelColor=0f172a&logo=docker&logoColor=white" alt="Docker">
<img src="https://img.shields.io/badge/Licence-MIT-a78bfa?style=for-the-badge&labelColor=0f172a" alt="MIT">

<br><br>

<table>
  <tr>
    <td align="center"><b>12</b><br><sub>contrôleurs MVC</sub></td>
    <td align="center"><b>6</b><br><sub>modèles PDO</sub></td>
    <td align="center"><b>8</b><br><sub>diagrammes UML</sub></td>
    <td align="center"><b>3</b><br><sub>rôles RBAC</sub></td>
    <td align="center"><b>CSRF + Bcrypt</b><br><sub>sécurité active</sub></td>
  </tr>
</table>

</div>

---

## Aperçus animés & Architecture

<div align="center">
  <img src="assets/ui-preview.svg" alt="Aperçu interface E-Library" width="100%">
  <br><br>
  <img src="assets/architecture.svg" alt="Architecture MVC Dockerisée de E-Library" width="100%">
</div>

---

## Fonctionnalités

- **Catalogue multimédia** : livres, films et ressources thématiques, filtrage par genre, thème, année et type.
- **Moteur de recherche AJAX** : autocomplétion temps réel (`public/search.php`) avec échappement XSS côté client et requêtes PDO préparées.
- **Sélections & Catalogues éditoriaux** : création et édition de sélections thématiques par les bibliothécaires.
- **Évaluations & Avis** : système de notes (1 à 5 étoiles) et commentaires avec modération (mute/unmute).
- **Sécurité** : protection **CSRF** (`src/config/csrf.php`), hachage **bcrypt**, requêtes préparées PDO et contrôle d'accès par rôle (`Normal`, `Bibliothecaire`, `Administrateur`).

---

## Conception & Diagrammes UML (livrables BUT 2)

<details>
<summary>Afficher les diagrammes de conception & le schéma de base de données</summary>
<br>

| Schéma BDD (MLD) | Architecture / Paquetage |
|---|---|
| <img src="docs/BDD/Shema_BDD.webp" alt="Schéma BDD E-Library" width="420"> | <img src="docs/Diagramme%20UML/Diagramme%20de%20paquetage.png" alt="Diagramme de paquetage" width="420"> |

| Diagramme de classes | Cas d'utilisation |
|---|---|
| <img src="docs/Diagramme%20UML/Diagramme%20de%20classe.png" alt="Diagramme de classes" width="420"> | <img src="docs/Diagramme%20UML/Diagramme%20de%20cas%20d'utilisation.png" alt="Cas d'utilisation" width="420"> |

</details>

---

## Démarrage rapide

### Avec Docker Compose (recommandé)

```bash
cp .env.example .env
docker compose up --build
```

Accédez à **http://localhost:8080** (healthcheck sur `/health.php`).

### En local (PHP + MariaDB / MySQL)

```bash
mysql -u root -p -e "CREATE DATABASE elibrary CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p elibrary < sql/e-library.sql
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

## Contexte académique & Équipe

Ce projet a été réalisé durant ma **2ᵉ année de BUT Informatique** (SAÉ R307) à l'**IUT Nice Côte d'Azur** :
- **Hamza Karrouchi** — Back-End & Gestion Git
- **Nathan Lassaunière** — Front-End & UI/UX
- **Damien Le Dain** — Base de données & Conception UML
- **Encadrant** : Thanh-Phuong Nguyen
