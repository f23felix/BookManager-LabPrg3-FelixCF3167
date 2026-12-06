<?php
declare(strict_types=1);
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/helpers.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

try {
    $db = Database::connect();
} catch (PDOException $e) {
    error_log('BookManager database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('<h1>No se pudo conectar con MySQL</h1><p>Revisa la configuración privada de la base de datos y vuelve a intentarlo.</p>');
}

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$viewsPosition = strpos($scriptName, '/views/');
$baseUrl = $viewsPosition !== false
    ? substr($scriptName, 0, $viewsPosition)
    : rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
