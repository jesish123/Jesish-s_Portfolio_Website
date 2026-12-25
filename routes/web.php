<?php

require_once '../routes/web.php';
require_once '../app/Controllers/HomeController.php';

$url = $_SERVER['REQUEST_URI'];
$url = parse_url($url, PHP_URL_PATH);

switch ($url) {
    case '/':
        $controller = new HomeController();
        $controller->index();
        break;

    case '/projects':
        echo "Projects Page";
        break;

    case '/about':
        echo "About Page";
        break;

    default:
        http_response_code(404);
        echo "404 Page Not Found";
}