<?php

class Session {

    // Démarrer la session
    public static function demarrer() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Connecter un utilisateur
    public static function connecter($utilisateur) {
        self::demarrer();
        $_SESSION['user_id']       = $utilisateur['id'];
        $_SESSION['user_username'] = $utilisateur['username'];
        $_SESSION['user_fullname'] = $utilisateur['fullname'];
    }

    // Vérifier si l'utilisateur est connecté
    public static function estConnecte() {
        self::demarrer();
        return isset($_SESSION['user_id']);
    }

    // Récupérer l'utilisateur connecté
    public static function utilisateurConnecte() {
        self::demarrer();
        return [
            'id'       => $_SESSION['user_id']       ?? null,
            'username' => $_SESSION['user_username'] ?? null,
            'fullname' => $_SESSION['user_fullname'] ?? null,
        ];
    }

    // Déconnecter l'utilisateur
    public static function deconnecter() {
        self::demarrer();
        session_unset();
        session_destroy();
    }
}
?>