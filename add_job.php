<?php
include 'db.php';
session_start();

// Sécurité : Vérifier si l'utilisateur est bien connecté avant d'ajouter
header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(["status" => "error", "message" => "Session expirée ou non autorisée."]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Récupération et nettoyage des données
    $titre = strip_tags($_POST['titre'] ?? '');
    $ville = strip_tags($_POST['ville'] ?? '');
    $date_exp = $_POST['date_expiration'] ?? '';

    // Vérification des champs
    if (empty($titre) || empty($ville) || empty($date_exp)) {
        echo json_encode(["status" => "error", "message" => "Tous les champs sont obligatoires."]);
        exit;
    }

    try {
        // 2. Requête SQL d'insertion
        // J'utilise 'type_contrat' comme 'Concours' par défaut pour ta table
        $sql = "INSERT INTO offre_emploi (titre, ville, date_expiration, type_contrat, entreprise_id) 
                VALUES (:titre, :ville, :date_exp, 'Concours', :ent_id)";
        
        $stmt = $pdo->prepare($sql);
        
        // On lie les valeurs (entreprise_id peut être lié à l'ID de l'admin par exemple)
        $result = $stmt->execute([
            ':titre'    => $titre,
            ':ville'    => $ville,
            ':date_exp' => $date_exp,
            ':ent_id'   => $_SESSION['admin_id'] 
        ]);

        if ($result) {
            echo json_encode(["status" => "success", "message" => "Offre publiée !"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Erreur lors de l'insertion."]);
        }

    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Erreur BDD : " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Accès refusé."]);
}
?>