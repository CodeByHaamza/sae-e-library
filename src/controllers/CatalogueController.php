<?php
declare(strict_types=1);

final class CatalogueController extends CollectionController
{
    protected const MODEL = Catalogue::class;
    protected const TEXTS = [
        'title' => 'Catalogues', 'intro' => 'Les grands rayons de la médiathèque.',
        'manageTitle' => 'Gérer les catalogues', 'createTitle' => 'Nouveau catalogue', 'editTitle' => 'Modifier le catalogue',
        'deleted' => 'Catalogue supprimé.', 'confirm' => 'Supprimer ce catalogue ? Les œuvres restent dans la médiathèque.',
        'manage' => 'catalogue_manage.php', 'create' => 'catalogue_create.php', 'edit' => 'catalogue_edit.php',
    ];
}
