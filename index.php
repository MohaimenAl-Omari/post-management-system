<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
use Router\Router;
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/Router/web.php';

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = '/NewLoginProject22';
if (strpos($requestUri, $basePath) === 0) {
    $requestUri = substr($requestUri, strlen($basePath));
}

$requestUri = $requestUri ?: '/';
Router::dispatch($requestUri, method: $_SERVER['REQUEST_METHOD']);
exit;