<?php

declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('log_errors', '1');

$projectRoot = dirname(__DIR__);

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/public/index.php');
$baseUrl = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($baseUrl === '/' || $baseUrl === '.') {
    $baseUrl = '';
}
$GLOBALS['baseUrl'] = $baseUrl;

require_once $projectRoot . '/app/core/Config.php';
require_once $projectRoot . '/app/core/Autoload.php';
require_once $projectRoot . '/app/core/Database.php';
require_once $projectRoot . '/app/core/Model.php';
require_once $projectRoot . '/app/core/Controller.php';
require_once $projectRoot . '/app/core/App.php';

try {
    (new App())->run();
} catch (Throwable $error) {
    error_log('EduTrack application error: ' . $error->getMessage());
    http_response_code(500);
    require_once $projectRoot . '/app/views/layouts/header.php';
    echo '<main class="main-content"><div class="container-fluid"><div class="alert alert-danger">A system error occurred. Please try again later.</div></div></main>';
    require_once $projectRoot . '/app/views/layouts/footer.php';
}
