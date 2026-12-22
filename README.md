<div align="center">

<img src="assets/banner.svg" alt="E-Library : lis, regarde, dis ce que tu en penses" width="100%">

<br>

<a href="https://iut.univ-cotedazur.fr/"><picture>
  <source media="(prefers-color-scheme: dark)" srcset="assets/logo-iut-dark.png">
  <img src="assets/logo-iut-light.png" alt="IUT Nice Côte d'Azur" height="56">
</picture></a>
&nbsp;&nbsp;&nbsp;&nbsp;
<a href="https://univ-cotedazur.fr/"><picture>
  <source media="(prefers-color-scheme: dark)" srcset="assets/logo-uca-dark.png">
  <img src="assets/logo-uca-light.png" alt="Université Côte d'Azur" height="42">
</picture></a>

<sub>SAÉ R307, <b>BUT 2 Informatique</b>, IUT Nice Côte d'Azur</sub>

<a href="https://github.com/CodeByHaamza/sae-e-library/actions/workflows/ci.yml"><img src="https://img.shields.io/github/actions/workflow/status/CodeByHaamza/sae-e-library/ci.yml?branch=main&style=for-the-badge&label=CI&labelColor=0f1424&color=4cc26b" alt="État de la CI"></a>
<img src="https://img.shields.io/badge/PHP_8.3-sans_framework-a78bfa?style=for-the-badge&labelColor=0f1424&logo=php&logoColor=white" alt="PHP 8.3">
<img src="https://img.shields.io/badge/MariaDB_11.4-données-2b6d8f?style=for-the-badge&labelColor=0f1424&logo=mariadb&logoColor=white" alt="MariaDB 11.4">
<img src="https://img.shields.io/badge/JavaScript-sans_bibliothèque-f472b6?style=for-the-badge&labelColor=0f1424&logo=javascript&logoColor=white" alt="JavaScript">
<img src="https://img.shields.io/badge/Docker-une_commande-5b4bb5?style=for-the-badge&labelColor=0f1424&logo=docker&logoColor=white" alt="Docker">

**[Essayer](#essayer)** · **[La médiathèque](#la-médiathèque)** · **[Sous le capot](#sous-le-capot)** · **[Tests](#tests)** · **[Conception](#conception)** · **[L'équipe](#léquipe)**

</div>

Une médiathèque en ligne : 141 livres et films à parcourir, à noter et à commenter, avec un espace pour les bibliothécaires
qui tiennent le catalogue.

<div align="center">
<img src="assets/captures/recherche.webp" alt="La recherche propose des œuvres pendant la frappe, on choisit aux flèches et la fiche s'ouvre" width="820">
</div>

## Essayer

Il faut [Docker](https://docs.docker.com/get-docker/).

```bash
git clone https://github.com/CodeByHaamza/sae-e-library.git && cd sae-e-library
cp .env.example .env
docker compose up --build      # puis http://localhost:8080
```

| Compte | Rôle | Il peut |
|---|---|---|
| `jean.martin@elibrary.com` | lecteur | noter, commenter, tenir son profil |
| `marie.dupont@elibrary.com` | bibliothécaire | ajouter et modifier œuvres, catalogues et sélections |
| `admin@elibrary.com` | administrateur | modérer les avis et gérer les comptes |

Le mot de passe est `password` pour les trois.

<details>
<summary>Sans Docker, avec PHP 8.3 et MariaDB</summary>

```bash
mysql -u root -p -e "CREATE DATABASE elibrary CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p elibrary < sql/e-library.sql
DB_HOST=127.0.0.1 DB_USER=root DB_PASS=... php -S localhost:8080 -t public
```

</details>

## La médiathèque

<table>
<tr>
<td width="50%"><img src="assets/captures/oeuvres.webp" alt="Les œuvres filtrées par thème"></td>
<td width="50%"><img src="assets/captures/selections.webp" alt="Les sélections des bibliothécaires"></td>
</tr>
<tr>
<td><b>Des filtres qui se cumulent.</b> Type, genre, thème, période, note. L'adresse de la page garde la recherche, prête à partager.</td>
<td><b>Des sélections.</b> Des rayons thématiques composés à la main par les bibliothécaires.</td>
</tr>
<tr>
<td width="50%"><img src="assets/captures/avis.webp" alt="Les avis d'une fiche"></td>
<td width="50%"><img src="assets/captures/gestion.webp" alt="La liste de gestion des œuvres"></td>
</tr>
<tr>
<td><b>Des avis.</b> Une note et un commentaire par lecteur, avec la répartition des étoiles.</td>
<td><b>Un back-office.</b> Ajouter une œuvre, la corriger, la ranger. Chaque rôle ne voit que ses outils.</td>
</tr>
</table>

## Sous le capot

```mermaid
flowchart LR
    N["Navigateur"] --> P["public/*.php<br/>une page, un fichier"] --> C["Contrôleurs<br/>droits, saisies"] --> M["Modèles<br/>requêtes préparées"] --> B[("MariaDB")]
    C --> V["Vues<br/>texte échappé"] --> N
```

- **Seul `public/` est servi.** Le code, le SQL et la documentation restent hors de portée du navigateur.
- **Les droits sont relus à chaque page.** Un rôle retiré ne vaut plus rien dès le clic suivant.
- **Rien ne change par un simple lien.** Chaque modification est un `POST` avec un jeton CSRF.
- **Une œuvre, une transaction.** La fiche, ses auteurs et ses rayons sont écrits ensemble, ou pas du tout.

L'historique est dans les [changements](CHANGELOG.md).

## Tests

```bash
python3 tests/test_http.py http://localhost:8080
```

22 parcours jouent le site comme un visiteur, contre une vraie base : droits de chaque rôle, CSRF, filtres, avis, gestion du
catalogue. La CI les relance à chaque push, puis installe le site avec Docker.

## Conception

| Document | Contenu |
|---|---|
| [Diagrammes UML](<docs/Diagramme UML>) | cas d'utilisation, classes, composants, flux, paquetages |
| [Base de données](docs/BDD) | modèle logique et schéma |
| [Cahier des charges](<docs/Cahier des charges.docx>), [spécification](<docs/Spécification.docx>) | les documents du rendu |
| [Présentation orale](docs/Oral/Presentation_SAE_E_Library.pdf) | le support de soutenance |

## L'équipe

| | Rôle |
|---|---|
| **Hamza Karrouchi** · [@CodeByHaamza](https://github.com/CodeByHaamza) | développement serveur, dépôt Git |
| **Nathan Lassaunière** | interface |
| **Damien Le Dain** | base de données, conception UML |

Encadrement : Thanh-Phuong Nguyen.

<sub>Code sous [licence MIT](LICENSE). Couvertures et affiches appartiennent à leurs éditeurs, les logos à leurs établissements.</sub>
