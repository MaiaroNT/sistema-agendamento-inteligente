<?php

declare(strict_types=1);

$sessionSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => $sessionSecure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
ini_set('session.use_strict_mode', '1');
session_start();

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'app');
define('VIEW_PATH', APP_PATH . DIRECTORY_SEPARATOR . 'Views');

require ROOT_PATH . '/app/Helpers/functions.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';

    if (strpos($class, $prefix) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = APP_PATH . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

$appConfig = require ROOT_PATH . '/config/app.php';
$debugMode = (bool) ($appConfig['debug'] ?? false);

ini_set('display_errors', $debugMode ? '1' : '0');
ini_set('display_startup_errors', $debugMode ? '1' : '0');
error_reporting(E_ALL);

if (!$debugMode) {
    $handleFatalError = function (string $detail): void {
        error_log($detail);

        try {
            \App\Models\SystemLog::record(null, 'erro_sistema', $detail);
        } catch (\Throwable) {
            // Melhor esforço: o error_log acima já registrou o problema.
        }

        if (!headers_sent()) {
            http_response_code(500);
        }

        require VIEW_PATH . '/errors/500.php';
    };

    set_exception_handler(function (\Throwable $exception) use ($handleFatalError): void {
        $handleFatalError($exception->getMessage() . ' em ' . $exception->getFile() . ':' . $exception->getLine());
    });

    register_shutdown_function(function () use ($handleFatalError): void {
        $error = error_get_last();

        if ($error === null || !in_array($error['type'], [E_ERROR, E_PARSE, E_COMPILE_ERROR, E_CORE_ERROR], true)) {
            return;
        }

        $handleFatalError($error['message'] . ' em ' . $error['file'] . ':' . $error['line']);
    });
}

$router = require ROOT_PATH . '/routes/web.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
