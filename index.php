<?php
/**
 * index.php - Front Controller / Router
 */

require_once __DIR__ . '/config.php';

$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// If running in a subdirectory (e.g. /monitoring_server/), remove it to get the route
// This is a common issue with Laragon/local environments
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
if ($scriptDir !== '/' && strpos($request, $scriptDir) === 0) {
    $request = substr($request, strlen($scriptDir));
}

// Basic router logic
switch ($request) {
    case '/':
    case '/index.php':
    case '':
        require __DIR__ . '/dashboard/index.php';
        break;
    
    default:
        http_response_code(404);
        echo "404 Not Found. Path requested: " . htmlspecialchars($request);
        break;
}
