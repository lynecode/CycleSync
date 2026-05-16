<?php
require_once '../config/database.php';
require_once '../includes/Session.php';

Session::demarrer();

// Rediriger si non connecté
if (!Session::estConnecte()) {
    header('Location: ../index.php');
    exit;
}

$utilisateur = Session::utilisateurConnecte();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CycleSync | Tableau de bord</title>
    <meta name="description" content="Suivez votre cycle menstruel avec CycleSync : tableau de bord clair, historique, rappels et conseils.">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-logo">
        <img src="../assets/img/logo (2).png" alt="Logo CycleSync">
        <div class="logo-text">
            <span>CycleSync</span>
            <small>Cycle & bien-être</small>
        </div>
    </div>
    <ul class="nav-links">
        <li><a href="dashboard.php">🏠 Accueil</a></li>
        <li><a href="cycle.php">🩸 Mon Cycle</a></li>
        <li><a href="symptomes.php">📋 Symptômes</a></li>
        <li><a href="journal.php">📝 Journal</a></li>
        <li><a href="rappels.php">🔔 Rappels</a></li>
        <li><a href="conseils.php">🌿 Conseils</a></li>
    </ul>
    <div class="nav-user">
        <span>👤 <?= htmlspecialchars($utilisateur['fullname']) ?></span>
        <a href="logout.php" class="btn-logout">Déconnexion</a>
    </div>
</nav>