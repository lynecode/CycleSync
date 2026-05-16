<?php

class Symptome {

    private $conn;
    private $table = 'symptomes';

    public $user_id;
    public $date_symptome;
    public $humeur;
    public $energie;
    public $douleur;
    public $sommeil;
    public $gonflement;
    public $maux_tete;
    public $acne;
    public $notes;

    public function __construct($db) {
        $this->conn = $db;
    }

    // ─── ENREGISTRER OU METTRE À JOUR LES SYMPTÔMES ─────────────────
    public function enregistrer() {

        // Vérifier si une entrée existe déjà pour ce jour
        if ($this->getParDate($this->date_symptome)) {
            return $this->mettreAJour();
        }

        $sql = "INSERT INTO " . $this->table . "
                (user_id, date_symptome, humeur, energie, douleur,
                 sommeil, gonflement, maux_tete, acne, notes)
                VALUES
                (:user_id, :date_symptome, :humeur, :energie, :douleur,
                 :sommeil, :gonflement, :maux_tete, :acne, :notes)";

        $stmt = $this->conn->prepare($sql);
        $this->lierParametres($stmt);

        return $stmt->execute();
    }

    // ─── METTRE À JOUR ───────────────────────────────────────────────
    private function mettreAJour() {
        $sql = "UPDATE " . $this->table . " SET
                humeur      = :humeur,
                energie     = :energie,
                douleur     = :douleur,
                sommeil     = :sommeil,
                gonflement  = :gonflement,
                maux_tete   = :maux_tete,
                acne        = :acne,
                notes       = :notes
                WHERE user_id = :user_id 
                AND date_symptome = :date_symptome";

        $stmt = $this->conn->prepare($sql);
        $this->lierParametres($stmt);

        return $stmt->execute();
    }

    // ─── LIER LES PARAMÈTRES (éviter la répétition) ─────────────────
    private function lierParametres($stmt) {
        $this->notes = htmlspecialchars(strip_tags($this->notes ?? ''));

        $stmt->bindParam(':user_id',      $this->user_id);
        $stmt->bindParam(':date_symptome',$this->date_symptome);
        $stmt->bindParam(':humeur',       $this->humeur);
        $stmt->bindParam(':energie',      $this->energie);
        $stmt->bindParam(':douleur',      $this->douleur);
        $stmt->bindParam(':sommeil',      $this->sommeil);
        $stmt->bindParam(':gonflement',   $this->gonflement);
        $stmt->bindParam(':maux_tete',    $this->maux_tete);
        $stmt->bindParam(':acne',         $this->acne);
        $stmt->bindParam(':notes',        $this->notes);
    }

    // ─── RÉCUPÉRER PAR DATE ──────────────────────────────────────────
    public function getParDate($date) {
        $sql = "SELECT * FROM " . $this->table . "
                WHERE user_id = :user_id 
                AND date_symptome = :date
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':date',    $date);
        $stmt->execute();

        return $stmt->rowCount() > 0 ? $stmt->fetch() : null;
    }

    // ─── RÉCUPÉRER LES 7 DERNIERS JOURS ─────────────────────────────
    public function getDerniersSeptJours() {
        $sql = "SELECT * FROM " . $this->table . "
                WHERE user_id = :user_id
                AND date_symptome >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                ORDER BY date_symptome DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ─── RÉCUPÉRER TOUT L'HISTORIQUE ────────────────────────────────
    public function getTousSymptomes() {
        $sql = "SELECT * FROM " . $this->table . "
                WHERE user_id = :user_id
                ORDER BY date_symptome DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
?>