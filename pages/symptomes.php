<?php
require_once '../includes/header.php';
require_once '../includes/Symptome.php';

$database = new Database();
$db       = $database->getConnexion();

$symptome          = new Symptome($db);
$symptome->user_id = $utilisateur['id'];

$erreurs = [];
$succes  = '';

// ─── ENREGISTREMENT ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $date_symptome = trim($_POST['date_symptome'] ?? '');

    if (empty($date_symptome)) {
        $erreurs[] = "La date est obligatoire.";
    }

    if (empty($erreurs)) {
        $symptome->date_symptome = $date_symptome;
        $symptome->humeur        = $_POST['humeur']     ?? null;
        $symptome->energie       = $_POST['energie']    ?? null;
        $symptome->douleur       = $_POST['douleur']    ?? null;
        $symptome->sommeil       = $_POST['sommeil']    ?? null;
        $symptome->gonflement    = isset($_POST['gonflement']) ? 1 : 0;
        $symptome->maux_tete     = isset($_POST['maux_tete'])  ? 1 : 0;
        $symptome->acne          = isset($_POST['acne'])        ? 1 : 0;
        $symptome->notes         = $_POST['notes']      ?? '';

        if ($symptome->enregistrer()) {
            $succes = "Symptômes enregistrés avec succès !";
        } else {
            $erreurs[] = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}

// ─── DONNÉES À AFFICHER ──────────────────────────────────────────────
$derniersSeptJours = $symptome->getDerniersSeptJours();
$aujourdHui        = $symptome->getParDate(date('Y-m-d'));
?>

<div class="page-symptomes">

    <h1>📋 Mes Symptômes</h1>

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

    <div class="symptomes-grid">

        <!-- ── Formulaire ── -->
        <section class="card-section">
            <h2>Comment vous sentez-vous ?</h2>

            <form action="symptomes.php" method="post" novalidate>

                <div class="form-group">
                    <label for="date_symptome">Date :</label>
                    <input id="date_symptome" name="date_symptome" 
                           type="date" value="<?= date('Y-m-d') ?>"
                           max="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label for="humeur">😊 Humeur :</label>
                    <select id="humeur" name="humeur">
                        <option value="">-- Choisir --</option>
                        <option value="joyeuse"   <?= ($aujourdHui['humeur'] ?? '') === 'joyeuse'   ? 'selected' : '' ?>>😄 Joyeuse</option>
                        <option value="neutre"    <?= ($aujourdHui['humeur'] ?? '') === 'neutre'    ? 'selected' : '' ?>>😐 Neutre</option>
                        <option value="irritable" <?= ($aujourdHui['humeur'] ?? '') === 'irritable' ? 'selected' : '' ?>>😠 Irritable</option>
                        <option value="triste"    <?= ($aujourdHui['humeur'] ?? '') === 'triste'    ? 'selected' : '' ?>>😢 Triste</option>
                        <option value="anxieuse"  <?= ($aujourdHui['humeur'] ?? '') === 'anxieuse'  ? 'selected' : '' ?>>😰 Anxieuse</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="energie">⚡ Énergie :</label>
                    <select id="energie" name="energie">
                        <option value="">-- Choisir --</option>
                        <option value="elevee"   <?= ($aujourdHui['energie'] ?? '') === 'elevee'   ? 'selected' : '' ?>>🔋 Élevée</option>
                        <option value="normale"  <?= ($aujourdHui['energie'] ?? '') === 'normale'  ? 'selected' : '' ?>>🔋 Normale</option>
                        <option value="faible"   <?= ($aujourdHui['energie'] ?? '') === 'faible'   ? 'selected' : '' ?>>🪫 Faible</option>
                        <option value="epuisee"  <?= ($aujourdHui['energie'] ?? '') === 'epuisee'  ? 'selected' : '' ?>>😴 Épuisée</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="douleur">🌡️ Douleur :</label>
                    <select id="douleur" name="douleur">
                        <option value="">-- Choisir --</option>
                        <option value="aucune"   <?= ($aujourdHui['douleur'] ?? '') === 'aucune'   ? 'selected' : '' ?>>✅ Aucune</option>
                        <option value="legere"   <?= ($aujourdHui['douleur'] ?? '') === 'legere'   ? 'selected' : '' ?>>🟡 Légère</option>
                        <option value="moderee"  <?= ($aujourdHui['douleur'] ?? '') === 'moderee'  ? 'selected' : '' ?>>🟠 Modérée</option>
                        <option value="intense"  <?= ($aujourdHui['douleur'] ?? '') === 'intense'  ? 'selected' : '' ?>>🔴 Intense</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="sommeil">😴 Sommeil :</label>
                    <select id="sommeil" name="sommeil">
                        <option value="">-- Choisir --</option>
                        <option value="bon"    <?= ($aujourdHui['sommeil'] ?? '') === 'bon'    ? 'selected' : '' ?>>😴 Bon</option>
                        <option value="moyen"  <?= ($aujourdHui['sommeil'] ?? '') === 'moyen'  ? 'selected' : '' ?>>😶 Moyen</option>
                        <option value="mauvais"<?= ($aujourdHui['sommeil'] ?? '') === 'mauvais'? 'selected' : '' ?>>😫 Mauvais</option>
                    </select>
                </div>

                <div class="form-group checkboxes">
                    <label>Autres symptômes :</label>
                    <div class="checkbox-group">
                        <label>
                            <input type="checkbox" name="gonflement" 
                                   <?= ($aujourdHui['gonflement'] ?? 0) ? 'checked' : '' ?>>
                            🫧 Gonflement
                        </label>
                        <label>
                            <input type="checkbox" name="maux_tete"
                                   <?= ($aujourdHui['maux_tete'] ?? 0) ? 'checked' : '' ?>>
                            🤕 Maux de tête
                        </label>
                        <label>
                            <input type="checkbox" name="acne"
                                   <?= ($aujourdHui['acne'] ?? 0) ? 'checked' : '' ?>>
                            😣 Acné
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes">Notes :</label>
                    <textarea id="notes" name="notes" rows="3"
                              placeholder="Autres observations..."><?= htmlspecialchars($aujourdHui['notes'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn">Enregistrer</button>

            </form>
        </section>

        <!-- ── 7 derniers jours ── -->
        <section class="card-section">
            <h2>📆 Les 7 derniers jours</h2>

            <?php if (empty($derniersSeptJours)): ?>
                <p class="vide">Aucun symptôme enregistré cette semaine.</p>
            <?php else: ?>
                <?php foreach ($derniersSeptJours as $s): ?>
                <div class="symptome-item">
                    <div class="symptome-date">
                        📅 <?= date('d/m/Y', strtotime($s['date_symptome'])) ?>
                    </div>
                    <div class="symptome-details">
                        <?php if ($s['humeur'])    echo "<span>😊 " . ucfirst($s['humeur'])  . "</span>"; ?>
                        <?php if ($s['energie'])   echo "<span>⚡ " . ucfirst($s['energie']) . "</span>"; ?>
                        <?php if ($s['douleur'])   echo "<span>🌡️ " . ucfirst($s['douleur']) . "</span>"; ?>
                        <?php if ($s['sommeil'])   echo "<span>😴 " . ucfirst($s['sommeil']) . "</span>"; ?>
                        <?php if ($s['gonflement']) echo "<span>🫧 Gonflement</span>"; ?>
                        <?php if ($s['maux_tete'])  echo "<span>🤕 Maux de tête</span>"; ?>
                        <?php if ($s['acne'])        echo "<span>😣 Acné</span>"; ?>
                    </div>
                    <?php if ($s['notes']): ?>
                        <p class="symptome-notes">📝 <?= htmlspecialchars($s['notes']) ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </section>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>