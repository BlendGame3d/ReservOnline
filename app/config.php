<?php
/**
 * CONFIG.PHP - Configuration globale de l'application
 */

// Configuration de la base de données
// DB_TYPE: 'sqlite' or 'mysql'
define('DB_TYPE', 'mysql');

define('DB_PATH', __DIR__ . '/../database/reserv_online.db');

// MySQL / MariaDB settings (used when DB_TYPE == 'mysql')
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'reserv_online');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configuration de l'application
define('APP_NAME', 'Reserv Online');
define('APP_URL', 'http://localhost/reserv-online');
define('UPLOAD_PATH', __DIR__ . '/../uploads');
define('UPLOAD_URL', APP_URL . '/uploads');

// Configuration de sécurité
define('SESSION_TIMEOUT', 3600); // 1 heure
define('HASH_ALGO', 'bcrypt');

// Configuration de pagination
define('ITEMS_PER_PAGE', 12);

// Configuration d'email (pour simulations)
define('ADMIN_EMAIL', 'admin@reserv-online.com');

// Fuseau horaire
date_default_timezone_set('Europe/Paris');

// Activation du rapport d'erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Démarrage de la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion des fichiers de base
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Helper.php';