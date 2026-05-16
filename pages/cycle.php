<?php
require_once '../includes/header.php';
require_once '../includes/Cycle.php';

$database = new Database();
$db       = $database->getConnexion();

$cycle          = new Cycle($db);
$cycle->user_id = $utilisateur['id'];

$erreurs = [];
$succes  = '';

// ─── SUPPRESSION ────────────────────────────────────────────────────
if (isset($_GET['supprimer'])) {
    $id = (int) $_GET['supprimer'];
    if ($cycle->supprimer($id)) {
        $succes = "Cycle supprimé avec succès.";
    } else {
        $erreurs[] = "Erreur lors de la suppression.";
    }
}

// ─── ENREGISTREMENT ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_debut = trim($_POST['date_debut'] ?? '');
    $intensite  = trim($_POST['intensite']  ?? '');
    $notes      = trim($_POST['notes']      ?? '');

    if (empty($date_debut)) $erreurs[] = "La date de début est obligatoire.";
    if (empty($intensite))  $erreurs[] = "L'intensité est obligatoire.";

    if (empty($erreurs)) {
        $cycle->date_debut = $date_debut;
        $cycle->intensite  = $intensite;
        $cycle->notes      = $notes;

        if ($cycle->enregistrer()) {
            $succes = "Cycle enregistré avec succès !";
        } else {
            $erreurs[] = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}

// ─── DONNÉES À AFFICHER ──────────────────────────────────────────────
$tousCycles      = $cycle->getTousCycles();
$prochaineDate   = $cycle->getProchaineDate();
$dateOvulation   = $cycle->getDateOvulation();
$fenetresFertile = $cycle->getFenetresFertilite();
$dureeMoyenne    = $cycle->getDureeMoyenne();
?>

<div class="page-cycle">

    <h1>🩸 Mon Cycle</h1>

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

    <div class="cycle-grid">

        <!-- ── Formulaire ── -->
        <section class="card-section">
            <h2>Enregistrer mes règles</h2>

            <form action="cycle.php" method="post" novalidate>

                <div class="form-group">
                    <label for="date_debut">Date de début :</label>
                    <input id="date_debut" name="date_debut" type="date"
                           max="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label for="intensite">Intensité :</label>
                    <select id="intensite" name="intensite" required>
                        <option value="">-- Choisir --</option>
                        <option value="legere">🟡 Légère</option>
                        <option value="normale">🟠 Normale</option>
                        <option value="abondante">🔴 Abondante</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="notes">Notes (optionnel) :</label>
                    <textarea id="notes" name="notes" 
                              placeholder="Douleurs, remarques..."
                              rows="3"></textarea>
                </div>

                <button type="submit" class="btn">Enregistrer</button>

            </form>
        </section>

        <!-- ── Prédictions ── -->
        <section class="card-section">
            <h2>📊 Mes prédictions</h2>

            <div class="predictions">

                <div class="prediction-item">
                    <span class="prediction-label">Durée moyenne du cycle</span>
                    <span class="prediction-valeur"><?= $dureeMoyenne ?> jours</span>
                </div>

                <div class="prediction-item">
                    <span class="prediction-label">Prochaine période</span>
                    <span class="prediction-valeur">
                        <?= $prochaineDate 
                            ? date('d/m/Y', strtotime($prochaineDate)) 
                            : 'Enregistrez au moins 1 cycle' ?>
                    </span>
                </div>

                <div class="prediction-item">
                    <span class="prediction-label">Date d'ovulation estimée</span>
                    <span class="prediction-valeur">
                        <?= $dateOvulation 
                            ? date('d/m/Y', strtotime($dateOvulation)) 
                            : 'Non calculée' ?>
                    </span>
                </div>

                <?php if ($fenetresFertile): ?>
                <div class="prediction-item fertilite">
                    <span class="prediction-label">🌟 Fenêtre de fertilité</span>
                    <span class="prediction-valeur">
                        Du <?= date('d/m/Y', strtotime($fenetresFertile['debut'])) ?>
                        au <?= date('d/m/Y', strtotime($fenetresFertile['fin'])) ?>
                    </span>
                </div>
                <?php endif; ?>

            </div>
        </section>

    </div>

    <!-- ── Historique ── -->
    <section class="historique">
        <h2>📅 Historique de mes cycles</h2>

        <?php if (empty($tousCycles)): ?>
            <p class="vide">Aucun cycle enregistré pour l'instant.</p>
        <?php else: ?>
            <table class="tableau">
                <thead>
                    <tr>
                        <th>Date de début</th>
                        <th>Intensité</th>
                        <th>Notes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tousCycles as $c): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($c['date_debut'])) ?></td>
                        <td>
                            <?php
                                $badges = [
                                    'legere'   => '🟡 Légère',
                                    'normale'  => '🟠 Normale',
                                    'abondante'=> '🔴 Abondante',
                                ];
                                echo $badges[$c['intensite']] ?? $c['intensite'];
                            ?>
                        </td>
                        <td><?= htmlspecialchars($c['notes'] ?? '—') ?></td>
                        <td>
                            <a href="cycle.php?supprimer=<?= $c['id'] ?>"
                               class="btn-supprimer"
                               onclick="return confirm('Supprimer ce cycle ?')">
                               🗑️ Supprimer
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

</div>

<?php require_once '../includes/footer.php'; ?>