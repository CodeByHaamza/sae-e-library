<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/controllers/AdminController.php';

// ✅ Vérifie que l'utilisateur connecté est administrateur
session_start();
if (
    !isset($_SESSION['user']) ||
    !in_array($_SESSION['user']['role'], ['Administrateur'])
) {
    header('Location: login.php');
    exit;
}

$controller = new AdminController($pdo);

// 🧭 Récupération de l'action
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// 🧩 Routage des actions
switch ($action) {
    case 'mute':
        if ($id && isset($_POST['raison'])) {
            $controller->mute($id, $_POST['raison']);
        } else {
            include __DIR__ . '/../src/views/mute_form.php';
        }
        break;

    case 'unmute':
        if ($id) $controller->unmute($id);
        break;

    case 'delete':
        if ($id) $controller->delete($id);
        break;

    case 'promote':
        if ($id) $controller->promote($id);
        break;

    case 'demote':
        if ($id) $controller->demote($id);
        break;

    case 'details':
        if ($id) $controller->details($id);
        break;

    default:
        $controller->index();
        break;
}
