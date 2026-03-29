<!-- src/Views/users/index.php -->
<div class="header-actions">
    <h1><?= $role == 2 ? 'Pilotes' : 'Étudiants' ?></h1>
    <div style="display:flex;gap:.5rem;align-items:center;flex-wrap:wrap;">
        <a href="?role=3" class="btn btn-sm <?= $role == 3 ? 'btn-primary' : 'btn-outline' ?>">🎓 Étudiants</a>
        <a href="?role=2" class="btn btn-sm <?= $role == 2 ? 'btn-primary' : 'btn-outline' ?>">🧑‍🏫 Pilotes</a>
        <?php if (($_SESSION['user_role'] ?? 0) === 1): ?>
            <a href="/cesi-stages/public/users/create" class="btn btn-primary btn-sm">+ Nouveau</a>
        <?php endif; ?>
    </div>
</div>

<!-- Search Form -->
<form method="GET" action="/cesi-stages/public/users" class="search-form" style="margin-bottom:1.5rem;">
    <input type="hidden" name="role" value="<?= (int)$role ?>">
    <input type="text" name="nom" placeholder="Nom…" value="<?= htmlspecialchars($filters['nom'] ?? '', ENT_QUOTES) ?>">
    <input type="text" name="prenom" placeholder="Prénom…" value="<?= htmlspecialchars($filters['prenom'] ?? '', ENT_QUOTES) ?>">
    <input type="email" name="email" placeholder="Email…" value="<?= htmlspecialchars($filters['email'] ?? '', ENT_QUOTES) ?>">
    <button type="submit" class="btn btn-primary">Rechercher</button>
    <?php $searchFilters = ['nom' => $filters['nom'] ?? '', 'prenom' => $filters['prenom'] ?? '', 'email' => $filters['email'] ?? '']; ?>
    <?php if (!empty(array_filter($searchFilters, fn($v) => $v !== ''))): ?>
        <a href="?role=<?= (int)$role ?>" class="btn btn-outline">Réinitialiser</a>
    <?php endif; ?>
</form>

<div class="table-responsive" style="border-radius:var(--radius-md);overflow:hidden;box-shadow:var(--shadow-soft);">
    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Promotion</th>
                <?php if (($_SESSION['user_role'] ?? 0) === 1): ?>
                    <th style="text-align:right;">Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $user): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($user['nom'], ENT_QUOTES) ?></strong></td>
                    <td><?= htmlspecialchars($user['prenom'], ENT_QUOTES) ?></td>
                    <td>
                        <a href="mailto:<?= htmlspecialchars($user['email'], ENT_QUOTES) ?>" style="font-size:.9rem;">
                            <?= htmlspecialchars($user['email'], ENT_QUOTES) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($user['promo_nom'] ?? '—', ENT_QUOTES) ?></td>
                    <?php if (($_SESSION['user_role'] ?? 0) === 1): ?>
                        <td style="text-align:right;">
                            <div class="admin-actions" style="justify-content:flex-end;">
                                <a href="/cesi-stages/public/users/<?= (int)$user['id'] ?>/edit" class="btn btn-edit btn-sm" title="Modifier">✏️</a>
                                <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                <form method="POST" action="/cesi-stages/public/users/<?= (int)$user['id'] ?>/delete" style="margin:0;" data-confirm="Supprimer cet utilisateur ?">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                    <button type="submit" class="btn btn-delete btn-sm" title="Supprimer">🗑️</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="5" style="text-align:center;padding:2rem;color:var(--text-muted);">
                        Aucun utilisateur trouvé.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?role=<?= $role ?>&page=<?= $i ?>" class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
</div>
<?php endif; ?>
