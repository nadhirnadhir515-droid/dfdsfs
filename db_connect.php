<?php
// Démarrer la session au tout début
session_start();

$host = 'localhost';
$dbname = 'ton_site_db'; // Le nom de ta base de données
$username = 'root'; // Ton nom d'utilisateur DB
$password = ''; // Ton mot de passe DB

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>