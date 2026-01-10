<?php

use Illuminate\Http\Request;

// Установка базовых параметров
define('LARAVEL_START', microtime(true));
require __DIR__.'/../vendor/autoload.php';

// Обработка URI на предмет множественных слешей
$originalUri = $_SERVER['REQUEST_URI'];
$cleanedUri = preg_replace('#/{2,}#', '/', $originalUri);
if ($originalUri !== $cleanedUri) {
    header("Location: $cleanedUri", true, 301);
    exit;
}

// Проверка режима обслуживания
if (file_exists($maintenanceFile = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenanceFile;
}

// Обработка www и public в URI
handleRedirects();

// Загрузка и обработка запроса Laravel
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->handleRequest(Request::capture());

function handleRedirects() {
    $host = $_SERVER['HTTP_HOST'];
    $requestUri = $_SERVER['REQUEST_URI'];
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

    // Переадресация www
    if (strpos($host, 'www.') === 0) {
        $newUrl = $protocol . substr($host, 4) . $requestUri;
        header("Location: $newUrl", true, 301);
        exit;
    }

    // Переадресация public
    $publicPrefix = '/public';
    if (substr($requestUri, 0, strlen($publicPrefix)) === $publicPrefix) {
        $newUri = substr($requestUri, strlen($publicPrefix)) ?: '/';
        header("Location: $newUri", true, 301);
        exit;
    }
} 
?>
