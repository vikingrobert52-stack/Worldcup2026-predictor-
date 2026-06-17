<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'worldcup2026');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'http://localhost/worldcup2026-predictor/');
session_start();
try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8', DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}
require_once __DIR__.'/router.php';