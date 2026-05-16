<?php

class Rappel {

    private $conn;
    private $table = 'rappels';

    public $user_id;
    public $type_rappel;
    public $titre;
    public $heure;
    public $jours_semaine;
    public $actif;

    public function __construct($db) {
        $this->conn = $db;
    }

    // ─── ENREGISTRER UN RAPPEL ───────────────────────────────────────
    public function enregistrer() {
        $sql = "INSERT INTO " . $this->table . "
                (user_id, type_rappel, titre, heure, jours_semaine, actif)
                VALUES
                (:user_id, :type_rappel, :titre, :heure, :jours_semaine, :actif)";

        $stmt = $this->conn->prepare($sql);

        $this->titre        = htmlspecialchars(strip_tags($this->titre));
        $this->jours_semaine = htmlspecialchars(strip_tags($this->jours_semaine ?? ''));

        $stmt->bindParam(':user_id',      $this->user_id);
        $stmt->bindParam(':type_rappel',  $this->type_rappel);
        $stmt->bindParam(':titre',        $this->titre);
        $stmt->bindParam(':heure',        $this->heure);
        $stmt->bindParam(':jours_semaine',$this->jours_semaine);
        $stmt->bindParam(':actif',        $this->actif);

        return $stmt->execute();
    }

    // ─── RÉCUPÉRER TOUS LES RAPPELS ─────────────────────────────────
    public function getTousRappels() {
        $sql = "SELECT * FROM " . $this->table . "
                WHERE user_id = :user_id
                ORDER BY heure ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ─── ACTIVER / DÉSACTIVER UN RAPPEL ─────────────────────────────
    public function toggleActif($id, $actif) {
        $sql = "UPDATE " . $this->table . " SET
                actif = :actif
                WHERE id      = :id
                AND   user_id = :user_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':actif',   $actif);
        $stmt->bindParam(':id',      $id);
        $stmt->bindParam(':user_id', $this->user_id);

        return $stmt->execute();
    }

    // ─── SUPPRIMER UN RAPPEL ─────────────────────────────────────────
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