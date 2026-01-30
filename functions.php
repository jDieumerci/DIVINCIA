<?php
// Importation des classes PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// On charge les fichiers de la bibliothèque
// Assure-toi d'avoir créé le dossier PHPMailer avec ces fichiers dedans
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

/**
 * Fonction universelle pour envoyer un email
 * Répond aux exigences 2.2 et 2.4 du cahier des charges
 */
function envoyerEmail($destinataire, $sujet, $messageHtml) {
    $mail = new PHPMailer(true);

    try {
        // --- CONFIGURATION SERVEUR (Exemple avec Gmail) ---
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        
        // IMPORTANT : Utilise ton email et un "Mot de passe d'application" Google
        $mail->Username   = 'ton.email@gmail.com'; 
        $mail->Password   = 'votre_code_application_16_lettres'; 
        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // --- EXPÉDITEUR ET DESTINATAIRE ---
        $mail->setFrom('recrutement@jobportal.ma', 'JobPortal - Service Recrutement');
        $mail->addAddress($destinataire);

        // --- CONTENU ---
        $mail->isHTML(true);
        $mail->Subject = $sujet;
        $mail->Body    = $messageHtml;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // En cas d'erreur, on peut logger l'erreur ici : $e->getMessage()
        return false;
    }
}