<?php
session_start();
include 'db.php';

// Sécurité : uniquement recruteur
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) { exit('Accès refusé'); }

if (isset($_GET['id'])) {
    $id_offre = $_GET['id'];

    try {
        // 1. Nettoyage des fichiers PDF sur le serveur
        $stmt_cv = $pdo->prepare("SELECT cv FROM candidatures WHERE job_id = :id");
        $stmt_cv->execute([':id' => $id_offre]);
        $cvs = $stmt_cv->fetchAll();

        foreach ($cvs as $row) {
            if (!empty($row['cv'])) {
                $path = "uploads/" . $row['cv'];
                if (file_exists($path)) { unlink($path); }
            }
        }

        // 2. Suppression des candidatures en BDD
        $stmt_del_can = $pdo->prepare("DELETE FROM candidatures WHERE job_id = :id");
        $stmt_del_can->execute([':id' => $id_offre]);

        // 3. Suppression de l'offre
        $stmt_del_offre = $pdo->prepare("DELETE FROM offre_emploi WHERE id_offre = :id");
        $stmt_del_offre->execute([':id' => $id_offre]);

        header('Location: recruteur.php?offre_deleted=1');
        exit();
    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
}