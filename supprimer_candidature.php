<?php
session_start();
include 'db.php';

// 1. Vérification de sécurité
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header('Location: login-candidat.php');
    exit;
}

$id_candidature = $_GET['id'];
$user_email = $_SESSION['user_email'];

try {
    // 2. On vérifie que la candidature est "En attente" ET appartient à l'utilisateur
    $check = $pdo->prepare("SELECT id FROM candidatures WHERE id = :id AND email = :email AND statut = 'En attente'");
    $check->execute([
        ':id' => $id_candidature,
        ':email' => $user_email
    ]);

    if ($check->rowCount() > 0) {
        // 3. Suppression
        $delete = $pdo->prepare("DELETE FROM candidatures WHERE id = :id");
        $delete->execute([':id' => $id_candidature]);
        
        // Redirection avec un message de succès (optionnel)
        header('Location: profil-candidat.php?deleted=1');
    } else {
        // Si la candidature est déjà acceptée/refusée ou n'existe pas
        header('Location: profil-candidat.php?error=action_impossible');
    }
} catch (PDOException $e) {
    die("Erreur lors de la suppression : " . $e->getMessage());
}