<?php
session_start();
include 'db.php';

if (isset($_GET['id']) && $_SESSION['user_type'] == 1) {
    $stmt = $pdo->prepare("UPDATE candidatures SET archive_candidat = 0 WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}

header("Location: recruteur.php?msg=restored");
exit();