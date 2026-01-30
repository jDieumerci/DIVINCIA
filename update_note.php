<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) { exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job_id = $_POST['job_id'];
    $email = $_POST['email'];
    $note = $_POST['note'];

    try {
        $stmt = $pdo->prepare("UPDATE candidatures SET note_interne = :note WHERE job_id = :job_id AND email = :email");
        $stmt->execute([
            ':note' => $note,
            ':job_id' => $job_id,
            ':email' => $email
        ]);
        echo "success";
    } catch (PDOException $e) {
        echo "error";
    }
}