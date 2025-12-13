<?php
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$path = parse_url($requestUri, PHP_URL_PATH);

if ($path === '/termux/execute.php' || $path === '/web/termux/execute.php') {
    require __DIR__ . '/web/termux/execute.php';
    return true;
}

if ($path === '/web/termux/' || $path === '/web/termux/index.html') {
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Access-Control-Allow-Origin: *');
    $consolePath = __DIR__ . '/web/termux/index.html';
    if (file_exists($consolePath)) {
        echo file_get_contents($consolePath);
    }
    return true;
}

if ($path === '/termux' || $path === '/termux/' || $path === '/termux/console') {
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Access-Control-Allow-Origin: *');
    $consolePath = __DIR__ . '/web/termux/index.html';
    if (file_exists($consolePath)) {
        echo file_get_contents($consolePath);
    }
    return true;
}

if (preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$/', $path)) {
    return false;
}

require __DIR__ . '/index.php';
return true;
