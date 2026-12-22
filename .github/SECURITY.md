# Sécurité

Une faille se signale en privé, par l'onglet
[Security → Report a vulnerability](https://github.com/CodeByHaamza/sae-e-library/security/advisories/new).

## Ce que le projet garantit

- Les mots de passe sont stockés avec bcrypt.
- Toutes les requêtes SQL sont préparées.
- Toute action qui modifie quelque chose est un POST avec un jeton CSRF ; un lien ne change jamais rien.
- Les droits sont relus dans la base à chaque page.
- Le type d'une photo vient de son contenu, pas de son nom.

## Ce qu'il ne garantit pas

- Les connexions ne sont pas limitées en nombre d'essais.
- Les comptes de démonstration ont tous le mot de passe `password` : à supprimer avant toute mise en ligne.
