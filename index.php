<?php include 'includes/header.php'; ?>

<div class="hero">
    <h1>Devenez Développeur Web en quelques semaines</h1>
    <p>Des formations complètes, du débutant à l'expert.</p>
    <a href="formations.php" class="btn">Voir toutes les formations</a>
</div>

<div class="container">
    <h2 class="section-title">Nos formations populaires</h2>
    
    <div class="formations-grid">
        <?php
        // On récupère les 4 premières formations de la DB
        try {
            $stmt = $pdo->query("SELECT * FROM formations LIMIT 4");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo '<div class="formation-card">';
                // On met une image par défaut si 'image_url' est vide
                $image = !empty($row['image_url']) ? $row['image_url'] : 'https://via.placeholder.com/400x200?text=Formation';
                echo '<img src="' . htmlspecialchars($image) . '" alt="' . htmlspecialchars($row['titre']) . '">';
                echo '<div class="formation-card-content">';
                echo '<h3>' . htmlspecialchars($row['titre']) . '</h3>';
                echo '<p>' . htmlspecialchars(substr($row['description'], 0, 100)) . '...</p>';
                echo '<div class="prix">' . htmlspecialchars($row['prix']) . ' €</div>';
                // Ce lien devrait mener à la page de la formation
                echo '<a href="cours.php?id=' . $row['id'] . '" class="btn-voir">Voir la formation</a>';
                echo '</div>';
                echo '</div>';
            }
        } catch (PDOException $e) {
            echo "<p>Erreur lors de la récupération des formations : " . $e->getMessage() . "</p>";
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>