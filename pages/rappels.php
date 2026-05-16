<?php
require_once '../includes/header.php';
require_once '../includes/Rappel.php';

$database = new Database();
$db       = $database->getConnexion();

$rappel          = new Rappel($db);
$rappel->user_id = $utilisateur['id'];

$erreurs = [];
$succes  = '';

// ─── SUPPRESSION ────────────────────────────────────────────────────
if (isset($_GET['supprimer'])) {
    $id = (int) $_GET['supprimer'];
    if ($rappel->supprimer($id)) {
        $succes = "Rappel supprimé avec succès.";
    } else {
        $erreurs[] = "Erreur lors de la suppression.";
    }
}

// ─── TOGGLE ACTIF / INACTIF ─────────────────────────────────────────
if (isset($_GET['toggle'])) {
    $id    = (int) $_GET['toggle'];
    $actif = (int) $_GET['actif'];
    $rappel->toggleActif($id, $actif ? 0 : 1);
    header('Location: rappels.php');
    exit;
}

// ─── ENREGISTREMENT ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $type_rappel  = trim($_POST['type_rappel']  ?? '');
    $titre        = trim($_POST['titre']        ?? '');
    $heure        = trim($_POST['heure']        ?? '');
    $jours        = $_POST['jours_semaine']     ?? [];

    if (empty($type_rappel)) $erreurs[] = "Le type de rappel est obligatoire.";
    if (empty($titre))       $erreurs[] = "Le titre est obligatoire.";
    if (empty($heure))       $erreurs[] = "L'heure est obligatoire.";

    if (empty($erreurs)) {
        $rappel->type_rappel   = $type_rappel;
        $rappel->titre         = $titre;
        $rappel->heure         = $heure;
        $rappel->jours_semaine = implode(',', $jours);
        $rappel->actif         = 1;

        if ($rappel->enregistrer()) {
            $succes = "Rappel créé avec succès !";
        } else {
            $erreurs[] = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}

// ─── DONNÉES À AFFICHER ──────────────────────────────────────────────
$tousRappels = $rappel->getTousRappels();

$joursLabels = [
    'lun' => 'Lundi',
    'mar' => 'Mardi',
    'mer' => 'Mercredi',
    'jeu' => 'Jeudi',
    'ven' => 'Vendredi',
    'sam' => 'Samedi',
    'dim' => 'Dimanche',
];

$typeLabels = [
    'medicament'  => '💊 Médicament',
    'pilule'      => '🔵 Pilule',
    'rdv_medical' => '🏥 RDV Médical',
    'autre'       => '🔔 Autre',
];
?>

<div class="page-rappels">

    <h1>🔔 Mes Rappels</h1>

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

    <div class="rappels-grid">

        <!-- ── Formulaire ── -->
        <section class="card-section">
            <h2>➕ Créer un rappel</h2>

            <form action="rappels.php" method="post" novalidate>

                <div class="form-group">
                    <label for="type_rappel">Type :</label>
                    <select id="type_rappel" name="type_rappel" required>
                        <option value="">-- Choisir --</option>
                        <option value="medicament">💊 Médicament</option>
                        <option value="pilule">🔵 Pilule</option>
                        <option value="rdv_medical">🏥 RDV Médical</option>
                        <option value="autre">🔔 Autre</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="titre">Titre :</label>
                    <input id="titre" name="titre" type="text"
                           placeholder="Ex: Prendre ma pilule" required>
                </div>

                <div class="form-group">
                    <label for="heure">Heure :</label>
                    <input id="heure" name="heure" type="time" required>
                </div>

                <div class="form-group">
                    <label>Jours de la semaine :</label>
                    <div class="checkbox-group">
                        <?php foreach ($joursLabels as $val => $label): ?>
                        <label>
                            <input type="checkbox" name="jours_semaine[]" value="<?= $val ?>">
                            <?= $label ?>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <button type="submit" class="btn">Créer le rappel</button>

            </form>
        </section>

        <!-- ── Liste des rappels ── -->
        <section class="card-section">
            <h2>📋 Mes rappels actifs</h2>

            <?php if (empty($tousRappels)): ?>
                <p class="vide">Aucun rappel créé pour l'instant.</p>
            <?php else: ?>
                <div class="rappels-liste">
                    <?php foreach ($tousRappels as $r): ?>
                    <div class="rappel-item <?= $r['actif'] ? 'actif' : 'inactif' ?>">

                        <div class="rappel-info">
                            <span class="rappel-type">
                                <?= $typeLabels[$r['type_rappel']] ?? $r['type_rappel'] ?>
                            </span>
                            <span class="rappel-titre">
                                <?= htmlspecialchars($r['titre']) ?>
                            </span>
                            <span class="rappel-heure">
                                🕐 <?= $r['heure'] ?>
                            </span>
                            <?php if ($r['jours_semaine']): ?>
                            <span class="rappel-jours">
                                📆 <?php
                                    $jours = explode(',', $r['jours_semaine']);
                                    $labels = array_map(fn($j) => $joursLabels[$j] ?? $j, $jours);
                                    echo implode(', ', $labels);
                                ?>
                            </span>
                            <?php endif; ?>
                        </div>

                        <div class="rappel-actions">
                            <a href="rappels.php?toggle=<?= $r['id'] ?>&actif=<?= $r['actif'] ?>"
                               class="btn-toggle <?= $r['actif'] ? 'btn-desactiver' : 'btn-activer' ?>">
                               <?= $r['actif'] ? '⏸️ Désactiver' : '▶️ Activer' ?>
                            </a>
                            <a href="rappels.php?supprimer=<?= $r['id'] ?>"
                               class="btn-supprimer"
                               onclick="return confirm('Supprimer ce rappel ?')">
                               🗑️
                            </a>
                        </div>

                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </section>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>