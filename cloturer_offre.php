<?php
include 'db.php';

$job_id = $_POST['job_id'];
$email_elu = $_POST['email_elu'];

try {
    $pdo->beginTransaction();

    // 1. Accepter l'élu
    $pdo->prepare("UPDATE candidatures SET statut = 'Acceptée' WHERE job_id = ? AND email = ?")
        ->execute([$job_id, $email_elu]);

    // 2. Rejeter les autres AUTOMATIQUEMENT (Point 2.4)
    $pdo->prepare("UPDATE candidatures SET statut = 'Refusée' WHERE job_id = ? AND email != ?")
        ->execute([$job_id, $email_elu]);

    // 3. Créer les notifications pour tout le monde
    // Notification de succès pour l'élu
    $pdo->prepare("INSERT INTO notifications (user_id, message) SELECT id, 'Félicitations ! Vous avez été sélectionné.' FROM utilisateurs WHERE email = ?")
        ->execute([$email_elu]);

    $pdo->commit();
    header("Location: recruteur.php?cloture=success");
} catch (Exception $e) {
    $pdo->rollBack();
    die("Erreur : " . $e->getMessage());
}