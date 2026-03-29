<!-- src/Views/offres/show.php -->
<div class="offre-detail">
    <div class="header-actions">
        <div>
            <h1><?= htmlspecialchars($offre['titre'], ENT_QUOTES) ?></h1>
            <p class="company-name" style="font-size:1rem;margin-top:.25rem;">
                🏢 <a href="/cesi-stages/public/entreprises/<?= (int)$offre['entreprise_id'] ?>">
                    <?= htmlspecialchars($offre['entreprise_nom'], ENT_QUOTES) ?>
                </a>
                &bull; <?= htmlspecialchars($offre['entreprise_ville'], ENT_QUOTES) ?>
            </p>
        </div>
        <div style="display:flex;gap:.5rem;flex-wrap:wrap;align-items:center;">
            <?php if (in_array($_SESSION['user_role'] ?? 0, [1, 2])): ?>
                <a href="/cesi-stages/public/offres/<?= (int)$offre['id'] ?>/edit" class="btn btn-edit btn-sm">✏️ Modifier</a>
                <form method="POST" action="/cesi-stages/public/offres/<?= (int)$offre['id'] ?>/delete" style="margin:0;" data-confirm="Supprimer définitivement cette offre ?">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <button type="submit" class="btn btn-delete btn-sm">🗑️ Supprimer</button>
                </form>
            <?php endif; ?>
            <a href="/cesi-stages/public/offres" class="btn btn-outline btn-sm">← Retour</a>
        </div>
    </div>

    <div class="content-panel">
        <div class="params-grid">
            <div>
                <strong>Date de début</strong>
                <span>
                    <?= $offre['date_debut'] ? date('d/m/Y', strtotime($offre['date_debut'])) : 'Non précisée' ?>
                </span>
            </div>
            <div>
                <strong>Durée</strong>
                <span><?= (int)$offre['duree'] ?> semaine<?= $offre['duree'] > 1 ? 's' : '' ?></span>
            </div>
            <div>
                <strong>Rémunération</strong>
                <span><?= $offre['remuneration'] > 0 ? number_format((float)$offre['remuneration'], 0, ',', ' ') . ' €/mois' : 'Non précisée' ?></span>
            </div>
            <div>
                <strong>Contact entreprise</strong>
                <span>
                    <?php if ($offre['entreprise_email'] ?? ''): ?>
                        <a href="mailto:<?= htmlspecialchars($offre['entreprise_email'], ENT_QUOTES) ?>" style="font-size:.95rem;">
                            <?= htmlspecialchars($offre['entreprise_email'], ENT_QUOTES) ?>
                        </a>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </span>
            </div>
        </div>

        <h3 style="margin-top:1.5rem;">Description du poste</h3>
        <p style="color:var(--text-muted);line-height:1.8;"><?= nl2br(htmlspecialchars($offre['description'] ?? '', ENT_QUOTES)) ?></p>

        <h3 style="margin-top:1.5rem;">Compétences requises</h3>
        <div class="tags">
            <?php foreach($competences as $comp): ?>
                <span class="tag"><?= htmlspecialchars($comp['nom'], ENT_QUOTES) ?></span>
            <?php endforeach; ?>
            <?php if (empty($competences)): ?>
                <span style="color:var(--text-muted);font-size:.9rem;">Non spécifiées</span>
            <?php endif; ?>
        </div>
    </div>

    <?php if (($_SESSION['user_role'] ?? 0) === 3): ?>
        <div class="actions-panel content-panel">
            <?php if ($hasApplied): ?>
                <div class="alert alert-success">✓ Vous avez déjà postulé à cette offre.</div>
            <?php else: ?>
                <h3>Postuler à cette offre</h3>
                <div class="info-box">
                    📎 Déposez votre CV (obligatoire) et votre lettre de motivation au format PDF (max 5 MB).
                </div>
                <form method="POST" action="/cesi-stages/public/offres/<?= (int)$offre['id'] ?>/apply" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <div class="grid" style="grid-template-columns:1fr 1fr;gap:1rem;">
                        <div class="input-group">
                            <label for="cv">CV (PDF, max 5 MB) <span class="required-star">*</span></label>
                            <input type="file" id="cv" name="cv" accept=".pdf" required>
                            <span class="error-msg"></span>
                        </div>
                        <div class="input-group">
                            <label for="lm">Lettre de motivation (PDF, max 5 MB)</label>
                            <input type="file" id="lm" name="lm" accept=".pdf">
                            <span class="error-msg"></span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="margin-top:1.25rem;">Envoyer ma candidature</button>
                </form>
            <?php endif; ?>

            <form method="POST" action="/cesi-stages/public/wishlist/<?= (int)$offre['id'] ?>/toggle" style="margin-top:1.25rem;">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <button type="submit" class="btn btn-outline btn-block">
                    <?= $inWishlist ? '💔 Retirer de ma wishlist' : '❤️ Ajouter à ma wishlist' ?>
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>
