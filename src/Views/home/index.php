<!-- src/Views/home/index.php -->
<div class="hero">
    <h1>Trouvez le stage<br>de vos rêves.</h1>
    <p>La plateforme exclusive des étudiants CESI pour propulser votre carrière professionnelle.</p>
    <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="/cesi-stages/public/login" class="btn btn-primary" style="font-size:1.1rem;padding:1rem 2rem;">Commencer maintenant →</a>
    <?php else: ?>
        <a href="/cesi-stages/public/offres" class="btn btn-primary" style="font-size:1.1rem;padding:1rem 2rem;">Parcourir les offres →</a>
    <?php endif; ?>

    <div class="hero-stats">
        <div class="hero-stat">
            <span class="num"><?= $stats['total'] ?? 0 ?></span>
            <span class="lbl">Offres disponibles</span>
        </div>
        <div class="hero-stat">
            <span class="num"><?= $totalEntreprises ?? 0 ?></span>
            <span class="lbl">Entreprises partenaires</span>
        </div>
        <div class="hero-stat">
            <span class="num"><?= $stats['avg_candidatures'] ?? 0 ?></span>
            <span class="lbl">Candidatures / offre</span>
        </div>
    </div>
</div>

<section class="recent-offers">
    <div class="section-header" style="display:flex;justify-content:space-between;align-items:baseline;flex-wrap:wrap;gap:1rem;">
        <div>
            <h2>Offres récentes</h2>
            <p style="color:var(--text-muted);font-size:0.95rem;margin-bottom:0;">Les dernières opportunités ajoutées sur la plateforme</p>
        </div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/cesi-stages/public/offres" class="btn btn-outline btn-sm">Voir toutes les offres →</a>
        <?php endif; ?>
    </div>

    <div class="grid cards-grid" style="margin-top:0;">
        <?php foreach($recentOffres as $offre): ?>
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($offre['titre'], ENT_QUOTES) ?></h3>
                    <p class="company-name">
                        🏢 <?= htmlspecialchars($offre['entreprise_nom'], ENT_QUOTES) ?>
                        &bull; <?= htmlspecialchars($offre['entreprise_ville'], ENT_QUOTES) ?>
                    </p>
                    <div class="tags">
                        <span class="tag">⏱ <?= (int)$offre['duree'] ?> sem.</span>
                        <?php if ($offre['remuneration'] > 0): ?>
                            <span class="tag">💰 <?= number_format((float)$offre['remuneration'], 0, ',', ' ') ?> €</span>
                        <?php endif; ?>
                    </div>
                    <p class="truncate" style="font-size:0.9rem;color:var(--text-muted);">
                        <?= htmlspecialchars($offre['description'], ENT_QUOTES) ?>
                    </p>
                </div>
                <div class="card-actions">
                    <a href="/cesi-stages/public/offres/<?= (int)$offre['id'] ?>" class="btn btn-primary btn-sm flex-grow">Voir l'offre</a>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($recentOffres)): ?>
            <div class="empty-state" style="grid-column:1/-1;">
                <span class="empty-icon">📋</span>
                <p>Aucune offre disponible pour le moment.</p>
                <?php if (isset($_SESSION['user_id']) && in_array($_SESSION['user_role'], [1,2])): ?>
                    <a href="/cesi-stages/public/offres/create" class="btn btn-primary">Créer la première offre</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
