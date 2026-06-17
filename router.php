<?php
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
switch($url) {
    case '':
    case 'dashboard': include 'dashboard.php'; break;
    case 'login': include 'login.php'; break;
    case 'logout': include 'logout.php'; break;
    case 'register': include 'register.php'; break;
    case 'predict': include 'predict.php'; break;
    case 'standings': include 'standings.php'; break;
    case 'admin': include 'admin/index.php'; break;
    case 'admin/result_save': include 'admin/result_save.php'; break;
    case 'install': include 'install.php'; break;
    default: http_response_code(404); echo 'Page non trouvée';
}