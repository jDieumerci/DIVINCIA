<?php
session_start();
include 'db.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("SELECT cv FROM candidatures WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    if ($row && !empty($row['cv'])) {
        // On indique le dossier 'uploads/' créé à l'étape précédente
        $filepath = 'uploads/' . $row['cv']; 

        if (file_exists($filepath)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="CV.pdf"');
            readfile($filepath);
            exit;
        } else {
            die("Erreur : Le fichier est introuvable dans le dossier uploads/ (".$row['cv'].")");
        }
    }
}