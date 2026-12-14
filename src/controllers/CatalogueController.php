<?php
require_once __DIR__ . '/../models/Catalogue.php';
require_once __DIR__ . '/../models/Ressource.php';

class CatalogueController
{

    
    /** 🧭 Liste des catalogues publics */
    public static function index(PDO $pdo): array {
        $catalogues = Catalogue::all($pdo);
        foreach ($catalogues as &$cat)
            $cat['ressources'] = Catalogue::getRessources($pdo, $cat['id']);
        return $catalogues;
    }

    /** ➕ Créer */
    public static function create(PDO $pdo): void {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Bibliothecaire','Administrateur'])) {
            header('Location: login.php'); exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $desc = trim($_POST['description'] ?? '');
            if ($nom && $desc) {
                Catalogue::create($pdo, $nom, $desc, $_SESSION['user']['id']);
                $id = $pdo->lastInsertId();
                header("Location: catalogue_edit.php?id=$id"); exit;
            } else $error = "⚠️ Merci de remplir tous les champs.";
        }

        include __DIR__ . '/../views/catalogue_form.php';
    }

    /** ✏️ Modifier */
    public static function edit(PDO $pdo, int $id): void {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Bibliothecaire','Administrateur'])) {
            header('Location: login.php'); exit;
        }

        $catalogue = Catalogue::find($pdo, $id);
        if (!$catalogue) die("<main class='container'><p>❌ Catalogue introuvable.</p></main>");

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $desc = trim($_POST['description'] ?? '');
            $ids = array_filter(array_map('intval', explode(',', $_POST['ressources'] ?? '')));
            if ($nom && $desc) {
                Catalogue::update($pdo, $id, $nom, $desc);
                Catalogue::updateRessources($pdo, $id, $ids);
                header("Location: catalogue_edit.php?id=$id&success=1"); exit;
            } else $error = "⚠️ Merci de remplir tous les champs.";
        }

        $ressources = Ressource::all($pdo);
        $liens = Catalogue::getRessources($pdo, $id);
        include __DIR__ . '/../views/catalogue_edit.php';
    }

    /** 🔁 Toggle */
    public static function toggle(PDO $pdo, int $id_catalogue, int $id_ressource): void {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Bibliothecaire','Administrateur'])) {
            header('Location: login.php'); exit;
        }
        Catalogue::toggleRessource($pdo, $id_catalogue, $id_ressource);
        header("Location: catalogue_edit.php?id=$id_catalogue"); exit;
    }

    /** 🧭 Gérer / Supprimer */
    public static function manage(PDO $pdo): void {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Bibliothecaire','Administrateur'])) {
            header('Location: login.php'); exit;
        }

        if (isset($_GET['delete'])) {
            $id = (int)$_GET['delete'];
            $pdo->prepare("DELETE FROM Catalogue WHERE id = ?")->execute([$id]);
            header("Location: catalogue_manage.php?deleted=1"); exit;
        }

        $catalogues = Catalogue::all($pdo);
        include __DIR__ . '/../views/catalogue_manage.php';
    }
}
