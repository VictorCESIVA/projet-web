<!-- src/Views/users/edit.php -->
<div class="header-actions">
    <h1>Modifier l'utilisateur</h1>
    <a href="/cesi-stages/public/users?role=<?= (int)$user['role_id'] ?>" class="btn btn-outline">← Retour</a>
</div>

<div class="content-panel">
    <form method="POST" action="/cesi-stages/public/users/<?= (int)$user['id'] ?>/edit" class="form-group" data-validate>
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <div class="grid" style="grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="input-group">
                <label for="nom">Nom <span class="required-star">*</span></label>
                <input type="text" id="nom" name="nom" required
                       value="<?= htmlspecialchars($_POST['nom'] ?? $user['nom'], ENT_QUOTES) ?>">
                <span class="error-msg" id="nomError"></span>
            </div>
            <div class="input-group">
                <label for="prenom">Prénom <span class="required-star">*</span></label>
                <input type="text" id="prenom" name="prenom" required
                       value="<?= htmlspecialchars($_POST['prenom'] ?? $user['prenom'], ENT_QUOTES) ?>">
                <span class="error-msg" id="prenomError"></span>
            </div>
        </div>

        <div class="input-group">
            <label for="email">Email <span class="required-star">*</span></label>
            <input type="email" id="email" name="email" required
                   value="<?= htmlspecialchars($_POST['email'] ?? $user['email'], ENT_QUOTES) ?>">
            <span class="error-msg" id="emailError"></span>
        </div>

        <div class="input-group">
            <label for="password">Nouveau mot de passe <small style="font-weight:400;color:var(--text-muted);">(laisser vide pour ne pas changer)</small></label>
            <input type="password" id="password" name="password" minlength="6" placeholder="Minimum 6 caractères">
            <span class="error-msg"></span>
        </div>

        <div class="grid" style="grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="input-group">
                <label for="role_id">Rôle <span class="required-star">*</span></label>
                <select id="role_id" name="role_id" required>
                    <option value="3" <?= (($_POST['role_id'] ?? $user['role_id']) == 3) ? 'selected' : '' ?>>🎓 Étudiant</option>
                    <option value="2" <?= (($_POST['role_id'] ?? $user['role_id']) == 2) ? 'selected' : '' ?>>🧑‍🏫 Pilote</option>
                    <option value="1" <?= (($_POST['role_id'] ?? $user['role_id']) == 1) ? 'selected' : '' ?>>⚙️ Administrateur</option>
                </select>
            </div>
            <div class="input-group">
                <label for="promo_id">Promotion</label>
                <select id="promo_id" name="promo_id">
                    <option value="">— Aucune —</option>
                    <?php foreach ($promotions as $promo): ?>
                        <option value="<?= (int)$promo['id'] ?>" <?= (($_POST['promo_id'] ?? $user['promo_id']) == $promo['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($promo['nom'], ENT_QUOTES) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div style="display:flex;gap:1rem;margin-top:.5rem;">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="/cesi-stages/public/users?role=<?= (int)$user['role_id'] ?>" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
