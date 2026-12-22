<div align="center">

<img src="assets/banner.svg" alt="E-Library — Médiathèque numérique PHP 8.3 MVC et MariaDB" width="100%">

<br><br>

<a href="https://iut.univ-cotedazur.fr/" target="_blank">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="assets/logo-iut-dark.png">
    <source media="(prefers-color-scheme: light)" srcset="assets/logo-iut-light.png">
    <img src="assets/logo-iut-light.png" alt="IUT Nice Côte d'Azur" height="58">
  </picture>
</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="https://univ-cotedazur.fr/" target="_blank">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="assets/logo-uca-dark.png">
    <source media="(prefers-color-scheme: light)" srcset="assets/logo-uca-light.png">
    <img src="assets/logo-uca-light.png" alt="Université Côte d'Azur" height="44">
  </picture>
</a>

<br>

<sub><i>Projet d'année de <b>BUT 2 Informatique</b> (SAÉ R307 — Développement Web MVC) · IUT Nice Côte d'Azur</i></sub>

<br><br>

<a href="https://github.com/CodeByHaamza/sae-e-library/actions/workflows/ci.yml">
  <img src="https://img.shields.io/github/actions/workflow/status/CodeByHaamza/sae-e-library/ci.yml?branch=main&style=for-the-badge&label=CI%20%2B%20MariaDB&labelColor=1e1b4b&color=a78bfa" alt="CI">
</a>
<img src="https://img.shields.io/badge/PHP-8.3%20MVC-777BB4?style=for-the-badge&labelColor=1e1b4b&logo=php&logoColor=white" alt="PHP 8.3">
<img src="https://img.shields.io/badge/MariaDB-11.4-4479A1?style=for-the-badge&labelColor=1e1b4b&logo=mariadb&logoColor=white" alt="MariaDB">
<img src="https://img.shields.io/badge/CSRF-Token%20%2B%20Bcrypt-ec4899?style=for-the-badge&labelColor=1e1b4b" alt="Sécurité">
<img src="https://img.shields.io/badge/Docker-Compose-0ea5e9?style=for-the-badge&labelColor=1e1b4b&logo=docker&logoColor=white" alt="Docker">

</div>

---

> *« Une médiathèque numérique complète conçue pour explorer livres, films et sélections thématiques, avec notation collaborative, recherche AJAX en direct et back-office éditorial sécurisé. »*

---

## Vitrine de l'application & Flux MVC

<div align="center">
  <img src="assets/ui-preview.svg" alt="Aperçu éditorial du catalogue E-Library" width="100%">
  <br><br>
  <img src="assets/architecture.svg" alt="Architecture MVC Dockerisée de E-Library" width="100%">
</div>

---

## Les Rayons & Parcours Utilisateur

<table>
  <tr>
    <td width="50%" valign="top">
      <h3>Exploration &amp; Curation</h3>
      <ul>
        <li><b>Catalogue multicritères</b> : filtres cumulables par type, genre, thème, période et note, avec une adresse à partager.</li>
        <li><b>Recherche instantanée</b> par titre, auteur, genre ou thème, utilisable aux flèches du clavier.</li>
        <li><b>Sélections éditoriales</b> : rayonnages thématiques créés et organisés par les bibliothécaires.</li>
      </ul>
    </td>
    <td width="50%" valign="top">
      <h3>Communauté &amp; Modération RBAC</h3>
      <ul>
        <li><b>Critiques &amp; Notation</b> : notes de 1 à 5 étoiles, commentaires, et modération : retirer un avis ou suspendre un compte.</li>
        <li><b>3 niveaux d'accès</b> : <code>Normal</code> (lecteur), <code>Bibliothecaire</code> (édition catalogue/sélections), <code>Administrateur</code> (supervision).</li>
        <li><b>Sécurité</b> : aucune action par simple lien, un jeton <b>CSRF</b> partout, droits relus à chaque page, <code>bcrypt</code> et requêtes préparées.</li>
      </ul>
    </td>
  </tr>
</table>

---

## Conception UML & Base de Données *(Livrables BUT 2)*

<details>
<summary><b>Déplier les diagrammes UML et le Modèle Logique de Données (8 diagrammes disponibles dans docs/)</b></summary>
<br>

<div align="center">

| Modèle Logique de Données (MLD) | Architecture / Paquetage MVC |
|:---:|:---:|
| <img src="docs/BDD/Shema_BDD.webp" alt="Schéma BDD E-Library" width="420"> | <img src="docs/Diagramme%20UML/Diagramme%20de%20paquetage.png" alt="Diagramme de paquetage" width="420"> |

| Diagramme de classes métier | Diagramme de cas d'utilisation |
|:---:|:---:|
| <img src="docs/Diagramme%20UML/Diagramme%20de%20classe.png" alt="Diagramme de classes" width="420"> | <img src="docs/Diagramme%20UML/Diagramme%20de%20cas%20d'utilisation.png" alt="Cas d'utilisation" width="420"> |

</div>

</details>

---

## Mise en service & Accès de démonstration

### Option 1 — Stack complète via Docker Compose *(recommandée)*

```bash
cp .env.example .env
docker compose up --build
```

Ouvrez **http://localhost:8080** *(healthcheck automatisé sur `/health.php`)*.

### Option 2 — En local *(PHP 8.3 + MariaDB)*

```bash
mysql -u root -p -e "CREATE DATABASE elibrary CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p elibrary < sql/e-library.sql
php tests/smoke.php
php -S localhost:8080 -t public
```

### Tests

```bash
docker compose up --build -d
python3 tests/test_http.py http://localhost:8080   # 22 parcours, par HTTP
```

### Profils de test pré-chargés

| Rôle | Identifiant e-mail | Mot de passe | Privilèges |
|---|---|---|---|
| **Administrateur** | `admin@elibrary.com` | `password` | Gestion totale, modération & utilisateurs |
| **Bibliothécaire** | `marie.dupont@elibrary.com` | `password` | Ajout/édition d'œuvres et sélections |
| **Lecteur** | `jean.martin@elibrary.com` | `password` | Consultation, recherche, notes et avis |

---

## Équipe & Encadrement — BUT 2 Informatique

Projet d'année réalisé à l'**IUT Nice Côte d'Azur** (*SAÉ R307*) :
- **Hamza Karrouchi** — Développement Back-End & Gestion Git
- **Nathan Lassaunière** — Développement Front-End & Interface Éditoriale
- **Damien Le Dain** — Base de données MariaDB & Conception UML
- **Encadrant pédagogique** : Thanh-Phuong Nguyen
