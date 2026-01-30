<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) { exit(); }

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("UPDATE candidatures SET archive_candidat = 0 WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: archives.php?restored=1');
    exit();
}