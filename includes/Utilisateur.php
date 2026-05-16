<?php

class Utilisateur {

    private $conn;
    private $table = 'utilisateurs';

    // Propriétés
    public $fullname;
    public $username;
    public $email;
    public $password;
    public $date_naissance;

    // Constructeur : reçoit la connexion PDO
    public function __construct($db) {
        $this->conn = $db;
    }

    // Vérifier si le nom d'utilisateur existe déjà
    public function usernameExiste() {
        $sql = "SELECT id FROM " . $this->table . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':username', $this->username);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // Vérifier si l'email existe déjà
    public function emailExiste() {
        $sql = "SELECT id FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $this->email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // Créer un nouveau compte
    public function inscrire() {
        $sql = "INSERT INTO " . $this->table . " 
                (fullname, username, email, password, date_naissance) 
                VALUES 
                (:fullname, :username, :email, :password, :date_naissance)";

        $stmt = $this->conn->prepare($sql);

        // Nettoyage des données
        $this->fullname       = htmlspecialchars(strip_tags($this->fullname));
        $this->username       = htmlspecialchars(strip_tags($this->username));
        $this->email          = htmlspecialchars(strip_tags($this->email));
        $this->date_naissance = htmlspecialchars(strip_tags($this->date_naissance));

        // Hashage du mot de passe
        $passwordHashe = password_hash($this->password, PASSWORD_BCRYPT);

        // Liaison des paramètres
        $stmt->bindParam(':fullname',       $this->fullname);
        $stmt->bindParam(':username',       $this->username);
        $stmt->bindParam(':email',          $this->email);
        $stmt->bindParam(':password',       $passwordHashe);
        $stmt->bindParam(':date_naissance', $this->date_naissance);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
    // Connecter un utilisateur
    public function connecter() {
        $sql = "SELECT id, fullname, username, password 
                FROM " . $this->table . " 
                WHERE username = :username 
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':username', $this->username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();

            // Vérification du mot de passe hashé
            if (password_verify($this->password, $row['password'])) {
                return $row;
            }
        }

        return false;
    }
}
?>