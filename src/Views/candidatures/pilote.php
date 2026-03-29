<!-- src/Views/candidatures/pilote.php -->
<div class="header-actions">
    <h1><?= htmlspecialchars($title ?? 'Candidatures', ENT_QUOTES) ?></h1>
    <span class="note" style="padding:.4rem 1rem;font-size:.9rem;"><?= count($candidatures) ?> candidature(s)</span>
</div>

<?php if (empty($candidatures)): ?>
    <div class="empty-state">
        <span class="empty-icon">📨</span>
        <p>Aucune candidature trouvée.</p>
    </div>
<?php else: ?>
    <div class="candidature-table-panel">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Offre</th>
                        <th>Entreprise</th>
                        <th>Date</th>
                        <th>Documents</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidatures as $c): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($c['etudiant_prenom'] . ' ' . $c['etudiant_nom'], ENT_QUOTES) ?></strong>
                                <br><small style="color:var(--text-muted);"><?= htmlspecialchars($c['etudiant_email'], ENT_QUOTES) ?></small>
                            </td>
                            <td>
                                <a href="/cesi-stages/public/offres/<?= (int)$c['offre_id'] ?>">
                                    <?= htmlspecialchars($c['offre_titre'], ENT_QUOTES) ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($c['entreprise_nom'], ENT_QUOTES) ?></td>
                            <td style="white-space:nowrap;"><?= date('d/m/Y', strtotime($c['date'])) ?></td>
                            <td>
                                <div class="doc-links">
                                    <?php if ($c['cv_path']): ?>
                                        <a href="/cesi-stages/public/assets/uploads/<?= htmlspecialchars($c['cv_path'], ENT_QUOTES) ?>"
                                           target="_blank" class="doc-link">
                                            📄 CV
                                        </a>
                                    <?php else: ?>
                                        <span style="color:var(--text-muted);font-size:.8rem;">Pas de CV</span>
                                    <?php endif; ?>
                                    <?php if ($c['lm_path']): ?>
                                        <a href="/cesi-stages/public/assets/uploads/<?= htmlspecialchars($c['lm_path'], ENT_QUOTES) ?>"
                                           target="_blank" class="doc-link">
                                            📝 LM
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
