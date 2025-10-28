<?php
include 'includes/header.php';

// 1. Récupérer l'ID de la formation depuis l'URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container'><p>Formation non trouvée.</p></div>";
    include 'includes/footer.php';
    exit;
}
$formation_id = $_GET['id'];

// 2. Récupérer les infos de la formation
try {
    $stmt = $pdo->prepare("SELECT * FROM formations WHERE id = ?");
    $stmt->execute([$formation_id]);
    $formation = $stmt->fetch();

    if (!$formation) {
        echo "<div class='container'><p>Formation non trouvée.</p></div>";
        include 'includes/footer.php';
        exit;
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    include 'includes/footer.php';
    exit;
}

// 3. Vérifier si l'utilisateur a accès (est-il inscrit ?)
$a_acces = false;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // L'admin a accès à tout
    if ($_SESSION['user_role'] == 'admin') {
        $a_acces = true;
    } else {
        // Vérifier si l'élève est inscrit
        $check_stmt = $pdo->prepare("SELECT * FROM inscriptions WHERE utilisateur_id = ? AND formation_id = ?");
        $check_stmt->execute([$user_id, $formation_id]);
        if ($check_stmt->fetch()) {
            $a_acces = true;
        }
    }
}
?>

<div class="container">
    <h1><?php echo htmlspecialchars($formation['titre']); ?></h1>
    <p><?php echo htmlspecialchars($formation['description']); ?></p>
    
    <hr>

    <?php if ($a_acces): ?>
        
        <h2>Contenu de la formation</h2>
        
        <p>Ici, on afficherait la liste des vidéos, les PDF, etc.</p>
        
        <?php
        // On récupère les leçons pour ce cours
        $lecons_stmt = $pdo->prepare("SELECT * FROM lecons WHERE formation_id = ? ORDER BY id ASC");
        $lecons_stmt->execute([$formation_id]);
        
        echo '<ul>';
        while($lecon = $lecons_stmt->fetch()) {
            echo '<li>';
            echo '<strong>' . htmlspecialchars($lecon['titre']) . '</strong><br>';
            echo '<p>' . htmlspecialchars($lecon['contenu_texte']) . '</p>';
            
            if (!empty($lecon['video_url'])) {
                 // On intègre une vidéo (exemple YouTube)
                echo '<iframe width="560" height="315" src="' . htmlspecialchars($lecon['video_url']) . '" frameborder="0" allowfullscreen></iframe><br>';
            }
            if (!empty($lecon['ressource_url'])) {
                echo '<a href="' . htmlspecialchars($lecon['ressource_url']) . '" download>Télécharger les ressources (PDF, ZIP...)</a>';
            }
            echo '</li><hr>';
        }
        echo '</ul>';
        
        // J'ajoute un exemple de PDF (tu devras créer ce fichier)
        echo '<h3>Ressource principale</h3>';
        echo '<a href="ressources/formation-html.pdf" download>Télécharger le PDF complet du cours</a>';
        
        ?>

    <?php else: ?>

        <h2>Accéder à cette formation</h2>
        <p>Pour débloquer ce cours et toutes ses vidéos, vous devez l'acheter.</p>
        
        <div class="prix" style="font-size: 2rem; font-weight: 700; color: #0056b3; margin-bottom: 1.5rem;">
            Prix : <?php echo htmlspecialchars($formation['prix']); ?> €
        </div>
        
        <h4>Méthodes de paiement :</h4>
        
        <form action="faux_paiement.php" method="POST">
            <input type="hidden" name="formation_id" value="<?php echo $formation_id; ?>">
            <p><strong>Payer avec PayPal :</strong></p>
            <button type="submit" name="payment_method" value="paypal" class="btn-submit">Payer via PayPal</button>
            
            <p style="margin-top: 1.5rem;"><strong>Payer par Carte Bancaire (Stripe) :</strong></p>
            <button type="submit" name="payment_method" value="stripe" class="btn-submit">Payer par Carte</button>
        </form>
        
    <?php endif; ?>
    
</div>

<?php include 'includes/footer.php'; ?>