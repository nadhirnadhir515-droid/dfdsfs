<?php
include 'includes/header.php';

// SÉCURITÉ : Vérifier si l'utilisateur est connecté ET s'il est admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    // Si non, on le renvoie au login
    header('Location: login.php');
    exit;
}
?>

<div class="container">
    <h1>Tableau de Bord Administrateur</h1>
    <p>Bienvenue, <?php echo htmlspecialchars($_SESSION['user_name']); ?> !</p>
    
    <h2>Gestion du site</h2>
    
    <p>C'est ici que tu pourras :</p>
    <ul>
        <li>Ajouter une nouvelle formation</li>
        <li>Modifier une formation existante</li>
        <li>Voir la liste des élèves inscrits</li>
        <li>Valider les paiements</li>
    </ul>
    
    <h3>Statistiques Rapides</h3>
    <?php
    try {
        $count_users = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'eleve'")->fetchColumn();
        $count_formations = $pdo->query("SELECT COUNT(*) FROM formations")->fetchColumn();
        
        echo "<p><strong>Nombre d'élèves :</strong> " . $count_users . "</p>";
        echo "<p><strong>Nombre de formations :</strong> " . $count_formations . "</p>";
        
    } catch (PDOException $e) {
        echo "<p>Erreur stats : " . $e->getMessage() . "</p>";
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>