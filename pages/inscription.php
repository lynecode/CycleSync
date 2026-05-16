<?php
require_once '../config/database.php';
require_once '../includes/Utilisateur.php';

$erreurs = [];
$fieldErrors = [];
$succes  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des données du formulaire
    $fullname       = trim($_POST['fullname']       ?? '');
    $username       = trim($_POST['username']       ?? '');
    $email          = trim($_POST['email']          ?? '');
    $password       = trim($_POST['password']       ?? '');
    $password2      = trim($_POST['password2']      ?? '');
    $date_naissance = trim($_POST['date_naissance'] ?? '');

    // Validations
    if (empty($fullname))       { $erreurs[] = "Le nom complet est obligatoire."; $fieldErrors['fullname'] = "Le nom complet est obligatoire."; }
    if (empty($username))       { $erreurs[] = "Le nom d'utilisateur est obligatoire."; $fieldErrors['username'] = "Le nom d'utilisateur est obligatoire."; }
    if (empty($email))          { $erreurs[] = "L'email est obligatoire."; $fieldErrors['email'] = "L'email est obligatoire."; }
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $erreurs[] = "Email invalide."; $fieldErrors['email'] = "Email invalide."; }
    if (empty($password))       { $erreurs[] = "Le mot de passe est obligatoire."; $fieldErrors['password'] = "Le mot de passe est obligatoire."; }
    if (!empty($password) && strlen($password) < 6)  { $erreurs[] = "Le mot de passe doit contenir au moins 6 caractères."; $fieldErrors['password'] = "Min. 6 caractères."; }
    if ($password !== $password2) { $erreurs[] = "Les mots de passe ne correspondent pas."; $fieldErrors['password2'] = "Les mots de passe ne correspondent pas."; }

    if (empty($erreurs)) {

        // Connexion à la base de données
        $database = new Database();
        $db       = $database->getConnexion();

        // Instanciation de l'utilisateur
        $utilisateur           = new Utilisateur($db);
        $utilisateur->fullname       = $fullname;
        $utilisateur->username       = $username;
        $utilisateur->email          = $email;
        $utilisateur->password       = $password;
        $utilisateur->date_naissance = $date_naissance;

        // Vérification des doublons
        if ($utilisateur->usernameExiste()) {
            $erreurs[] = "Ce nom d'utilisateur est déjà pris.";
        } elseif ($utilisateur->emailExiste()) {
            $erreurs[] = "Cet email est déjà utilisé.";
        } elseif ($utilisateur->inscrire()) {
            $succes = "Compte créé avec succès ! <a href='../index.php'>Connectez-vous</a>";
        } else {
            $erreurs[] = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - CycleSync</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <div class="container">

        <aside class="left">
            <img src="../assets/img/logo (2).png" alt="CycleSync Logo" class="logo">
        </aside>

        <main class="right">
            <h1>INSCRIPTION</h1>
            <p class="subline">Créez un compte gratuit pour suivre votre cycle et vos symptômes.</p>

            <?php if (!empty($erreurs)): ?>
                <div class="erreurs">
                    <?php foreach ($erreurs as $erreur): ?>
                        <p class="erreur">⚠️ <?= $erreur ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($succes): ?>
                <p class="succes">✅ <?= $succes ?></p>
            <?php endif; ?>

            <form action="inscription.php" method="post" novalidate>

                <div class="form-group <?= isset($fieldErrors['fullname']) ? 'invalid' : '' ?>">
                    <label for="fullname">Nom complet :</label>
                    <input id="fullname" name="fullname" type="text" placeholder="Prénom Nom" value="<?= htmlspecialchars($fullname ?? '') ?>" required>
                    <?php if(isset($fieldErrors['fullname'])): ?>
                      <div class="field-error"><?= htmlspecialchars($fieldErrors['fullname']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($fieldErrors['username']) ? 'invalid' : '' ?>">
                    <label for="username">Nom d'utilisateur :</label>
                    <input id="username" name="username" type="text" placeholder="Nom d'utilisateur" value="<?= htmlspecialchars($username ?? '') ?>" required>
                    <?php if(isset($fieldErrors['username'])): ?>
                      <div class="field-error"><?= htmlspecialchars($fieldErrors['username']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($fieldErrors['email']) ? 'invalid' : '' ?>">
                    <label for="email">Email :</label>
                    <input id="email" name="email" type="email" placeholder="exemple@email.com" value="<?= htmlspecialchars($email ?? '') ?>" required>
                    <?php if(isset($fieldErrors['email'])): ?>
                      <div class="field-error"><?= htmlspecialchars($fieldErrors['email']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($fieldErrors['date_naissance']) ? 'invalid' : '' ?>">
                    <label for="date_naissance">Date de naissance :</label>
                    <input id="date_naissance" name="date_naissance" type="date" value="<?= htmlspecialchars($date_naissance ?? '') ?>" required>
                    <?php if(isset($fieldErrors['date_naissance'])): ?>
                      <div class="field-error"><?= htmlspecialchars($fieldErrors['date_naissance']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($fieldErrors['password']) ? 'invalid' : '' ?>">
                    <label for="password">Mot de passe :</label>
                    <input id="password" name="password" type="password" placeholder="Min. 6 caractères" required>
                    <?php if(isset($fieldErrors['password'])): ?>
                      <div class="field-error"><?= htmlspecialchars($fieldErrors['password']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($fieldErrors['password2']) ? 'invalid' : '' ?>">
                    <label for="password2">Confirmer mot de passe :</label>
                    <input id="password2" name="password2" type="password" placeholder="Confirmer mot de passe" required>
                    <?php if(isset($fieldErrors['password2'])): ?>
                      <div class="field-error"><?= htmlspecialchars($fieldErrors['password2']) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn">Créer mon compte</button>

            </form>

            <p class="inscription-text">Déjà inscrit ? <a href="../index.php">Connectez-vous</a></p>

        </main>
    </div>
</body>
</html>