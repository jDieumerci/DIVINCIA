<?php
$host = 'localhost';
$db   = 'job_board';
$user = 'root';
$pass = ''; // Par défaut, il n'y a pas de mot de passe sur Wamp
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
     $pdo = new PDO($dsn, $user, $pass);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>