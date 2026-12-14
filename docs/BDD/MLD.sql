Utilisateur {
    int id PK
    varchar nom
    varchar prenom
    varchar email UK
    varchar mdp
    enum role
    datetime date_inscription
    tinyint est_mute
    varchar raison_mute
}

Ressource {
    int id PK
    varchar titre
    varchar genre
    varchar themes
    int anneeProduction
    varchar paysIntrigue
    varchar langues
    varchar sousTitres
    enum typeRessource
    decimal prix
    int id_bibliothecaire FK
    datetime date_ajout
    varchar image_url
}

Livre {
    int id PK "FK"
    varchar editeur
    varchar auteur
    enum typeLivre
    int nbrPage
    varchar isbn "UK"
}

Film {
    int id PK "FK"
    text synopsis
    varchar proposePar
    text castingEtInfoTechnique
    int duree
}

Catalogue {
    int id PK
    varchar nom UK
    text description
    int id_bibliothecaire FK
    datetime date_creation
}

CatalogueRessource {
    int id_catalogue PK_FK
    int id_ressource PK_FK
    datetime date_ajout
}

Selection {
    int id PK
    varchar nom UK
    text description
    int id_bibliothecaire FK
    datetime date_creation
}

SelectionRessource {
    int id_selection PK_FK
    int id_ressource PK_FK
    datetime date_ajout
}

Evaluation {
    int id PK
    int id_utilisateur FK
    int id_ressource FK
    int note
    text commentaire
    datetime date_evaluation
}
