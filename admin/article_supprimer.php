<?php
require_once __DIR__ . '/../app/bootstrap.php';

$controller = new App\Controllers\Admin\ArticleController($pdo);
$controller->delete();
