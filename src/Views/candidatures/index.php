<!-- src/Views/candidatures/index.php -->
<div class="header-actions">
    <h1>Mes Candidatures</h1>
    <span class="note" style="padding:.4rem 1rem;font-size:.9rem;"><?= count($candidatures) ?> candidature(s)</span>
</div>

<div class="grid list-grid">
    <?php foreach($candidatures as $c): ?>
        <div class="card">
            <div class="card-body">
                <h3 class="card-title"><?= htmlspecialchars($c['offre_titre'], ENT_QUOTES) ?></h3>
                <p class="company-name">🏢 <?= htmlspecialchars($c['entreprise_nom'], ENT_QUOTES) ?></p>
                <p class="meta">📅 Postulé le <?= date('d/m/Y', strtotime($c['date'])) ?></p>
                <div class="doc-links">
                    <?php if ($c['cv_path']): ?>
                        <a href="/cesi-stages/public/assets/uploads/<?= htmlspecialchars($c['cv_path'], ENT_QUOTES) ?>"
                           target="_blank" class="doc-link" title="Télécharger le CV">
                            📄 CV
                        </a>
                    <?php endif; ?>
                    <?php if ($c['lm_path']): ?>
                        <a href="/cesi-stages/public/assets/uploads/<?= htmlspecialchars($c['lm_path'], ENT_QUOTES) ?>"
                           target="_blank" class="doc-link" title="Télécharger la lettre de motivation">
                            📝 Lettre de motivation
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-actions">
                <a href="/cesi-stages/public/offres/<?= (int)$c['offre_id'] ?>" class="btn btn-outline btn-sm">Voir l'offre</a>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($candidatures)): ?>
        <div class="empty-state" style="grid-column:1/-1;">
            <span class="empty-icon">📨</span>
            <p>Vous n'avez soumis aucune candidature pour le moment.</p>
            <a href="/cesi-stages/public/offres" class="btn btn-primary">Parcourir les offres</a>
        </div>
    <?php endif; ?>
</div>
