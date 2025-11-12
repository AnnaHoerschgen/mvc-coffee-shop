<?php
// index.php

require_once __DIR__ . '/controllers/pages.php';

$route = $_GET['route'] ?? '';

switch ($route) {
    case '':
    case '/':
        showHome();
        break;
    case 'menu':
        showMenu();
        break;
    case 'specials':
        showSpecials();
        break;
    case 'rewards':
        showRewards();
        break;
    default:
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
}
?>
