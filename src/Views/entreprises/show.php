<!-- src/Views/entreprises/show.php -->
<div class="entreprise-detail">
    <div class="header-actions">
        <div>
            <h1><?= htmlspecialchars($entreprise['nom'], ENT_QUOTES) ?></h1>
            <p class="meta" style="margin-top:.25rem;">📍 <?= htmlspecialchars($entreprise['ville'] ?? '', ENT_QUOTES) ?></p>
        </div>
        <div style="display:flex;gap:.5rem;flex-wrap:wrap;align-items:center;">
            <?php if (($_SESSION['user_role'] ?? 0) === 1): ?>
                <a href="/cesi-stages/public/entreprises/<?= (int)$entreprise['id'] ?>/edit" class="btn btn-edit btn-sm">✏️ Modifier</a>
                <form method="POST" action="/cesi-stages/public/entreprises/<?= (int)$entreprise['id'] ?>/delete" style="margin:0;" data-confirm="Supprimer cette entreprise et toutes ses offres/candidatures ?">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <button type="submit" class="btn btn-delete btn-sm">🗑️ Supprimer</button>
                </form>
            <?php endif; ?>
            <a href="/cesi-stages/public/entreprises" class="btn btn-outline btn-sm">← Retour</a>
        </div>
    </div>

    <div class="content-panel">
        <div class="params-grid">
            <div>
                <strong>Email</strong>
                <span>
                    <?php if ($entreprise['email'] ?? ''): ?>
                        <a href="mailto:<?= htmlspecialchars($entreprise['email'], ENT_QUOTES) ?>">
                            <?= htmlspecialchars($entreprise['email'], ENT_QUOTES) ?>
                        </a>
                    <?php else: ?>—<?php endif; ?>
                </span>
            </div>
            <div>
                <strong>Téléphone</strong>
                <span><?= htmlspecialchars($entreprise['telephone'] ?? '—', ENT_QUOTES) ?></span>
            </div>
        </div>

        <?php if ($entreprise['description'] ?? ''): ?>
            <h3 style="margin-top:1.5rem;">À propos</h3>
            <p style="color:var(--text-muted);line-height:1.8;"><?= nl2br(htmlspecialchars($entreprise['description'], ENT_QUOTES)) ?></p>
        <?php endif; ?>
    </div>

    <!-- Evaluations -->
    <div style="margin-bottom:1rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;">
        <h2>Évaluations (<?= count($evaluations) ?>)</h2>
        <?php if (!empty($evaluations)):
            $avgNote = array_sum(array_column($evaluations, 'note')) / count($evaluations); ?>
            <div class="note" style="font-size:1rem;padding:.4rem 1rem;">
                ⭐ Moyenne : <?= number_format($avgNote, 1) ?>/5
            </div>
        <?php endif; ?>
    </div>

    <div class="evaluations-list">
        <?php foreach($evaluations as $eval): ?>
            <div class="eval-card">
                <div class="eval-header">
                    <strong>👤 <?= htmlspecialchars($eval['prenom'] . ' ' . $eval['nom'], ENT_QUOTES) ?></strong>
                    <span class="note"><?= str_repeat('⭐', (int)$eval['note']) ?> <?= (int)$eval['note'] ?>/5</span>
                </div>
                <?php if ($eval['commentaire'] ?? ''): ?>
                    <p style="color:var(--text-muted);margin-top:.5rem;font-size:.95rem;">
                        "<?= nl2br(htmlspecialchars($eval['commentaire'], ENT_QUOTES)) ?>"
                    </p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <?php if (empty($evaluations)): ?>
            <div class="empty-state" style="padding:2rem;">
                <span class="empty-icon">💬</span>
                <p>Aucune évaluation pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if (($_SESSION['user_role'] ?? 0) === 3): ?>
        <div class="content-panel" style="margin-top:2rem;">
            <h3>Laisser une évaluation</h3>
            <form method="POST" action="/cesi-stages/public/entreprises/<?= (int)$entreprise['id'] ?>/evaluate">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="note" id="noteInput" value="0">

                <div class="input-group" style="margin-bottom:1rem;">
                    <label>Note</label>
                    <div class="star-rating" id="starRating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="star" data-value="<?= $i ?>">★</span>
                        <?php endfor; ?>
                    </div>
                    <span style="font-size:.85rem;color:var(--text-muted);">Cliquez sur une étoile pour noter</span>
                </div>

                <div class="input-group">
                    <label for="commentaire">Votre avis</label>
                    <textarea id="commentaire" name="commentaire" rows="3" required placeholder="Décrivez votre expérience…"></textarea>
                    <span class="error-msg"></span>
                </div>

                <button type="submit" class="btn btn-primary" style="margin-top:.75rem;">Publier l'évaluation</button>
            </form>
        </div>
    <?php endif; ?>
</div>
