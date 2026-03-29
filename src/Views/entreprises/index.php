<!-- src/Views/entreprises/index.php -->
<div class="header-actions">
    <h1>Entreprises Partenaires</h1>
    <?php if (($_SESSION['user_role'] ?? 0) === 1): ?>
        <a href="/cesi-stages/public/entreprises/create" class="btn btn-primary btn-sm">+ Nouvelle entreprise</a>
    <?php endif; ?>
</div>

<!-- Search Form -->
<form method="GET" action="/cesi-stages/public/entreprises" class="search-form" style="margin-bottom:2rem;">
    <input type="text" name="nom" placeholder="Nom de l'entreprise…" value="<?= htmlspecialchars($filters['nom'] ?? '', ENT_QUOTES) ?>">
    <input type="text" name="ville" placeholder="Ville…" value="<?= htmlspecialchars($filters['ville'] ?? '', ENT_QUOTES) ?>">
    <button type="submit" class="btn btn-primary">Rechercher</button>
    <?php if (!empty(array_filter($filters ?? [], fn($v) => $v !== ''))): ?>
        <a href="/cesi-stages/public/entreprises" class="btn btn-outline">Réinitialiser</a>
    <?php endif; ?>
</form>

<div class="grid list-grid">
    <?php foreach($entreprises as $entreprise): ?>
        <div class="card">
            <div class="card-body">
                <h3 class="card-title"><?= htmlspecialchars($entreprise['nom'], ENT_QUOTES) ?></h3>
                <p class="meta">📍 <?= htmlspecialchars($entreprise['ville'] ?? 'N/A', ENT_QUOTES) ?></p>
                <div class="stats">
                    <span title="Note moyenne">
                        <?php $note = (float)$entreprise['moyenne_notes']; ?>
                        <?= str_repeat('⭐', min(5, (int)round($note))) ?>
                        <?= number_format($note, 1) ?>/5
                    </span>
                    <span title="Nombre de stagiaires">👥 <?= (int)$entreprise['nb_candidats'] ?> candidature(s)</span>
                </div>
                <?php if ($entreprise['description']): ?>
                    <p class="truncate" style="font-size:.9rem;color:var(--text-muted);margin-top:.5rem;">
                        <?= htmlspecialchars($entreprise['description'], ENT_QUOTES) ?>
                    </p>
                <?php endif; ?>
            </div>
            <div class="card-actions flex-row">
                <a href="/cesi-stages/public/entreprises/<?= (int)$entreprise['id'] ?>" class="btn btn-outline btn-sm flex-grow">Voir la fiche</a>
                <?php if (($_SESSION['user_role'] ?? 0) === 1): ?>
                    <a href="/cesi-stages/public/entreprises/<?= (int)$entreprise['id'] ?>/edit" class="btn btn-edit btn-sm btn-icon" title="Modifier">✏️</a>
                    <form method="POST" action="/cesi-stages/public/entreprises/<?= (int)$entreprise['id'] ?>/delete" style="margin:0;" data-confirm="Supprimer cette entreprise et toutes ses données liées ?">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <button type="submit" class="btn btn-delete btn-sm btn-icon" title="Supprimer">🗑️</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($entreprises)): ?>
        <div class="empty-state" style="grid-column:1/-1;">
            <span class="empty-icon">🏢</span>
            <p>Aucune entreprise trouvée.</p>
            <?php if (($_SESSION['user_role'] ?? 0) === 1): ?>
                <a href="/cesi-stages/public/entreprises/create" class="btn btn-primary">Ajouter une entreprise</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php
    $queryParams = array_filter($filters ?? [], fn($v) => $v !== '');
    $queryStr    = $queryParams ? '&' . http_build_query($queryParams) : '';
    ?>
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?><?= $queryStr ?>" class="page-link">‹</a>
    <?php endif; ?>
    <?php for ($i = max(1, $page-2); $i <= min($totalPages, $page+2); $i++): ?>
        <a href="?page=<?= $i ?><?= $queryStr ?>" class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?><?= $queryStr ?>" class="page-link">›</a>
    <?php endif; ?>
</div>
<?php endif; ?>
