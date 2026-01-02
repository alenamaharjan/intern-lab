<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Accept");
header("Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS");
header("Content-Type: application/json; charset=utf-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require __DIR__ . '/../src/Core/Router.php';
require __DIR__ . '/../src/Core/Request.php';
require __DIR__ . '/../src/Core/Response.php';
require __DIR__ . '/../src/Storage/BlogRepository.php';
require __DIR__ . '/../src/Controllers/BlogController.php';

use App\Core\Router;
use App\Controllers\BlogController;
use App\Storage\BlogRepository;

$router = new Router();
$repo = new BlogRepository(__DIR__ . '/../data/blogs.json');
$controller = new BlogController($repo);

// Routes
$router->get('/api/blogs', [$controller, 'index']);
$router->get('/api/blogs/{id}', [$controller, 'show']);
$router->post('/api/blogs', [$controller, 'store']);
$router->put('/api/blogs/{id}', [$controller, 'update']);

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);
