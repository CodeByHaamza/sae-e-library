<?php
declare(strict_types=1);

final class SelectionController extends CollectionController
{
    protected const MODEL = Selection::class;
    protected const TEXTS = [
        'title' => 'Sélections', 'intro' => 'Des idées de lecture et de films, choisies par les bibliothécaires.',
        'manageTitle' => 'Gérer les sélections', 'createTitle' => 'Nouvelle sélection', 'editTitle' => 'Modifier la sélection',
        'deleted' => 'Sélection supprimée.', 'confirm' => 'Supprimer cette sélection ? Les œuvres restent dans la médiathèque.',
        'manage' => 'selection_manage.php', 'create' => 'ajout_selection.php', 'edit' => 'selection_edit.php',
    ];
}
