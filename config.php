<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$host = 'localhost';
$dbname = 'vote_plateform';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die(json_encode(['success'=>false,'error'=>'Erreur de connexion à la base: '.$e->getMessage()]));
}
?>
