<?php
include 'db.php';

// On récupère toutes les offres triées par la plus récente
$sql = "SELECT id, titre, description, lieu, date_publication, date_cloture FROM offres ORDER BY date_publication DESC";
$stmt = $pdo->query($sql);
$offres = $stmt->fetchAll(PDO::FETCH_ASSOC);

// On envoie le résultat au format JSON pour le JavaScript
header('Content-Type: application/json');
echo json_encode($offres);
?>