<?php
include 'includes/header.php';

// Si l'utilisateur est déjà connecté, on le redirige
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error_message = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // --- C'EST ICI QUE TU M'AS DEMANDÉ L'ACCÈS ADMIN ---
    // AVERTISSEMENT : C'est la méthode NON SÉCURISÉE (juste pour tester)
    
    if ($email === 'admin@mon-site.com' && $password === 'SuperAdmin123!') {
        
        // Connexion admin réussie
        $_SESSION['user_id'] = 999; // ID Fictif pour l'admin
        $_SESSION['user_name'] = 'Administrateur';
        $_SESSION['user_role'] = 'admin';
        
        // Redirection vers le panel admin
        header('Location: admin.php');
        exit;
    }
    
    // --- ICI, IL FAUDRAIT VÉRIFIER LES VRAIS ÉLÈVES DANS LA DB ---
    /*
    // La VRAIE méthode sécurisée (quand tu auras des élèves)
    try {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            // Connexion élève réussie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nom'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: index.php'); // Rediriger vers l'accueil
            exit;
        } else {
            $error_message = 'Email ou mot de passe incorrect.';
        }
    } catch (PDOException $e) {
        $error_message = 'Erreur de base de données. ' . $e->getMessage();
    }
    */
    
    // Si on arrive ici (et qu'on n'est pas admin), c'est que ça n'a pas marché
    $error_message = 'Email ou mot de passe incorrect.';
}
?>

<div class="container">
    <form class="login-form" action="login.php" method="POST">
        <h1>Connexion</h1>
        
        <?php if ($error_message): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn-submit">Se connecter</button>
        
        <p style="text-align: center; margin-top: 1rem;">
            Pas encore de compte ? <a href="register.php">Inscrivez-vous</a>
        </p>
    </form>
</div>

<?php include 'includes/footer.php'; ?>