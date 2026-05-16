<?php
require_once '../includes/header.php';
require_once '../includes/Journal.php';

$database = new Database();
$db       = $database->getConnexion();

$journal          = new Journal($db);
$journal->user_id = $utilisateur['id'];

$erreurs = [];
$succes  = '';

// ─── SUPPRESSION ────────────────────────────────────────────────────
if (isset($_GET['supprimer'])) {
    $id = (int) $_GET['supprimer'];
    if ($journal->supprimer($id)) {
        $succes = "Entrée supprimée avec succès.";
    } else {
        $erreurs[] = "Erreur lors de la suppression.";
    }
}

// ─── ENREGISTREMENT ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $date_entree = trim($_POST['date_entree'] ?? '');
    $contenu     = trim($_POST['contenu']     ?? '');

    if (empty($date_entree)) $erreurs[] = "La date est obligatoire.";
    if (empty($contenu))     $erreurs[] = "Le contenu est obligatoire.";

    if (empty($erreurs)) {
        $journal->date_entree = $date_entree;
        $journal->contenu     = $contenu;

        if ($journal->enregistrer()) {
            $succes = "Entrée enregistrée avec succès !";
        } else {
            $erreurs[] = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}

// ─── DONNÉES À AFFICHER ──────────────────────────────────────────────
$toutesEntrees = $journal->getToutesEntrees();
$entreeAujourdhui = $journal->getParDate(date('Y-m-d'));
?>

<div class="page-journal">

    <h1>📝 Mon Journal</h1>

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

    <div class="journal-grid">

        <!-- ── Formulaire ── -->
        <section class="card-section">
            <h2>✍️ Écrire une entrée</h2>

            <form action="journal.php" method="post" novalidate>

                <div class="form-group">
                    <label for="date_entree">Date :</label>
                    <input id="date_entree" name="date_entree"
                           type="date" value="<?= date('Y-m-d') ?>"
                           max="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label for="contenu">Mon journal du jour :</label>
                    <textarea id="contenu" name="contenu" rows="10"
                              placeholder="Comment vous sentez-vous aujourd'hui ? Vos pensées, vos ressentis..."
                              required><?= htmlspecialchars($entreeAujourdhui['contenu'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn">
                    <?= $entreeAujourdhui ? 'Mettre à jour' : 'Enregistrer' ?>
                </button>

            </form>
        </section>

        <!-- ── Historique ── -->
        <section class="card-section">
            <h2>📚 Mes entrées précédentes</h2>

            <?php if (empty($toutesEntrees)): ?>
                <p class="vide">Aucune entrée dans votre journal pour l'instant.</p>
            <?php else: ?>
                <div class="entrees-liste">
                    <?php foreach ($toutesEntrees as $entree): ?>
                    <div class="entree-item">

                        <div class="entree-header">
                            <span class="entree-date">
                                📅 <?= date('d/m/Y', strtotime($entree['date_entree'])) ?>
                            </span>
                            <a href="journal.php?supprimer=<?= $entree['id'] ?>"
                               class="btn-supprimer"
                               onclick="return confirm('Supprimer cette entrée ?')">
                               🗑️
                            </a>
                        </div>

                        <div class="entree-contenu">
                            <?= nl2br(htmlspecialchars($entree['contenu'])) ?>
                        </div>

                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </section>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>