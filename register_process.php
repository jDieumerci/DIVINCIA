<?php
// 1. Démarrer la session pour pouvoir stocker les infos de l'utilisateur
session_start(); 
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyage des entrées
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    // Hachage sécurisé du mot de passe
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    try {
        // 2. Insertion en base de données avec les colonnes exactes
        $sql = "INSERT INTO utilisateur (Prenom, Username, Mot_de_passe, Type_user) VALUES (?, ?, ?, 0)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $email, $password]);

        // 3. RECUPERER L'ID GENERE : Très important pour le profil !
        $user_id = $pdo->lastInsertId();

        // 4. INITIALISER LA SESSION : Cela règle l'erreur "Undefined array key"
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $nom;
        $_SESSION['user_email'] = $email; // Règle l'erreur ligne 13 de profil-candidat.php
        $_SESSION['user_type'] = 0; // 0 car c'est un candidat

        // Redirection vers le profil ou l'accueil avec succès
        header('Location: profil-candidat.php?registration=success');
        exit();

    } catch (PDOException $e) {
        // Gestion des erreurs (ex: email déjà pris)
        if ($e->getCode() == 23000) {
            header('Location: login-candidat.php?error=already_exists');
        } else {
            echo "Erreur lors de l'inscription : " . $e->getMessage();
        }
        exit();
    }
}