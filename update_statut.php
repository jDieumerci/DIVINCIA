<?php
session_start();
include 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) {
    die("Accès refusé.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_candidature = $_POST['id'] ?? null;
    $nouveau_statut = $_POST['nouveau_statut'] ?? null;

    if ($id_candidature && $nouveau_statut) {
        try {
            $stmt = $pdo->prepare("SELECT c.email, c.nom_complet, o.Titre FROM candidatures c 
                                   JOIN offre_emploi o ON c.job_id = o.id_offre 
                                   WHERE c.id = ?");
            $stmt->execute([$id_candidature]);
            $candidat = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($candidat) {
                // Mise à jour BDD
                $update = $pdo->prepare("UPDATE candidatures SET statut = ? WHERE id = ?");
                $update->execute([$nouveau_statut, $id_candidature]);

                $mail = new PHPMailer(true);
                
                try {
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'jeffersondieumercinerguidimako@gmail.com'; 
                    $mail->Password   = 'fsgrebctlgzubtbr'; 
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587;
                    $mail->CharSet    = 'UTF-8';

                    // --- CORRECTIF SSL POUR LOCALHOST ---
                    $mail->SMTPOptions = array(
                        'ssl' => array(
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                            'allow_self_signed' => true
                        )
                    );

                    $mail->setFrom('jeffersondieumercinerguidimako@gmail.com', 'Service Recrutement');
                    $mail->addAddress($candidat['email'], $candidat['nom_complet']);

                    $mail->isHTML(true);
                    $mail->Subject = "Mise à jour de votre candidature : " . $candidat['Titre'];
                    
                    $color = ($nouveau_statut == 'Acceptée') ? '#198754' : (($nouveau_statut == 'Refusée') ? '#dc3545' : '#0d6efd');

                    $mail->Body = "
                        <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #ddd;'>
                            <h2>Bonjour {$candidat['nom_complet']},</h2>
                            <p>Le statut de votre candidature pour <strong>{$candidat['Titre']}</strong> est désormais :</p>
                            <h3 style='color: $color;'>$nouveau_statut</h3>
                            <p>Connectez-vous à votre espace pour en savoir plus.</p>
                        </div>";

                    $mail->send();
                    header("Location: recruteur.php?update=success");
                } catch (Exception $e) {
                    // Si l'envoi échoue, on affiche l'erreur PHPMailer pour comprendre
                    echo "Erreur lors de l'envoi de l'email : {$mail->ErrorInfo}";
                    exit(); 
                }
            }
        } catch (PDOException $e) {
            die("Erreur BDD : " . $e->getMessage());
        }
    }
}