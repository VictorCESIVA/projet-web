# CESI Stages - Web4All

Application web MVC de gestion de stages pour CESI.

## Stack technique

- PHP 8+
- Apache (XAMPP)
- MySQL/MariaDB
- HTML/CSS/JavaScript vanilla
- PHPUnit (tests)

## Prerequis

- Windows
- XAMPP installe et demarre (Apache + MySQL)
- PHP 8+ disponible dans XAMPP
- Composer (optionnel, utile pour PHPUnit)
- Git

## Installation locale

1. **Cloner ou copier le projet dans htdocs**
   - Dossier attendu: `C:/xampp/htdocs/cesi-stages`

2. **Demarrer les services XAMPP**
   - Apache
   - MySQL

3. **Creer la base de donnees**
   - Ouvrir phpMyAdmin: `http://localhost/phpmyadmin`
   - Creer une base nommee: `cesi_stages`
   - Importer le schema SQL: `database/schema.sql`

4. **Verifier la configuration BDD**
   - Fichier: `config/database.php`
   - Valeurs attendues en local XAMPP:
     - host: `localhost`
     - database: `cesi_stages`
     - user: `root`
     - password: vide

5. **Verifier la reecriture d'URL Apache**
   - Le fichier `.htaccess` est configure pour rediriger vers `public/index.php`
   - Verifier que `mod_rewrite` est actif dans Apache

6. **Acceder a l'application**
   - URL: `http://localhost/cesi-stages/public/`

## Structure du projet

```text
cesi-stages/
├── public/                 # Point d'entree web + assets
├── src/                    # MVC: Controllers, Models, Views, Router
├── config/                 # Configuration (BDD)
├── database/               # Schema SQL
├── tests/                  # Tests PHPUnit
├── .htaccess
├── robots.txt
├── sitemap.xml
└── phpunit.xml
```

## Lancer les tests

Depuis la racine du projet:

```bash
php vendor/bin/phpunit
```

Ou (selon votre installation):

```bash
phpunit
```

## Notes securite

Le projet applique les principes suivants:

- Requetes preparees PDO
- Protection XSS via echappement des sorties
- Tokens CSRF sur formulaires POST
- Hash des mots de passe via fonctions natives PHP

## Comptes et donnees de test

Le jeu de donnees est defini dans le schema SQL (ou scripts associes):

- 1 administrateur
- 2 pilotes
- 5 etudiants
- 5 entreprises
- 10 offres

## Auteur

Projet pedagogique CESI - equipe Web4All.
