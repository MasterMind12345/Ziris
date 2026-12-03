<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'systeme_presence');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log('Connexion MySQL impossible : ' . $e->getMessage());
    http_response_code(503);
    die('Base de données injoignable. Réessayez dans quelques minutes.');
}
