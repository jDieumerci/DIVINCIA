<?php
session_start();
include 'db.php';

// Importation des classes PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Vérifier si l'autoloader existe pour éviter une erreur fatale
if (file_exists('vendor/autoload.php')) {
    require 'vendor/autoload.php';
} else {
    die("Erreur : PHPMailer n'est pas installé (dossier vendor manquant).");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id    = $_SESSION['user_id'];
    $old_pwd    = $_POST['old_pwd'] ?? '';
    $new_pwd    = $_POST['new_pwd'] ?? '';
    $user_email = $_SESSION['user_email'] ?? '';
    $user_name  = $_SESSION['user_name'] ?? 'Candidat';

    // 1. Récupérer le mot de passe actuel en BDD
    $stmt = $pdo->prepare("SELECT password FROM utilisateurs WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    // 2. Vérification de l'ancien mot de passe
    if ($user && password_verify($old_pwd, $user['password'])) {
        
        // Validation de sécurité (longueur)
        if (strlen($new_pwd) < 8) {
            header("Location: profil-candidat.php?pwd=too_short");
            exit();
        }

        // 3. Hachage sécurisé du nouveau mot de passe
        $hashed_pwd = password_hash($new_pwd, PASSWORD_DEFAULT);
        
        // 4. Mise à jour en base de données
        $update = $pdo->prepare("UPDATE utilisateurs SET password = ? WHERE id = ?");
        $update->execute([$hashed_pwd, $user_id]);

        // 5. Envoi de l'alerte mail de sécurité
        if (!empty($user_email)) {
            $mail = new PHPMailer(true);
            try {
                // Configuration SMTP
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'votre-email@gmail.com'; // REMPLACEZ PAR VOTRE EMAIL
                $mail->Password   = 'votre-code-application'; // REMPLACEZ PAR VOTRE CODE APP 16 CHIFFRES
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;
                $mail->CharSet    = 'UTF-8';

                // Destinataires
                $mail->setFrom('votre-email@gmail.com', 'RecrutPortal Sécurité');
                $mail->addAddress($user_email, $user_name);

                // Contenu
                $mail->isHTML(true);
                $mail->Subject = 'Sécurité : Modification de votre mot de passe';
                $mail->Body    = "
                    <div style='font-family: sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                        <h2 style='color: #2c3e50;'>Bonjour " . htmlspecialchars($user_name) . ",</h2>
                        <p>Le mot de passe de votre compte vient d'être <strong>modifié avec succès</strong>.</p>
                        <p><strong>Date de l'action :</strong> " . date('d/m/Y à H:i') . "</p>
                        <div style='background: #f8f9fa; padding: 15px; border-left: 4px solid #0d6efd; margin: 20px 0;'>
                            Si vous êtes à l'origine de ce changement, vous pouvez ignorer ce message.
                        </div>
                        <p style='color: #e74c3c; font-size: 0.9em;'>
                            <strong>Si vous n'êtes pas à l'origine de cette action</strong>, veuillez contacter notre support immédiatement.
                        </p>
                        <hr style='border: 0; border-top: 1px solid #eee; margin: 20px 0;'>
                        <p style='font-size: 0.8em; color: #7f8c8d;'>Ceci est un message automatique, merci de ne pas y répondre.</p>
                    </div>";

                $mail->send();
            } catch (Exception $e) {
                error_log("Erreur PHPMailer : " . $mail->ErrorInfo);
            }
        }

        header("Location: profil-candidat.php?pwd=success");
    } else {
        header("Location: profil-candidat.php?pwd=error");
    }
    exit();
}