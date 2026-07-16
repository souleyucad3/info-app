<?php
require_once __DIR__ . '/app/bootstrap.php';

$controller = new App\Controllers\SiteController($pdo);
$controller->showArticle(isset($_GET['id']) ? (int) $_GET['id'] : 0);
