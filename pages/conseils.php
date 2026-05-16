<?php
require_once '../includes/header.php';
require_once '../includes/Conseil.php';
require_once '../includes/Cycle.php';

$database = new Database();
$db       = $database->getConnexion();

// ─── DÉTERMINER LA PHASE ACTUELLE ───────────────────────────────────
$cycle          = new Cycle($db);
$cycle->user_id = $utilisateur['id'];
$phaseActuelle  = $cycle->getPhaseActuelle();

// Mapper la phase vers la valeur en BDD
$phaseMap = [
    '🩸 Menstruation'      => 'menstruation',
    '🌱 Phase Folliculaire' => 'folliculaire',
    '🌟 Ovulation'          => 'ovulation',
    '🌙 Phase Lutéale'      => 'luteale',
];

$phaseBDD = $phaseMap[$phaseActuelle] ?? null;

// ─── FILTRE PAR PHASE ────────────────────────────────────────────────
$phaseFiltre = $_GET['phase'] ?? $phaseBDD ?? 'menstruation';

$conseil  = new Conseil($db);
$conseils = $conseil->getParPhase($phaseFiltre);

// Grouper par catégorie
$conseilsGroupes = [];
foreach ($conseils as $c) {
    $conseilsGroupes[$c['categorie']][] = $c;
}

$phases = [
    'menstruation' => '🩸 Menstruation',
    'folliculaire' => '🌱 Folliculaire',
    'ovulation'    => '🌟 Ovulation',
    'luteale'      => '🌙 Lutéale',
];

$categories = [
    'alimentation' => '🥗 Alimentation',
    'sport'        => '🏃 Sport',
    'bien_etre'    => '🧘 Bien-être',
    'astuce'       => '💡 Astuce',
];
?>

<div class="page-conseils">

    <section class="page-hero conseils-hero">
        <div class="hero-copy">
            <p class="eyebrow">Conseils menstruels</p>
            <h1>Équipez votre cycle avec des rituels doux et puissants</h1>
            <p>Des recommandations ciblées et des routines bien-être pour vous accompagner à chaque phase du cycle.</p>
        </div>
        <div class="hero-card">
            <span class="hero-label">Phase analysée</span>
            <strong><?= htmlspecialchars($phaseActuelle ?? 'Phase inconnue') ?></strong>
            <p>Les conseils ci-dessous s’adaptent à votre énergie, votre confort et votre équilibre hormonal.</p>
        </div>
    </section>

    <div class="phase-banner">
        <div>
            <span class="phase-pill"><?= $phases[$phaseFiltre] ?? 'Phase ciblée' ?></span>
            <p>Parcourez des astuces, mouvements et repas pensés pour votre phase actuelle.</p>
        </div>
    </div>

    <div class="filtres-phases">
        <?php foreach ($phases as $val => $label): ?>
            <a href="conseils.php?phase=<?= $val ?>"
               class="filtre-btn <?= $phaseFiltre === $val ? 'actif' : '' ?>"
               aria-pressed="<?= $phaseFiltre === $val ? 'true' : 'false' ?>">
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($conseilsGroupes)): ?>
        <p class="vide">Aucun conseil disponible pour cette phase.</p>
    <?php else: ?>
        <div class="conseils-grid">
            <?php foreach ($conseilsGroupes as $categorie => $items):
                $label = $categories[$categorie] ?? ucfirst($categorie);
                $parts = explode(' ', $label, 2);
                $catIcon = $parts[0];
                $catName = $parts[1] ?? $parts[0];
            ?>
            <section class="card-section category-card">
                <div class="category-header">
                    <span class="category-icon"><?= htmlspecialchars($catIcon) ?></span>
                    <div>
                        <h2><?= htmlspecialchars($catName) ?></h2>
                        <p>Astuce pratique pour renforcer votre confort pendant la phase <?= htmlspecialchars($phaseFiltre) ?>.</p>
                    </div>
                </div>
                <div class="conseils-liste">
                    <?php foreach ($items as $item): ?>
                    <article class="conseil-item">
                        <h3><?= htmlspecialchars($item['titre']) ?></h3>
                        <p><?= htmlspecialchars($item['contenu']) ?></p>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?php require_once '../includes/footer.php'; ?>