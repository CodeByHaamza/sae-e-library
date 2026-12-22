<?php
declare(strict_types=1);

/** Les modèles contre la vraie base, sans passer par le site. */

require __DIR__ . '/../src/bootstrap.php';

$checks = [
    'les œuvres populaires' => count(Ressource::popular($pdo)) === 12,
    'les catalogues' => count(Catalogue::all($pdo)) > 0,
    'les sélections et leurs œuvres' => count(Selection::withRessources($pdo)[0]['ressources']) > 0,
    'la recherche par auteur' => in_array('Dune', array_column(Ressource::search($pdo, 'herbert'), 'titre'), true),
    'le compte de démonstration' => Utilisateur::authenticate($pdo, 'admin@elibrary.com', 'password')['role'] === 'Administrateur',
    'le mauvais mot de passe' => Utilisateur::authenticate($pdo, 'admin@elibrary.com', 'faux') === null,
];
$_POST['csrf_token'] = csrf_token();
$checks['le bon jeton'] = csrf_verify();
$_POST['csrf_token'] = ['un', 'tableau'];
$checks['un jeton inattendu'] = !csrf_verify();

foreach ($checks as $name => $passed) {
    echo $passed ? 'OK    ' : 'ÉCHEC ', $name, PHP_EOL;
}
exit(in_array(false, $checks, true) ? 1 : 0);
