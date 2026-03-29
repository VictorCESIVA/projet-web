<?php
namespace App\Models;

use PDO;
use PDOException;

abstract class Model {
    protected static ?PDO $db = null;

    public function __construct() {
        if (self::$db === null) {
            require_once __DIR__ . '/../../config/database.php';
            try {
                self::$db = new PDO(
                    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                    DB_USER,
                    DB_PASS,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } catch (PDOException $e) {
                die("Erreur de connexion à la base de données."); // Do not expose sensitive details in production
            }
        }
    }
    
    protected function db(): PDO {
        return self::$db;
    }
}
