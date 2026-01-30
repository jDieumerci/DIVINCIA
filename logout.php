<?php
session_start();

// 1. Détruire toutes les variables de session (ID, Email, Nom, etc.)
$_SESSION = array();

// 2. Si un cookie de session existe, on le supprime aussi
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Détruire la session sur le serveur
session_destroy();

// 4. Rediriger vers l'accueil ou la page de connexion
header("Location: index.php?logout=success");
exit();
?>