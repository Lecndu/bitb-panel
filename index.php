<?php
$_ENV = parse_ini_file(__DIR__ . "/.env");

if ($_ENV["DEBUG"] == 1) {
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
}

require_once __DIR__ . "/core/router/Router.php";

$prefix = $_SERVER["SCRIPT_NAME"];
if ($prefix !== '/')
  $prefix = substr($prefix, 0, strrpos($prefix, '/'));

$router = new Router($prefix);

require_once __DIR__ . "/config/routes.php";

$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];
$router->dispatch($method, $uri);
