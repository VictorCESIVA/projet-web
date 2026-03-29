<!-- src/Views/auth/login.php -->
<div class="auth-container">
    <div class="auth-box content-panel">
        <h1>Connexion</h1>
        <p>Connectez-vous à JobHub CESI</p>
        
        <form method="POST" action="/cesi-stages/public/login" class="form-group" id="loginForm" data-validate>
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <div class="input-group">
                <label for="email">Adresse Email</label>
                <input type="email" id="email" name="email" required placeholder="prenom.nom@viacesi.fr">
                <span class="error-msg" id="emailError"></span>
            </div>
            
            <div class="input-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
                <span class="error-msg" id="passwordError"></span>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
        </form>
    </div>
</div>
