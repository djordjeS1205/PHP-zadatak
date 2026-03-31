<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/repos/UserRepos.php";
require_once __DIR__ . "/kontroler/UserKontroler.php";
require_once __DIR__ . "/config/Database.php";
require_once __DIR__ . "/repos/OrderRepos.php";
require_once __DIR__ . "/kontroler/OrderKontroler.php";

$method = $_SERVER["REQUEST_METHOD"];
$route  = $_GET["route"] ?? "";
$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

if ($route === "") {
    if (preg_match("#/api/orders/?$#", $path))   $route = "orders";
    if (preg_match("#/api/register/?$#", $path)) $route = "register";
}

if ($method === "GET" && $route === "orders") {
    $db = (new Database())->getConnection();
    $repo = new OrderRepository($db);
    $controller = new OrderController($repo);
    $controller->index();
    exit;
}

if ($method === "POST" && $route === "register") {
    header("Content-Type: application/json; charset=utf-8");
    $apiKey = $_SERVER["HTTP_X_API_KEY"] ?? "";
    if ($apiKey !== "MOJ_TAJNI_KLJUC") {
        http_response_code(401);
        echo json_encode(["error" => "Unauthorized"], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $db = (new Database())->getConnection();
    $repo = new UserRepository($db);
    $controller = new UserController($repo, $db);
    $controller->register();
    exit;
}


http_response_code(404);
header("Content-Type: application/json; charset=utf-8");
echo json_encode(["error" => "Not found"], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
