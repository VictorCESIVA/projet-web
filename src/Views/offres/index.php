<!-- src/Views/offres/index.php -->

<!-- Stats Carousel -->
<?php if (!empty($stats)): ?>
<div class="stats-carousel-wrap">
    <p style="text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);font-size:.8rem;font-weight:600;margin-bottom:1rem;">Tableau de bord</p>
    <div class="stats-carousel">
        <div class="stat-card">
            <span class="stat-icon">📋</span>
            <span class="stat-value"><?= $stats['total'] ?></span>
            <span class="stat-label">Offres disponibles</span>
        </div>
        <div class="stat-card">
            <span class="stat-icon">📨</span>
            <span class="stat-value"><?= $stats['avg_candidatures'] ?></span>
            <span class="stat-label">Candidatures / offre</span>
        </div>
        <?php if (!empty($stats['duree_dist'][0])): ?>
        <div class="stat-card">
            <span class="stat-icon">⏱</span>
            <span class="stat-value"><?= (int)$stats['duree_dist'][0]['duree'] ?> sem.</span>
            <span class="stat-label">Durée la plus fréquente</span>
        </div>
        <?php endif; ?>
        <?php if (!empty($stats['top_wishlist'][0])): ?>
        <div class="stat-card" style="grid-column:span 1;">
            <span class="stat-icon">❤️</span>
            <span class="stat-value"><?= (int)$stats['top_wishlist'][0]['nb'] ?></span>
            <span class="stat-label" title="<?= htmlspecialchars($stats['top_wishlist'][0]['titre'], ENT_QUOTES) ?>">
                Top wishlist
            </span>
        </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($stats['top_wishlist'])): ?>
    <div class="top-wishlist">
        <h3>🏆 Top offres les plus souhaitées</h3>
        <?php foreach ($stats['top_wishlist'] as $item): ?>
            <div class="top-wishlist-item">
                <span><?= htmlspecialchars($item['titre'], ENT_QUOTES) ?></span>
                <span class="wishlist-count">❤️ <?= (int)$item['nb'] ?></span>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Header with search and actions -->
<div class="header-actions">
    <h1>Offres de Stage</h1>
    <?php if (in_array($_SESSION['user_role'] ?? 0, [1, 2])): ?>
        <a href="/cesi-stages/public/offres/create" class="btn btn-primary btn-sm">+ Nouvelle offre</a>
    <?php endif; ?>
</div>

<!-- Search Form -->
<form method="GET" action="/cesi-stages/public/offres" class="search-form" style="margin-bottom:2rem;" data-validate>
    <input type="text" name="titre" placeholder="Titre du poste…" value="<?= htmlspecialchars($filters['titre'] ?? '', ENT_QUOTES) ?>">
    <input type="text" name="entreprise" placeholder="Entreprise…" value="<?= htmlspecialchars($filters['entreprise'] ?? '', ENT_QUOTES) ?>">
    <input type="text" name="competence" placeholder="Compétence (PHP, React…)" value="<?= htmlspecialchars($filters['competence'] ?? '', ENT_QUOTES) ?>">
    <input type="number" name="remuneration_min" placeholder="Rémun. min (€)" min="0" style="max-width:140px;" value="<?= htmlspecialchars($filters['remuneration_min'] ?? '', ENT_QUOTES) ?>">
    <input type="number" name="remuneration_max" placeholder="Rémun. max (€)" min="0" style="max-width:140px;" value="<?= htmlspecialchars($filters['remuneration_max'] ?? '', ENT_QUOTES) ?>">
    <button type="submit" class="btn btn-primary">Rechercher</button>
    <?php if (!empty(array_filter($filters ?? [], fn($v) => $v !== ''))): ?>
        <a href="/cesi-stages/public/offres" class="btn btn-outline">Réinitialiser</a>
    <?php endif; ?>
</form>

<!-- Results Count -->
<?php if (!empty(array_filter($filters ?? [], fn($v) => $v !== ''))): ?>
    <p class="meta" style="margin-bottom:1rem;">
        Résultats de recherche — <strong><?= count($offres) ?></strong> offre(s) trouvée(s)
    </p>
<?php endif; ?>

<!-- Offers Grid -->
<div class="grid list-grid">
    <?php foreach($offres as $offre): ?>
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
                        <span class="tag">💰 <?= number_format((float)$offre['remuneration'], 0, ',', ' ') ?> €/mois</span>
                    <?php endif; ?>
                    <?php if ($offre['date_debut']): ?>
                        <span class="tag">📅 <?= date('d/m/Y', strtotime($offre['date_debut'])) ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-actions flex-row">
                <a href="/cesi-stages/public/offres/<?= (int)$offre['id'] ?>" class="btn btn-primary btn-sm flex-grow">Voir l'offre</a>
                <?php if (($_SESSION['user_role'] ?? 0) === 3): ?>
                    <form method="POST" action="/cesi-stages/public/wishlist/<?= (int)$offre['id'] ?>/toggle" style="margin:0;">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <?php $inWishlist = in_array($offre['id'], $wishlistOffres ?? []); ?>
                        <button type="submit" class="btn btn-icon" title="<?= $inWishlist ? 'Retirer de la wishlist' : 'Ajouter à la wishlist' ?>">
                            <?= $inWishlist ? '❤️' : '🤍' ?>
                        </button>
                    </form>
                <?php endif; ?>
                <?php if (in_array($_SESSION['user_role'] ?? 0, [1, 2])): ?>
                    <div class="admin-actions">
                        <a href="/cesi-stages/public/offres/<?= (int)$offre['id'] ?>/edit" class="btn btn-edit btn-sm btn-icon" title="Modifier">✏️</a>
                        <form method="POST" action="/cesi-stages/public/offres/<?= (int)$offre['id'] ?>/delete" style="margin:0;" data-confirm="Supprimer cette offre ?">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            <button type="submit" class="btn btn-delete btn-sm btn-icon" title="Supprimer">🗑️</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($offres)): ?>
        <div class="empty-state" style="grid-column:1/-1;">
            <span class="empty-icon">🔍</span>
            <p>Aucune offre ne correspond à votre recherche.</p>
            <a href="/cesi-stages/public/offres" class="btn btn-outline">Voir toutes les offres</a>
        </div>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php
    $queryParams = array_filter($filters ?? [], fn($v) => $v !== '');
    $queryStr    = $queryParams ? '&' . http_build_query($queryParams) : '';
    ?>
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?><?= $queryStr ?>" class="page-link">‹</a>
    <?php endif; ?>
    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
        <a href="?page=<?= $i ?><?= $queryStr ?>" class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?><?= $queryStr ?>" class="page-link">›</a>
    <?php endif; ?>
</div>
<?php endif; ?>
