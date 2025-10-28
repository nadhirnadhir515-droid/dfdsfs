<?php include 'includes/header.php'; ?>

<div class="container">
    <h2 class="section-title">Toutes nos Formations</h2>
    
    <div class="formations-grid">
        <?php
        // On récupère TOUTES les formations
        try {
            $stmt = $pdo->query("SELECT * FROM formations ORDER BY titre ASC");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo '<div class="formation-card">';
                $image = !empty($row['image_url']) ? $row['image_url'] : 'https://via.placeholder.com/400x200?text=Formation';
                echo '<img src="' . htmlspecialchars($image) . '" alt="' . htmlspecialchars($row['titre']) . '">';
                echo '<div class="formation-card-content">';
                echo '<h3>' . htmlspecialchars($row['titre']) . '</h3>';
                echo '<p>' . htmlspecialchars($row['description']) . '</p>';
                echo '<div class="prix">' . htmlspecialchars($row['prix']) . ' €</div>';
                echo '<a href="cours.php?id=' . $row['id'] . '" class="btn-voir">Commencer</a>';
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