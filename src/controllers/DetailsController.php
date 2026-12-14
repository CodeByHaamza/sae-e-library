<?php
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../models/Ressource.php';
require_once __DIR__ . '/../models/Commentaire.php';

class DetailsController {
    public function show(PDO $pdo, int $id) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_verify()) {
            http_response_code(403);
            die('Jeton CSRF invalide.');
        }

        // 🔹 Suppression d'un commentaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST'
            && isset($_POST['action'])
            && $_POST['action'] === 'delete'
            && isset($_SESSION['user'])) {
            
            $userId = (int)$_SESSION['user']['id'];
            Commentaire::delete($pdo, $id, $userId);
            header("Location: details.php?id=$id&deleted=1");
            exit;
        }

        // 🔹 Création ou mise à jour d’un commentaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']) && empty($_POST['action'])) {
            $userId = (int)$_SESSION['user']['id'];

            // 🧩 Vérifie si l'utilisateur est mute
            $checkMute = $pdo->prepare("SELECT est_mute, raison_mute FROM Utilisateur WHERE id = ?");
            $checkMute->execute([$userId]);
            $muteData = $checkMute->fetch(PDO::FETCH_ASSOC);

            if ($muteData && $muteData['est_mute']) {
                // 🚫 Si mute → on bloque le POST
                $_SESSION['mute_message'] = "🚫 Vous ne pouvez pas commenter. Raison : " . htmlspecialchars($muteData['raison_mute']);
                header("Location: details.php?id=$id");
                exit;
            }

            // 🧩 Si pas mute → continue normalement
            $texte = trim($_POST['commentaire'] ?? '');
            $note = (int)($_POST['note'] ?? 0);

            if ($note >= 1 && $note <= 5 && $texte !== '') {
                $check = $pdo->prepare("SELECT id FROM Evaluation WHERE id_utilisateur = :u AND id_ressource = :r");
                $check->execute([':u' => $userId, ':r' => $id]);
                $existing = $check->fetch();

                Commentaire::create($pdo, $id, $userId, $texte, $note);

                header("Location: details.php?id=$id&" . ($existing ? "updated=1" : "success=1"));
                exit;
            } else {
                header("Location: details.php?id=$id&error=1");
                exit;
            }
        }

        // 🔹 Récupération de la ressource et des commentaires
        $ressource = Ressource::find($pdo, $id);
        if (!$ressource) {
            http_response_code(404);
            include __DIR__ . '/../views/404.php';
            return;
        }

        $orderType = $_GET['sort'] ?? 'recent';
        $commentaires = Commentaire::forRessource($pdo, $id, $orderType);
        $noteStats = Ressource::getNoteStats($pdo, $id);

        $prevStmt = $pdo->prepare("SELECT id, titre FROM Ressource WHERE id < ? ORDER BY id DESC LIMIT 1");
        $prevStmt->execute([$id]);
        $prev = $prevStmt->fetch();

        $nextStmt = $pdo->prepare("SELECT id, titre FROM Ressource WHERE id > ? ORDER BY id ASC LIMIT 1");
        $nextStmt->execute([$id]);
        $next = $nextStmt->fetch();

        include __DIR__ . '/../views/details.php';
    }
}
