<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(($title ?? 'CESI Stages') . ' – JobHub CESI', ENT_QUOTES) ?></title>
    <meta name="description" content="<?= htmlspecialchars($description ?? 'Plateforme de gestion de stages pour les étudiants du CESI.', ENT_QUOTES) ?>">
    <link rel="canonical" href="https://<?= htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'localhost', ENT_QUOTES) . htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/', ENT_QUOTES) ?>">
    <link rel="stylesheet" href="/cesi-stages/public/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <header class="navbar" id="main-navbar">
        <div class="container nav-container">
            <a href="/cesi-stages/public/" class="brand">JobHub CESI</a>
            <button class="burger-menu" id="burger-menu" aria-label="Ouvrir le menu de navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <nav class="nav-links" id="nav-links" role="navigation" aria-label="Navigation principale">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="/cesi-stages/public/offres">Offres</a>
                    <a href="/cesi-stages/public/entreprises">Entreprises</a>

                    <?php if (in_array($_SESSION['user_role'], [1, 2])): ?>
                        <a href="/cesi-stages/public/users">Utilisateurs</a>
                        <a href="/cesi-stages/public/candidatures">Candidatures</a>
                    <?php endif; ?>

                    <?php if ($_SESSION['user_role'] === 3): ?>
                        <a href="/cesi-stages/public/candidatures">Mes Candidatures</a>
                        <a href="/cesi-stages/public/wishlist">Wishlist ❤️</a>
                    <?php endif; ?>

                    <span class="nav-sep" aria-hidden="true"></span>
                    <a href="/cesi-stages/public/logout" class="btn btn-outline btn-sm">
                        <?= htmlspecialchars($_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom'], ENT_QUOTES) ?> &mdash; Déconnexion
                    </a>
                <?php else: ?>
                    <a href="/cesi-stages/public/login" class="btn btn-primary" style="margin-left:auto;">Connexion</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container main-content" id="main-content">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success" role="alert">
                ✓ <?= htmlspecialchars($_SESSION['success'], ENT_QUOTES) ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error" role="alert">
                ✕ <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES) ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="fade-in">
            <?= $content ?? '' ?>
        </div>
    </main>

    <footer class="footer">
        <div class="container footer-content">
            <div>
                <strong style="color:white;">JobHub CESI</strong>
                <p style="font-size:0.85rem;margin-top:0.25rem;">&copy; <?= date('Y') ?> Web4All. Tous droits réservés.</p>
            </div>
            <nav style="display:flex;gap:1.5rem;flex-wrap:wrap;">
                <a href="/cesi-stages/public/offres">Offres</a>
                <a href="/cesi-stages/public/entreprises">Entreprises</a>
                <a href="/cesi-stages/public/mentions-legales">Mentions légales</a>
            </nav>
        </div>
    </footer>

    <script src="/cesi-stages/public/assets/js/main.js"></script>
</body>
</html>
