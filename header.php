<?php
// On inclut la connexion DB qui démarre aussi la session
include_once 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Site de Formation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="index.php" class="logo">FormaSite</a>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="formations.php">Formations</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                
                <?php if ($_SESSION['user_role'] == 'admin'): ?>
                    <a href="admin.php">Admin</a>
                <?php endif; ?>
                
                <a href="logout.php" class="btn-login">Déconnexion</a>
                
            <?php else: ?>
                <a href="login.php" class="btn-login">Connexion</a>
            <?php endif; ?>
            
        </nav>
    </header>