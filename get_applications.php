<?php
include 'db.php';
header('Content-Type: application/json');

try {
    // On récupère toutes les candidatures triées par date
    $stmt = $pdo->query("SELECT * FROM candidature ORDER BY date_envoi DESC");
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($applications);
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>