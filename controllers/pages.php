<?php
require_once __DIR__ . '/../models/beverages.php';

function showHome() {
    include __DIR__ . '/../views/layout/header.php';
    include __DIR__ . '/../views/home.php';
    include __DIR__ . '/../views/layout/footer.php';
}

function showMenu() {
    $beverages = getAllBeverages();
    include __DIR__ . '/../views/layout/header.php';
    include __DIR__ . '/../views/menu.php';
    include __DIR__ . '/../views/layout/footer.php';
}

function showSpecials() {
    include __DIR__ . '/../views/layout/header.php';
    include __DIR__ . '/../views/specials.php';
    include __DIR__ . '/../views/layout/footer.php';
}

function showRewards() {
    include __DIR__ . '/../views/layout/header.php';
    include __DIR__ . '/../views/rewards.php';
    include __DIR__ . '/../views/layout/footer.php';
}
?>
