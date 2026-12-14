<?php
class Admin {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    public function getPdo() {
    return $this->pdo;
}


    // 🧾 Récupérer tous les utilisateurs + stats
    public function getAllUsers() {
        $sql = "SELECT u.id, u.nom, u.prenom, u.role, u.est_mute, u.raison_mute,
                       COUNT(DISTINCT e.id) AS nb_evaluations
                FROM Utilisateur u
                LEFT JOIN Evaluation e ON e.id_utilisateur = u.id
                GROUP BY u.id";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserDetails($id) {
    // Récupération des évaluations d'un utilisateur
    $sql = "SELECT r.titre, e.note, e.commentaire, e.date_evaluation
            FROM Evaluation e
            JOIN Ressource r ON e.id_ressource = r.id
            WHERE e.id_utilisateur = ?";
    $stmt = $this->pdo->prepare($sql);

    // Exécution
    $stmt->execute([$id]);

    // Vérification s’il y a des erreurs SQL
    if ($stmt->errorCode() !== '00000') {
        echo '<pre>Erreur SQL : ';
        print_r($stmt->errorInfo());
        die('</pre>');
    }

    // Récupération des données
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Debug temporaire (à supprimer une fois OK)
    // echo '<pre>'; var_dump($result); die;

    return $result;
}


    // 🔇 Bloquer un utilisateur
    public function muteUser($id, $raison) {
        $sql = "UPDATE Utilisateur SET est_mute = 1, raison_mute = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$raison, $id]);
    }

    // 🔊 Débloquer un utilisateur
    public function unmuteUser($id) {
        $sql = "UPDATE Utilisateur SET est_mute = 0, raison_mute = NULL WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
    }

    // 🗑️ Supprimer un utilisateur + ses évaluations
    public function deleteUser($id) {
        $this->pdo->prepare("DELETE FROM Evaluation WHERE id_utilisateur = ?")->execute([$id]);
        $this->pdo->prepare("DELETE FROM Utilisateur WHERE id = ?")->execute([$id]);
    }

    // 👑 Changer le rôle d’un utilisateur
    public function changeRole($id, $role) {
        $stmt = $this->pdo->prepare("UPDATE Utilisateur SET role = ? WHERE id = ?");
        $stmt->execute([$role, $id]);
    }
}
