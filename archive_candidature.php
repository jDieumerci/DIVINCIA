<?php
session_start();
include 'db.php';

// Sécurité : Vérifier que c'est bien un recruteur
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) {
    die("Accès refusé.");
}

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $pdo->prepare("UPDATE candidatures SET archive_candidat = 1 WHERE id = ?");
        $stmt->execute([$id]);
        
        header('Location: recruteur.php?msg=archive_success');
        exit();
    } catch (PDOException $e) {
        die("Erreur lors de l'archivage : " . $e->getMessage());
    }
}

header('Location: recruteur.php');
exit();