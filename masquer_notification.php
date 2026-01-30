<?php
session_start();
include 'db.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    // On vérifie aussi que la candidature appartient bien à l'utilisateur connecté
    $stmt = $pdo->prepare("UPDATE candidatures SET masquer_candidat = 1 WHERE id = ? AND email = ?");
    $stmt->execute([$_GET['id'], $_SESSION['user_email']]);
}

header("Location: profil-candidat.php?hidden=1");
exit();