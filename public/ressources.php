<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/controllers/RessourceController.php';

// Récupération des ressources (avec ou sans filtres)
$resources = RessourceController::index($pdo);

// Si c’est un appel AJAX, on renvoie UNIQUEMENT la vue partielle (sans header/footer)
if (
    isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
) {
    ob_start();
    require __DIR__ . '/../src/views/ressources.php';
    $partial = ob_get_clean();
    echo $partial;
    exit;
}

// Sinon, rendu complet
require_once __DIR__ . '/../src/views/includes/header.php';
?>
<main class="container" id="resources-container">
  <?php require __DIR__ . '/../src/views/ressources.php'; ?>
</main>
<script src="js/filters.js"></script>
<?php require_once __DIR__ . '/../src/views/includes/footer.php'; ?>
