\# CESI Stages – Project Brief for AI Assistants



\## Contexte du projet

Application web de gestion de stages pour l'école CESI.

Développée par un groupe de 4 étudiants dans le cadre d'un bloc pédagogique.

L'application s'appelle \*\*Web4All\*\* (nom du prestataire fictif).



---



\## Environnement de développement

\- \*\*OS\*\* : Windows

\- \*\*Serveur local\*\* : XAMPP (Apache + MySQL + PHP 8+)

\- \*\*Racine web\*\* : `C:/xampp/htdocs/cesi-stages/`

\- \*\*URL locale\*\* : `http://localhost/cesi-stages/public/`

\- \*\*BDD\*\* : MySQL via phpMyAdmin, base nommée `cesi\_stages`

\- \*\*Credentials BDD\*\* : host=localhost, user=root, password=(vide)



---



\## Stack technique (STRICTEMENT OBLIGATOIRE)

| Couche | Technologie |

|---|---|

| Serveur | Apache (XAMPP) |

| Backend | PHP 8+ orienté objet |

| Frontend | HTML5 / CSS3 / JavaScript vanilla |

| Base de données | MySQL avec clés étrangères |

| Template engine | Twig ou moteur custom PHP |

| Tests | PHPUnit |

| CSS optionnel | Sass / LESS autorisé |

| JS optionnel | jQuery autorisé |



\### ❌ Interdit

\- Frameworks backend : Laravel, Symfony, CodeIgniter…

\- Frameworks frontend : React, Vue.js, Angular…

\- CMS : WordPress, Drupal, Joomla…

\- Bootstrap (CSS pur uniquement)



---



\## Architecture MVC obligatoire



```

cesi-stages/

├── public/

│   ├── index.php              ← Point d'entrée unique

│   ├── assets/

│   │   ├── css/style.css

│   │   ├── js/main.js

│   │   └── uploads/           ← CV et LM (PDF)

├── src/

│   ├── Controllers/

│   ├── Models/

│   ├── Views/

│   └── Router.php

├── config/

│   └── database.php

├── database/

│   └── schema.sql

├── tests/                     ← PHPUnit

├── .htaccess

├── sitemap.xml

└── robots.txt

```



---



\## Rôles utilisateurs



| Rôle | Droits |

|---|---|

| \*\*Administrateur\*\* | Accès total à toutes les fonctionnalités |

| \*\*Pilote de promotion\*\* | Gère ses étudiants, consulte leurs candidatures |

| \*\*Étudiant\*\* | Consulte offres, postule, gère sa wish-list |



---



\## Fonctionnalités (Spécifications Fonctionnelles)



\### 🔐 Authentification (SFx1)

\- Formulaire login / logout

\- Sessions PHP + cookies httpOnly

\- Mots de passe hashés avec `password\_hash()` (bcrypt)

\- Protection CSRF (token en session sur tous les formulaires POST)

\- Protection XSS (`htmlspecialchars()` sur tous les outputs)



\### 🏢 Entreprises (SFx2 à SFx6)

\- CRUD complet (Créer, Lire, Modifier, Supprimer)

\- Recherche multicritères : nom, ville, secteur

\- Fiche : nom, description, email, téléphone, nb stagiaires, moyenne évaluations

\- Évaluation d'une entreprise par les étudiants



\### 📋 Offres de stage (SFx7 à SFx11)

\- CRUD complet

\- Recherche multicritères : titre, compétences, entreprise, rémunération, date

\- Champs : titre, description, entreprise liée, compétences, rémunération, date début, durée

\- \*\*Carrousel statistiques\*\* :

&nbsp; - Répartition des offres par durée

&nbsp; - Top offres les plus ajoutées en wish-list

&nbsp; - Nombre total d'offres disponibles

&nbsp; - Moyenne du nombre de candidatures par offre



\### 👨‍🏫 Pilotes (SFx12 à SFx15)

\- CRUD complet (admin seulement)

\- Recherche par nom / prénom



\### 🎓 Étudiants (SFx16 à SFx19)

\- CRUD complet

\- Recherche par nom, prénom, email

\- Affichage de l'état de recherche de stage



\### 📨 Candidatures (SFx20 à SFx22)

\- Étudiant : postuler à une offre avec upload CV + Lettre de motivation (PDF, max 5 MB)

\- Étudiant : consulter ses candidatures + documents envoyés

\- Pilote : consulter les candidatures de ses étudiants avec CV/LM



\### ❤️ Wish-list (SFx23 à SFx25)

\- Ajouter une offre à sa wish-list

\- Retirer une offre de sa wish-list

\- Afficher les offres de sa wish-list



\### 🔧 Transversal

\- \*\*Pagination\*\* : 10 résultats par page sur toutes les listes

\- \*\*Validation formulaires\*\* : côté client (HTML5 + JS) ET côté serveur (PHP)

\- \*\*Mentions légales\*\* : page dédiée conforme RGPD



---



\## Base de données



\### Tables principales

```sql

users           (id, nom, prenom, email, password, role\_id, promo\_id)

roles           (id, nom)

promotions      (id, nom, pilote\_id)

entreprises     (id, nom, description, email, telephone, ville)

evaluations     (id, entreprise\_id, user\_id, note, commentaire)

offres          (id, entreprise\_id, titre, description, remuneration, date\_debut, duree, created\_at)

competences     (id, nom)

offres\_competences (offre\_id, competence\_id)

candidatures    (id, offre\_id, etudiant\_id, cv\_path, lm\_path, date\_candidature)

wishlists       (id, offre\_id, etudiant\_id)

```



\- Toutes les relations avec \*\*clés étrangères\*\* (`ON DELETE CASCADE`)

\- Données de test : 1 admin, 2 pilotes, 5 étudiants, 5 entreprises, 10 offres



---



\## Sécurité (STx11)

\- PDO + requêtes préparées → zéro injection SQL

\- `htmlspecialchars()` sur tous les outputs → anti-XSS

\- Token CSRF sur chaque formulaire POST

\- Upload fichiers : validation type MIME réel (`finfo`), taille max 5 MB, renommage avec `uniqid()`

\- Aucune donnée sensible en clair (ni cookie, ni BDD)

\- HTTPS en production



---



\## Responsive / Mobile First (STx10)

\- CSS Grid + Flexbox (pas de Bootstrap)

\- \*\*Menu burger\*\* JavaScript vanilla pour écrans < 768px

\- Breakpoints : 320px, 768px, 1024px, 1440px



---



\## SEO (STx12)

\- Balises `<title>` et `<meta description>` uniques par page

\- Balises `Hn` hiérarchisées, attributs `alt` sur toutes les images

\- URLs propres et lisibles (`/offres/stage-dev-paris`)

\- `sitemap.xml` et `robots.txt` présents

\- Temps de chargement < 3 secondes par page



---



\## Configuration Apache (.htaccess)

```apache

RewriteEngine On

RewriteBase /cesi-stages/public/

RewriteCond %{REQUEST\_FILENAME} !-f

RewriteCond %{REQUEST\_FILENAME} !-d

RewriteRule ^(.\*)$ index.php?url=$1 \[QSA,L]

```



---



\## Tests unitaires (STx14)

\- Framework : \*\*PHPUnit\*\*

\- Couvrir au minimum \*\*1 contrôleur complet\*\*

\- Tester : création, modification, suppression, validation des données



---



\## Instructions pour l'IA qui lit ce fichier

1\. Respecter \*\*strictement\*\* la stack technique (pas de framework)

2\. Toujours utiliser \*\*PDO + requêtes préparées\*\*

3\. Chaque view doit passer par le \*\*moteur de template\*\*

4\. Respecter l'architecture \*\*MVC\*\* (pas de logique métier dans les views)

5\. Chaque formulaire doit avoir un \*\*token CSRF\*\*

6\. Tous les outputs doivent être échappés avec \*\*htmlspecialchars()\*\*

7\. Le code doit respecter les conventions \*\*PSR-12\*\*

8\. Générer les fichiers dans l'ordre : schema.sql → config → Router → Models → Controllers → Views → CSS → JS → tests

