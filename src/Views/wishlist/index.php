<!-- src/Views/wishlist/index.php -->
<div class="header-actions">
    <h1>Ma Wishlist ❤️</h1>
    <?php if (!empty($wishlist)): ?>
        <span class="note" style="padding:.4rem 1rem;font-size:.9rem;"><?= count($wishlist) ?> offre(s) sauvegardée(s)</span>
    <?php endif; ?>
</div>

<div class="grid list-grid">
    <?php foreach($wishlist as $item): ?>
        <div class="card">
            <div class="card-body">
                <h3 class="card-title"><?= htmlspecialchars($item['titre'], ENT_QUOTES) ?></h3>
                <p class="company-name">
                    🏢 <?= htmlspecialchars($item['entreprise_nom'], ENT_QUOTES) ?>
                    &bull; <?= htmlspecialchars($item['entreprise_ville'], ENT_QUOTES) ?>
                </p>
                <?php if (!empty($item['remuneration'])): ?>
                    <div class="tags">
                        <span class="tag">⏱ <?= (int)$item['duree'] ?> sem.</span>
                        <span class="tag">💰 <?= number_format((float)$item['remuneration'], 0, ',', ' ') ?> €</span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-actions flex-row">
                <a href="/cesi-stages/public/offres/<?= (int)$item['offre_id'] ?>" class="btn btn-primary btn-sm flex-grow">Voir l'offre</a>
                <form method="POST" action="/cesi-stages/public/wishlist/<?= (int)$item['offre_id'] ?>/toggle" style="margin:0;">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <button type="submit" class="btn btn-icon btn-delete" title="Retirer de la wishlist">❌</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($wishlist)): ?>
        <div class="empty-state" style="grid-column:1/-1;">
            <span class="empty-icon">❤️</span>
            <p>Votre wishlist est vide. Ajoutez des offres en cliquant sur le cœur !</p>
            <a href="/cesi-stages/public/offres" class="btn btn-primary">Parcourir les offres</a>
        </div>
    <?php endif; ?>
</div>
