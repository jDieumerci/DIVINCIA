<?php
session_start();
include 'db.php';

// Sécurité : Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login-candidat.php");
    exit();
}

// Récupération des données POST
$job_id = $_POST['id_offre'] ?? null; 
$motivation = $_POST['cv_motivation'] ?? ''; // Le fameux champ du formulaire
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
// On récupère l'email depuis la session (ou la DB si non présent en session)
$user_email = $_SESSION['user_email'] ?? 'non-renseigne@mail.com'; 

if (!$job_id) {
    die("Erreur : L'identifiant de l'offre est introuvable.");
}

// Gestion de l'upload PDF (Point 2.2 du CDC)
$new_filename = null;
if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] == 0) {
    $ext = pathinfo($_FILES['cv_file']['name'], PATHINFO_EXTENSION);
    if (strtolower($ext) !== 'pdf') {
        die("Erreur : Seul le format PDF est accepté.");
    }
    
    $new_filename = "cv_" . $user_id . "_" . time() . ".pdf";
    if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }
    move_uploaded_file($_FILES['cv_file']['tmp_name'], "uploads/" . $new_filename);
} else {
    die("Erreur : Veuillez télécharger votre CV.");
}

try {
    // Insertion propre (Vérifiez bien que les noms de colonnes correspondent à votre table)
    $sql = "INSERT INTO candidatures (job_id, email, nom_complet, cv, cv_motivation, statut) 
            VALUES (:job_id, :email, :nom, :cv, :motivation, 'En attente')";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':job_id'     => $job_id,
        ':email'      => $user_email,
        ':nom'        => $user_name,
        ':cv'         => $new_filename,
        ':motivation' => $motivation
    ]);

    // Notification automatique (Point 2.2 du CDC)
    // On simule l'envoi en DB pour l'historique du candidat
    $notif_sql = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
    $pdo->prepare($notif_sql)->execute([
        $user_id, 
        "Confirmation : Votre candidature pour l'offre n°$job_id a été transmise avec succès."
    ]);

    // Redirection vers l'accueil avec un message de succès
    header("Location: index.php?status=success");
    exit();

} catch (PDOException $e) {
    // Si l'erreur persiste, c'est que le nom de la colonne dans SQL est différent
    die("Erreur SQL technique : " . $e->getMessage());
}
?>