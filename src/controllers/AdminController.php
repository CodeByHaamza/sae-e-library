<?php
require_once __DIR__ . '/../models/Admin.php';

class AdminController {
    private $model;

    public function __construct($pdo) {
        $this->model = new Admin($pdo);
    }

    // 📋 Page principale (liste des utilisateurs)
   public function index() {
    $users = $this->model->getAllUsers();
    
    include __DIR__ . '/../views/admin.php';
}


    // 🔇 Bloquer un utilisateur
    public function mute($id, $raison) {
        $this->model->muteUser($id, $raison);
        header('Location: admin.php');
        exit;
    }

    // 🔊 Débloquer un utilisateur
    public function unmute($id) {
        $this->model->unmuteUser($id);
        header('Location: admin.php');
        exit;
    }

    // 🗑️ Supprimer un utilisateur
    public function delete($id) {
        $this->model->deleteUser($id);
        header('Location: admin.php');
        exit;
    }

  // 👑 Promotion intelligente
public function promote($id) {
    // On récupère le rôle actuel
    $pdo = $this->model->getPdo();
    $stmt = $pdo->prepare("SELECT role FROM Utilisateur WHERE id = ?");
    $stmt->execute([$id]);
    $role = $stmt->fetchColumn();

    // Détermine le prochain rôle
    if ($role === 'Normal') {
        $newRole = 'Bibliothecaire';
    } elseif ($role === 'Bibliothecaire') {
        $newRole = 'Administrateur';
    } else {
        $newRole = 'Administrateur'; // déjà au max
    }

    $this->model->changeRole($id, $newRole);
    header('Location: admin.php');
    exit;
}

// ⬇️ Rétrogradation intelligente
public function demote($id) {
    $pdo = $this->model->getPdo();
    $stmt = $pdo->prepare("SELECT role FROM Utilisateur WHERE id = ?");
    $stmt->execute([$id]);
    $role = $stmt->fetchColumn();

    if ($role === 'Administrateur') {
        $newRole = 'Bibliothecaire';
    } elseif ($role === 'Bibliothecaire') {
        $newRole = 'Normal';
    } else {
        $newRole = 'Normal'; // déjà au plus bas
    }

    $this->model->changeRole($id, $newRole);
    header('Location: admin.php');
    exit;
}



   public function details($id) {
    // Récupérer les évaluations
    $details = $this->model->getUserDetails($id);

    // Récupérer les infos de l'utilisateur (toutes les colonnes nécessaires)
    $pdo = $this->model->getPdo();
    $stmt = $pdo->prepare("
        SELECT nom, prenom, role, date_inscription, est_mute, raison_mute
        FROM Utilisateur
        WHERE id = ?
    ");
    $stmt->execute([$id]);
    $userInfo = $stmt->fetch(PDO::FETCH_ASSOC);

    include __DIR__ . '/../views/admin_details.php';
}


}
