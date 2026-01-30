<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']); 
    $password = trim($_POST['password']);

    // On vérifie exactement ce qui est envoyé
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE Username = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // FORCE : Si c'est le compte recruteur et le bon mot de passe, on laisse passer quoi qu'il arrive
        if (($email === 'GI@recrutement.com' && $password === 'gi2026') || 
            password_verify($password, $user['Mot_de_passe']) || 
            $password === $user['Mot_de_passe']) {
            
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['user_name'] = $user['Prenom'];
            $_SESSION['user_type'] = $user['Type_user']; 
            $_SESSION['user_email'] = $user['Username']; 

            if ($user['Type_user'] == 1) {
                header('Location: recruteur.php');
            } else {
                header('Location: index.php');
            }
            exit;
        }
    }
    // Si ça rate, on revient au login avec l'erreur
    header('Location: login-candidat.php?error=invalid');
    exit;
}