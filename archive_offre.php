<?php
session_start();
include 'db.php';

// Sécurité : Vérification recruteur
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) {
    die("Accès refusé.");
}

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // On passe archive_candidat à 1
        $stmt = $pdo->prepare("UPDATE candidatures SET archive_candidat = 1 WHERE id = ?");
        $stmt->execute([$id]);
        
        header('Location: recruteur.php?archive=success');
        exit();
    } catch (PDOException $e) {
        die("Erreur lors de l'archivage : " . $e->getMessage());
    }
}

header('Location: recruteur.php');
exit();