<?php
require_once __DIR__ . '/../models/Selection.php';
require_once __DIR__ . '/../models/Ressource.php';

class SelectionController
{
    // 🧭 Liste toutes les sélections avec leurs ressources
    public static function index(PDO $pdo): array {
        $selections = Selection::all($pdo);

        foreach ($selections as &$sel) {
            $sel['ressources'] = Selection::getRessources($pdo, $sel['id']);
        }

        return $selections;
    }

    public static function create(PDO $pdo): void {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Bibliothecaire', 'Administrateur'])) {
        header('Location: login.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = trim($_POST['nom'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($nom !== '' && $description !== '') {
            // Crée la sélection
            Selection::create($pdo, $nom, $description, $_SESSION['user']['id']);

            // ✅ Récupère l'ID de la dernière sélection créée
            $id = $pdo->lastInsertId();

            // 🔁 Redirige vers la page d’édition pour ajouter des ressources
            header("Location: selection_edit.php?id=$id");
            exit;
        } else {
            $error = "⚠️ Merci de remplir tous les champs.";
        }
    }

    include __DIR__ . '/../views/selection_form.php';
}


    public static function edit(PDO $pdo, int $id): void {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Bibliothecaire', 'Administrateur'])) {
        header('Location: login.php');
        exit;
    }

    $selection = Selection::find($pdo, $id);
    if (!$selection) {
        die("<main class='container'><p>❌ Sélection introuvable.</p></main>");
    }

    // 🔹 Mise à jour complète (nom + description + ressources)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $ids = array_filter(array_map('intval', explode(',', $_POST['ressources'] ?? '')));

    if ($nom !== '' && $desc !== '') {
        Selection::update($pdo, $id, $nom, $desc);
        Selection::updateRessources($pdo, $id, $ids);
        header("Location: selection_edit.php?id=$id&success=1");
        exit;
    } else {
        $error = "⚠️ Merci de remplir tous les champs.";
    }
}



    $ressources = Ressource::all($pdo);
    $liens = Selection::getRessources($pdo, $id);

    include __DIR__ . '/../views/selection_edit.php';
}



    // 🔁 Ajouter / retirer une ressource d’une sélection
    public static function toggle(PDO $pdo, int $id_selection, int $id_ressource): void {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Bibliothecaire', 'Administrateur'])) {
            header('Location: login.php');
            exit;
        }

        Selection::toggleRessource($pdo, $id_selection, $id_ressource);
        header("Location: selection_edit.php?id=$id_selection");
        exit;
    }

        // 🧭 Page de gestion de toutes les sélections
    public static function manage(PDO $pdo): void {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }

        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Bibliothecaire', 'Administrateur'])) {
            header('Location: login.php');
            exit;
        }

        // Suppression d'une sélection si demandé
        if (isset($_GET['delete'])) {
            $id = (int) $_GET['delete'];
            $stmt = $pdo->prepare("DELETE FROM Selection WHERE id = ?");
            $stmt->execute([$id]);
            header("Location: selection_manage.php?deleted=1");
            exit;
        }

        // Récupération de toutes les sélections
        $selections = Selection::all($pdo);

        include __DIR__ . '/../views/selection_manage.php';
    }

}
