<?php
session_start();
include 'db.php';

// Vérification de sécurité (Admin/Recruteur uniquement)
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) {
    die("Accès non autorisé.");
}

if (isset($_GET['id_offre'])) {
    $id_offre = (int)$_GET['id_offre'];

    try {
        $pdo->beginTransaction();

        // 1. Supprimer les candidatures liées (nettoie l'espace candidat)
        $stmt1 = $pdo->prepare("DELETE FROM candidatures WHERE job_id = ?");
        $stmt1->execute([$id_offre]);

        // 2. Supprimer l'offre d'emploi
        $stmt2 = $pdo->prepare("DELETE FROM offre_emploi WHERE id_offre = ?");
        $stmt2->execute([$id_offre]);

        $pdo->commit();
        header('Location: recruteur.php?msg=deleted');
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Erreur : " . $e->getMessage());
    }
}