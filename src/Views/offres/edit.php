<!-- src/Views/offres/edit.php -->
<div class="header-actions">
    <h1>Modifier l'offre</h1>
    <a href="/cesi-stages/public/offres/<?= (int)$offre['id'] ?>" class="btn btn-outline">← Retour</a>
</div>

<div class="content-panel">
    <form method="POST" action="/cesi-stages/public/offres/<?= (int)$offre['id'] ?>/edit" class="form-group" data-validate>
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <div class="input-group">
            <label for="titre">Titre du poste <span class="required-star">*</span></label>
            <input type="text" id="titre" name="titre" required
                   value="<?= htmlspecialchars($_POST['titre'] ?? $offre['titre'], ENT_QUOTES) ?>">
            <span class="error-msg" id="titreError"></span>
        </div>

        <div class="input-group">
            <label for="entreprise_id">Entreprise <span class="required-star">*</span></label>
            <select id="entreprise_id" name="entreprise_id" required>
                <option value="">— Sélectionner une entreprise —</option>
                <?php foreach ($entreprises as $e): ?>
                    <?php $selected = (($_POST['entreprise_id'] ?? $offre['entreprise_id']) == $e['id']) ? 'selected' : ''; ?>
                    <option value="<?= (int)$e['id'] ?>" <?= $selected ?>>
                        <?= htmlspecialchars($e['nom'] . ' (' . $e['ville'] . ')', ENT_QUOTES) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="input-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5"><?= htmlspecialchars($_POST['description'] ?? $offre['description'], ENT_QUOTES) ?></textarea>
        </div>

        <div class="grid" style="grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="input-group">
                <label for="remuneration">Rémunération (€/mois)</label>
                <input type="number" id="remuneration" name="remuneration" min="0" step="50"
                       value="<?= htmlspecialchars($_POST['remuneration'] ?? $offre['remuneration'], ENT_QUOTES) ?>">
            </div>
            <div class="input-group">
                <label for="duree">Durée (semaines) <span class="required-star">*</span></label>
                <input type="number" id="duree" name="duree" required min="1" max="104"
                       value="<?= htmlspecialchars($_POST['duree'] ?? $offre['duree'], ENT_QUOTES) ?>">
                <span class="error-msg" id="dureeError"></span>
            </div>
        </div>

        <div class="input-group">
            <label for="date_debut">Date de début</label>
            <input type="date" id="date_debut" name="date_debut"
                   value="<?= htmlspecialchars($_POST['date_debut'] ?? $offre['date_debut'], ENT_QUOTES) ?>">
        </div>

        <div class="input-group">
            <label>Compétences requises</label>
            <div class="checkbox-group">
                <?php foreach ($allCompetences as $c): ?>
                    <label>
                        <input type="checkbox" name="competences[]" value="<?= (int)$c['id'] ?>"
                            <?= in_array($c['id'], isset($_POST['competences']) ? $_POST['competences'] : $offreCompetences) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($c['nom'], ENT_QUOTES) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="display:flex;gap:1rem;margin-top:.5rem;">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="/cesi-stages/public/offres/<?= (int)$offre['id'] ?>" class="btn btn-outline">Annuler</a>
        </div>
    </form>
</div>
