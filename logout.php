<?php
session_start(); // Démarrer la session pour y accéder
session_unset(); // Supprimer toutes les variables de session
session_destroy(); // Détruire la session

// Rediriger vers la page d'accueil
header('Location: index.php');
exit;
?>