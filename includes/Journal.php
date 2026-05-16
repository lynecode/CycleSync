<?php

class Journal {

    private $conn;
    private $table = 'journal';

    public $user_id;
    public $date_entree;
    public $contenu;

    public function __construct($db) {
        $this->conn = $db;
    }

    // ─── ENREGISTRER UNE ENTRÉE ──────────────────────────────────────
    public function enregistrer() {

        // Vérifier si une entrée existe déjà pour ce jour
        if ($this->getParDate($this->date_entree)) {
            return $this->mettreAJour();
        }

        $sql = "INSERT INTO " . $this->table . "
                (user_id, date_entree, contenu)
                VALUES (:user_id, :date_entree, :contenu)";

        $stmt = $this->conn->prepare($sql);
        $this->lierParametres($stmt);

        return $stmt->execute();
    }

    // ─── METTRE À JOUR UNE ENTRÉE ────────────────────────────────────
    private function mettreAJour() {
        $sql = "UPDATE " . $this->table . " SET
                contenu = :contenu
                WHERE user_id     = :user_id
                AND   date_entree = :date_entree";

        $stmt = $this->conn->prepare($sql);
        $this->lierParametres($stmt);

        return $stmt->execute();
    }

    // ─── LIER LES PARAMÈTRES ─────────────────────────────────────────
    private function lierParametres($stmt) {
        $this->contenu = htmlspecialchars(strip_tags($this->contenu));

        $stmt->bindParam(':user_id',    $this->user_id);
        $stmt->bindParam(':date_entree',$this->date_entree);
        $stmt->bindParam(':contenu',    $this->contenu);
    }

    // ─── RÉCUPÉRER UNE ENTRÉE PAR DATE ──────────────────────────────
    public function getParDate($date) {
        $sql = "SELECT * FROM " . $this->table . "
                WHERE user_id     = :user_id
                AND   date_entree = :date
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':date',    $date);
        $stmt->execute();

        return $stmt->rowCount() > 0 ? $stmt->fetch() : null;
    }

    // ─── RÉCUPÉRER TOUTES LES ENTRÉES ───────────────────────────────
    public function getToutesEntrees() {
        $sql = "SELECT * FROM " . $this->table . "
                WHERE user_id = :user_id
                ORDER BY date_entree DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ─── SUPPRIMER UNE ENTRÉE ────────────────────────────────────────
    public function supprimer($id) {
        $sql = "DELETE FROM " . $this->table . "
                WHERE id      = :id
                AND   user_id = :user_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id',      $id);
        $stmt->bindParam(':user_id', $this->user_id);

        return $stmt->execute();
    }
}
?>