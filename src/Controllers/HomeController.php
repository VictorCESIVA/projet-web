<?php
namespace App\Controllers;

use App\Models\Offre;

class HomeController extends Controller {
    public function index() {
        $offreModel   = new Offre();
        $recentOffres = $offreModel->getAll(6, 0);
        $stats        = $offreModel->getStats();

        // Count entreprises
        $totalEntreprises = (new \App\Models\Entreprise())->count();

        $this->render('home/index', [
            'recentOffres'     => $recentOffres,
            'stats'            => $stats,
            'totalEntreprises' => $totalEntreprises,
            'title'            => 'Accueil',
            'description'      => 'JobHub CESI — La plateforme de stages des étudiants CESI. Trouvez votre stage, postulez et gérez vos candidatures.',
        ]);
    }

    public function mentionsLegales() {
        $this->render('home/mentions', [
            'title'       => 'Mentions Légales',
            'description' => 'Mentions légales de JobHub CESI — Informations sur l\'éditeur, l\'hébergement et la politique des données.',
        ]);
    }
}
