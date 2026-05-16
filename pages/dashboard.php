<?php
require_once '../includes/header.php';
?>

<main class="page-content">
    <section class="page-hero">
        <h2>Bienvenue, <?= htmlspecialchars($utilisateur['fullname']) ?></h2>
        <p>Suivez votre cycle, ajoutez vos symptômes et restez informée avec vos rappels.</p>
    </section>

    <section class="card-grid">
        <article class="card">
            <h3>Mon cycle</h3>
            <p>Visualisez les phases et symptômes de votre cycle pour mieux anticiper les prochains jours.</p>
        </article>
        <article class="card">
            <h3>Mes symptômes</h3>
            <p>Notez vos ressentis et observez les tendances de votre santé menstruelle.</p>
        </article>
        <article class="card">
            <h3>Rappels</h3>
            <p>Recevez des rappels utiles pour vos rendez-vous, pilules ou changements de cycle.</p>
        </article>
    </section>
</main>

<?php
require_once '../includes/footer.php';
?>