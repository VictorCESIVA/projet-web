<!-- src/Views/entreprises/edit.php -->
<div class="header-actions">
    <h1>Modifier l'entreprise</h1>
    <a href="/cesi-stages/public/entreprises/<?= (int)$entreprise['id'] ?>" class="btn btn-outline">← Retour</a>
</div>

<div class="content-panel">
    <form method="POST" action="/cesi-stages/public/entreprises/<?= (int)$entreprise['id'] ?>/edit" class="form-group" data-validate>
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <div class="input-group">
            <label for="nom">Nom de l'entreprise <span class="required-star">*</span></label>
            <input type="text" id="nom" name="nom" required
                   value="<?= htmlspecialchars($_POST['nom'] ?? $entreprise['nom'], ENT_QUOTES) ?>">
            <span class="error-msg" id="nomError"></span>
        </div>

        <div class="input-group">
            <label for="ville">Ville <span class="required-star">*</span></label>
            <input type="text" id="ville" name="ville" required
                   value="<?= htmlspecialchars($_POST['ville'] ?? $entreprise['ville'], ENT_QUOTES) ?>">
            <span class="error-msg" id="villeError"></span>
        </div>

        <div class="grid" style="grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="input-group">
                <label for="email">Email de contact</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? $entreprise['email'], ENT_QUOTES) ?>">
            </div>
            <div class="input-group">
                <label for="telephone">Téléphone</label>
                <input type="tel" id="telephone" name="telephone"
                       value="<?= htmlspecialchars($_POST['telephone'] ?? $entreprise['telephone'], ENT_QUOTES) ?>">
            </div>
        </div>

        <div class="input-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($_POST['description'] ?? $entreprise['description'], ENT_QUOTES) ?></textarea>
        </div>

        <div style="display:flex;gap:1rem;margin-top:.5rem;">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="/cesi-stages/public/entreprises/<?= (int)$entreprise['id'] ?>" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
