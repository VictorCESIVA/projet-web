<?php
$title = '404 - Page Introuvable';
ob_start();
?>
<div class="container text-center" style="padding: 100px 0;">
    <h1>404</h1>
    <h2>Oups ! Page introuvable</h2>
    <p>La page que vous recherchez n'existe pas ou a été déplacée.</p>
    <a href="/cesi-stages/public/" class="btn btn-primary" style="margin-top: 20px;">Retour à l'accueil</a>
</div>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>
