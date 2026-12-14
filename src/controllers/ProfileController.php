<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Commentaire.php';

class ProfileController
{
    public static function show(PDO $pdo)
    {
        // 1. Session et Vérification
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user'])) {
            header('Location: login.php');
            exit;
        }

        // On récupère l'ID
        $sessionUser = $_SESSION['user'];
        $userId = $sessionUser['id'];

        // 2. Définition des chemins (CORRECTIF ICI : Utilisation de realpath)
        $rawDir = __DIR__ . '/../../public/uploads/avatars/';
        
        // Si le dossier n'existe pas, on le crée
        if (!is_dir($rawDir)) {
            @mkdir($rawDir, 0777, true);
        }

        // On nettoie le chemin pour enlever les "../.." (Le serveur préfère ça)
        $avatarDir = realpath($rawDir) . '/';
        $avatarWebPath = 'uploads/avatars/';

        $message = null;

        /* ---------------------------------------------------------------
         📸 UPLOAD D'AVATAR
        --------------------------------------------------------------- */
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
            $file = $_FILES['avatar'];
            
            // Vérification basique
            if ($file['error'] === 0) {
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];

                if (in_array($ext, $allowed) && $file['size'] < 3_000_000) {
                    
                    // Nom du fichier
                    $fileName = 'avatar_' . $userId . '.' . $ext;
                    $destination = $avatarDir . $fileName; // Chemin absolu propre

                    // Suppression des anciens
                    foreach ($allowed as $oldExt) {
                        $oldFile = $avatarDir . 'avatar_' . $userId . '.' . $oldExt;
                        if (file_exists($oldFile)) unlink($oldFile);
                    }

                    // Tentative d'upload avec le chemin nettoyé
                    if (move_uploaded_file($file['tmp_name'], $destination)) {
                        
                        // Succès : Mise à jour BDD
                        $stmt = $pdo->prepare("UPDATE Utilisateur SET image_profil = ? WHERE id = ?");
                        $stmt->execute([$fileName, $userId]);

                        $message = ['type' => 'success', 'text' => '✅ Avatar mis à jour avec succès !'];
                        
                        // Refresh pour l'affichage
                        header("Refresh:0"); 
                    } else {
                        // Si ça échoue encore ici, c'est souvent un problème de QUOTA DISQUE (Espace plein)
                        $message = ['type' => 'error', 'text' => '⚠️ Erreur serveur. Vérifiez votre espace disque (Quota).'];
                    }
                } else {
                    $message = ['type' => 'error', 'text' => '❌ Format non autorisé ou fichier trop lourd (max 3 Mo).'];
                }
            } else {
                $message = ['type' => 'error', 'text' => '⚠️ Erreur lors du transfert (Code: ' . $file['error'] . ')'];
            }
        }

        /* ---------------------------------------------------------------
         🗑️ SUPPRESSION D'AVATAR
        --------------------------------------------------------------- */
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_avatar'])) {
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                $path = $avatarDir . 'avatar_' . $userId . '.' . $ext;
                if (file_exists($path)) unlink($path);
            }

            $stmt = $pdo->prepare("UPDATE Utilisateur SET image_profil = NULL WHERE id = ?");
            $stmt->execute([$userId]);

            $message = ['type' => 'success', 'text' => '🗑️ Avatar supprimé.'];
        }

        /* ---------------------------------------------------------------
         🔍 DÉTERMINATION DE L’AVATAR ACTUEL
        --------------------------------------------------------------- */
        $stmt = $pdo->prepare("SELECT * FROM Utilisateur WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $avatarPath = null;
        
        // On vérifie si l'image existe physiquement
        if (!empty($user['image_profil']) && file_exists($avatarDir . $user['image_profil'])) {
            $avatarPath = $avatarWebPath . $user['image_profil'] . '?v=' . time();
        } 
        else {
            // Fallback manuel
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                $path = $avatarDir . 'avatar_' . $userId . '.' . $ext;
                if (file_exists($path)) {
                    $avatarPath = $avatarWebPath . 'avatar_' . $userId . '.' . $ext . '?v=' . time();
                    break;
                }
            }
        }
        
        $avatarPath = $avatarPath ?? 'img/default_avatar.png';

        /* ---------------------------------------------------------------
         🗒️ RÉCUPÉRATION DES COMMENTAIRES
        --------------------------------------------------------------- */
        $commentaires = Commentaire::getCommentairesByUser($pdo, $userId);

        require __DIR__ . '/../views/profile.php';
    }
}
?>