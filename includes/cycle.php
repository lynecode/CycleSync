<?php

class Cycle {

    private $conn;
    private $table = 'cycles';

    public $user_id;
    public $date_debut;
    public $date_fin;
    public $intensite;
    public $notes;

    public function __construct($db) {
        $this->conn = $db;
    }

    // ─── ENREGISTRER UN NOUVEAU CYCLE ───────────────────────────────
    public function enregistrer() {
        $sql = "INSERT INTO " . $this->table . "
                (user_id, date_debut, intensite, notes)
                VALUES (:user_id, :date_debut, :intensite, :notes)";

        $stmt = $this->conn->prepare($sql);

        $this->notes     = htmlspecialchars(strip_tags($this->notes));
        $this->intensite = htmlspecialchars(strip_tags($this->intensite));

        $stmt->bindParam(':user_id',    $this->user_id);
        $stmt->bindParam(':date_debut', $this->date_debut);
        $stmt->bindParam(':intensite',  $this->intensite);
        $stmt->bindParam(':notes',      $this->notes);

        return $stmt->execute();
    }

    // ─── RÉCUPÉRER TOUS LES CYCLES DE L'UTILISATEUR ─────────────────
    public function getTousCycles() {
        $sql = "SELECT * FROM " . $this->table . "
                WHERE user_id = :user_id
                ORDER BY date_debut DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ─── RÉCUPÉRER LE DERNIER CYCLE ─────────────────────────────────
    public function getDernierCycle() {
        $sql = "SELECT * FROM " . $this->table . "
                WHERE user_id = :user_id
                ORDER BY date_debut DESC
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();

        return $stmt->rowCount() > 0 ? $stmt->fetch() : null;
    }

    // ─── CALCULER LA DURÉE MOYENNE DU CYCLE ─────────────────────────
    public function getDureeMoyenne() {
        $sql = "SELECT date_debut FROM " . $this->table . "
                WHERE user_id = :user_id
                ORDER BY date_debut ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();

        $dates = $stmt->fetchAll();

        if (count($dates) < 2) {
            return 28; // Durée par défaut
        }

        $totalJours = 0;
        $nbIntervalles = 0;

        for ($i = 1; $i < count($dates); $i++) {
            $debut     = new DateTime($dates[$i - 1]['date_debut']);
            $suivant   = new DateTime($dates[$i]['date_debut']);
            $intervalle = $debut->diff($suivant)->days;
            $totalJours += $intervalle;
            $nbIntervalles++;
        }

        return round($totalJours / $nbIntervalles);
    }

    // ─── CALCULER LA DATE DE LA PROCHAINE PÉRIODE ───────────────────
    public function getProchaineDate() {
        $dernierCycle = $this->getDernierCycle();

        if (!$dernierCycle) return null;

        $dureeMoyenne  = $this->getDureeMoyenne();
        $dernierDebut  = new DateTime($dernierCycle['date_debut']);
        $dernierDebut->modify('+' . $dureeMoyenne . ' days');

        return $dernierDebut->format('Y-m-d');
    }

    // ─── CALCULER LES JOURS RESTANTS AVANT LA PROCHAINE PÉRIODE ────
    public function getJoursRestants() {
        $prochaineDate = $this->getProchaineDate();

        if (!$prochaineDate) return null;

        $aujourd_hui   = new DateTime();
        $prochaine     = new DateTime($prochaineDate);
        $diff          = $aujourd_hui->diff($prochaine);

        return $diff->invert ? 0 : $diff->days;
    }

    // ─── CALCULER LA DATE D'OVULATION ───────────────────────────────
    public function getDateOvulation() {
        $prochaineDate = $this->getProchaineDate();

        if (!$prochaineDate) return null;

        $dureeMoyenne  = $this->getDureeMoyenne();
        $dernierCycle  = $this->getDernierCycle();
        $dernierDebut  = new DateTime($dernierCycle['date_debut']);
        $dernierDebut->modify('+' . ($dureeMoyenne - 14) . ' days');

        return $dernierDebut->format('Y-m-d');
    }

    // ─── DÉTERMINER LA PHASE ACTUELLE DU CYCLE ──────────────────────
    public function getPhaseActuelle() {
        $dernierCycle = $this->getDernierCycle();

        if (!$dernierCycle) return null;

        $aujourd_hui  = new DateTime();
        $dernierDebut = new DateTime($dernierCycle['date_debut']);
        $jourCycle    = $dernierDebut->diff($aujourd_hui)->days + 1;
        $dureeMoyenne = $this->getDureeMoyenne();

        if ($jourCycle <= 5) {
            return '🩸 Menstruation';
        } elseif ($jourCycle <= 13) {
            return '🌱 Phase Folliculaire';
        } elseif ($jourCycle <= 16) {
            return '🌟 Ovulation';
        } elseif ($jourCycle <= $dureeMoyenne) {
            return '🌙 Phase Lutéale';
        } else {
            return '🔄 Nouveau cycle attendu';
        }
    }

    // ─── FENÊTRE DE FERTILITÉ ───────────────────────────────────────
    public function getFenetresFertilite() {
        $dateOvulation = $this->getDateOvulation();

        if (!$dateOvulation) return null;

        $ovulation = new DateTime($dateOvulation);

        $debut = clone $ovulation;
        $debut->modify('-5 days');

        $fin = clone $ovulation;
        $fin->modify('+1 day');

        return [
            'debut'     => $debut->format('Y-m-d'),
            'ovulation' => $dateOvulation,
            'fin'       => $fin->format('Y-m-d'),
        ];
    }

    // ─── SUPPRIMER UN CYCLE ──────────────────────────────────────────
    public function supprimer($id) {
        $sql = "DELETE FROM " . $this->table . "
                WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id',      $id);
        $stmt->bindParam(':user_id', $this->user_id);

        return $stmt->execute();
    }
}
?>