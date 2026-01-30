<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) { exit(); }

// 1. On récupère les mêmes filtres que sur la page principale
$filter_job = $_GET['filter_job'] ?? '';
$search_name = $_GET['search_name'] ?? '';

// 2. Préparation de la requête
$sql = "SELECT c.nom_complet, c.email, o.Titre, c.statut, c.date_postulation 
        FROM candidatures c 
        INNER JOIN offre_emploi o ON c.job_id = o.id_offre 
        WHERE 1=1";
$params = [];

if (!empty($filter_job)) { $sql .= " AND c.job_id = :job_id"; $params[':job_id'] = $filter_job; }
if (!empty($search_name)) { $sql .= " AND c.nom_complet LIKE :search"; $params[':search'] = "%$search_name%"; }

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Entêtes pour forcer le téléchargement
$filename = "candidatures_" . date('Y-m-d') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// 4. Création du fichier CSV
$output = fopen('php://output', 'w');

// Ajout du BOM UTF-8 pour qu'Excel lise bien les accents
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Entêtes des colonnes
fputcsv($output, ['Nom Complet', 'Email', 'Poste', 'Statut', 'Date de postulation'], ';');

// Données
foreach ($rows as $row) {
    fputcsv($output, $row, ';');
}

fclose($output);
exit();