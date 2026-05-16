<?php

class Conseil {

    private $conn;
    private $table = 'conseils';

    public function __construct($db) {
        $this->conn = $db;
    }

    // ─── RÉCUPÉRER LES CONSEILS PAR PHASE ───────────────────────────
    public function getParPhase($phase) {
        $sql = "SELECT * FROM " . $this->table . "
                WHERE phase_cycle = :phase
                ORDER BY categorie ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':phase', $phase);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ─── RÉCUPÉRER TOUS LES CONSEILS ────────────────────────────────
    public function getTousConseils() {
        $sql = "SELECT * FROM " . $this->table . "
                ORDER BY phase_cycle ASC, categorie ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ─── INSÉRER UN CONSEIL (pour peupler la BDD) ───────────────────
    public function inserer($phase, $categorie, $titre, $contenu) {
        $sql = "INSERT INTO " . $this->table . "
                (phase_cycle, categorie, titre, contenu)
                VALUES (:phase, :categorie, :titre, :contenu)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':phase',     $phase);
        $stmt->bindParam(':categorie', $categorie);
        $stmt->bindParam(':titre',     $titre);
        $stmt->bindParam(':contenu',   $contenu);

        return $stmt->execute();
    }
}
?>
