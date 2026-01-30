<?php
include 'db.php';
$id = $_GET['id'];

// On ne supprime pas, on change juste un drapeau (flag)
$sql = "UPDATE candidatures SET archive_candidat = 1 WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: recruteur.php");
?>