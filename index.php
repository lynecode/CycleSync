<?php
require_once 'config/database.php';
require_once 'includes/Utilisateur.php';
require_once 'includes/Session.php';

Session::demarrer();

// Si déjà connecté, rediriger vers le dashboard
if (Session::estConnecte()) {
    header('Location: pages/dashboard.php');
    exit;
}

$erreurs = [];
$fieldErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Validations
    if (empty($username)) { $erreurs[] = "Le nom d'utilisateur est obligatoire."; $fieldErrors['username'] = "Le nom d'utilisateur est obligatoire."; }
    if (empty($password)) { $erreurs[] = "Le mot de passe est obligatoire."; $fieldErrors['password'] = "Le mot de passe est obligatoire."; }

    if (empty($erreurs)) {

        // Connexion à la base de données
        $database = new Database();
        $db       = $database->getConnexion();

        // Instanciation de l'utilisateur
        $utilisateur           = new Utilisateur($db);
        $utilisateur->username = $username;
        $utilisateur->password = $password;

        $resultat = $utilisateur->connecter();

        if ($resultat) {
            // Créer la session
            Session::connecter($resultat);
            header('Location: pages/dashboard.php');
            exit;
        } else {
            $erreurs[] = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - CycleSync</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <div class="container">

        <aside class="left">
            <img src="assets/img/logo (2).png" alt="CycleSync Logo" class="logo">
        </aside>

        <main class="right">
            <h1>CONNEXION</h1>
            <p class="subline">Connectez-vous pour accéder à votre suivi personnel et vos prédictions.</p>

            <?php if (!empty($erreurs)): ?>
                <div class="erreurs">
                    <?php foreach ($erreurs as $erreur): ?>
                        <p class="erreur">⚠️ <?= $erreur ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="index.php" method="post" novalidate>

                <div class="form-group">
                    <label for="username">Nom d'utilisateur :</label>
                    <input id="username" name="username" type="text" 
                           placeholder="Nom d'utilisateur" 
                           value="<?= htmlspecialchars($username ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe :</label>
                    <input id="password" name="password" type="password" 
                           placeholder="Mot de passe" required>
                </div>

                <button type="submit" class="btn">Se connecter</button>

            </form>

            <p class="inscription-text">
                Pas encore de compte ? 
                <a href="pages/inscription.php">Inscrivez-vous</a>
            </p>

        </main>
    </div>
</body>
</html>