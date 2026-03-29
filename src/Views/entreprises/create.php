<!-- src/Views/entreprises/create.php -->
<div class="header-actions">
    <h1>Nouvelle entreprise</h1>
    <a href="/cesi-stages/public/entreprises" class="btn btn-outline">← Retour</a>
</div>

<div class="content-panel">
    <form method="POST" action="/cesi-stages/public/entreprises/create" class="form-group" data-validate>
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <div class="input-group">
            <label for="nom">Nom de l'entreprise <span class="required-star">*</span></label>
            <input type="text" id="nom" name="nom" required placeholder="Ex : TechCorp"
                   value="<?= htmlspecialchars($_POST['nom'] ?? '', ENT_QUOTES) ?>">
            <span class="error-msg" id="nomError"></span>
        </div>

        <div class="input-group">
            <label for="ville">Ville <span class="required-star">*</span></label>
            <input type="text" id="ville" name="ville" required placeholder="Ex : Paris"
                   value="<?= htmlspecialchars($_POST['ville'] ?? '', ENT_QUOTES) ?>">
            <span class="error-msg" id="villeError"></span>
        </div>

        <div class="grid" style="grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="input-group">
                <label for="email">Email de contact</label>
                <input type="email" id="email" name="email" placeholder="contact@entreprise.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES) ?>">
            </div>
            <div class="input-group">
                <label for="telephone">Téléphone</label>
                <input type="tel" id="telephone" name="telephone" placeholder="01 23 45 67 89"
                       value="<?= htmlspecialchars($_POST['telephone'] ?? '', ENT_QUOTES) ?>">
            </div>
        </div>

        <div class="input-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" placeholder="Activités, domaine, culture d'entreprise…"><?= htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES) ?></textarea>
        </div>

        <div style="display:flex;gap:1rem;margin-top:.5rem;">
            <button type="submit" class="btn btn-primary">Créer l'entreprise</button>
            <a href="/cesi-stages/public/entreprises" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
