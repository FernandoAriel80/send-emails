<?php
declare(strict_types=1);

// ─────────────────────────────────────────────
// 0. Entorno y errores base
// ─────────────────────────────────────────────
date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'America/Argentina/Buenos_Aires');

$isProduction = getenv('APP_ENV') === 'production';

error_reporting(E_ALL);
ini_set('display_errors', $isProduction ? '0' : '1');
ini_set('display_startup_errors', $isProduction ? '0' : '1');
ini_set('log_errors', '1');
ini_set('error_log', dirname(__DIR__) . '/logs/php_error.log');

header('Content-Type: text/html; charset=utf-8');

// ─────────────────────────────────────────────
// 1. Sesión
// ─────────────────────────────────────────────
session_name('CRONSAPP_SESSID');
session_set_cookie_params([
    'lifetime' => 3 * 24 * 60 * 60,
    'path' => '/',
    'domain' => '',
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'use_strict_mode' => true,
        'gc_maxlifetime' => 3 * 24 * 60 * 60,
        'use_only_cookies' => true,
        'use_trans_sid' => false,
    ]);
}

// ─────────────────────────────────────────────
// 2. Logger(s) Monolog
// ─────────────────────────────────────────────
use Monolog\Logger;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Formatter\LineFormatter;
use Monolog\Level;

$logDir = dirname(__DIR__) . '/logs';
if (!is_dir($logDir)) {
    mkdir($logDir, 0775, true);
}

// Formatter compartido
$formatter = new LineFormatter(
    "[%datetime%] %channel%.%level_name%: %message% %context%\n",
    'Y-m-d H:i:s',
    true,
    true
);

// Nivel mínimo según entorno
$minLevel = $isProduction ? Level::Info : Level::Debug;

// Factory: crea un logger para un canal, con rotación y (opcional) stderr en local
$crearLogger = function (string $canal, int $dias = 14) use ($logDir, $formatter, $minLevel, $isProduction): Logger {
    $logger = new Logger($canal);

    $fileHandler = new RotatingFileHandler($logDir . '/' . $canal . '.log', $dias, $minLevel);
    $fileHandler->setFormatter($formatter);
    $logger->pushHandler($fileHandler);

    if (!$isProduction) {
        $stderrHandler = new StreamHandler('php://stderr', $minLevel);
        $stderrHandler->setFormatter($formatter);
        $logger->pushHandler($stderrHandler);
    }

    return $logger;
};

// Logger global (excepciones, fatales, middleware)
$logger = $crearLogger('app', 30);
$GLOBALS['log'] = $logger;

// Un logger por dominio
foreach (['auth', 'users', 'categories', 'productos', 'compras', 'pedidos', 'etiquetas', 'employee', 'middleware', 'admin'] as $canal) {
    $GLOBALS['log_' . $canal] = $crearLogger($canal, 14);
}

// ─────────────────────────────────────────────
// 3. Errores de PHP → Monolog (warnings, notices…)
// ─────────────────────────────────────────────
set_error_handler(function (int $severity, string $message, string $file, int $line) use ($logger): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }

    $level = match ($severity) {
        E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR => Level::Error,
        E_WARNING, E_USER_WARNING, E_CORE_WARNING, E_COMPILE_WARNING => Level::Warning,
        E_NOTICE, E_USER_NOTICE, E_DEPRECATED, E_USER_DEPRECATED => Level::Notice,
        default => Level::Warning,
    };

    $logger->log($level, 'PHP error', [
        'severity' => $severity,
        'message' => $message,
        'file' => $file,
        'line' => $line,
    ]);

    return true;
});

// ─────────────────────────────────────────────
// 4. Excepciones no capturadas → log + vista 500
// ─────────────────────────────────────────────
set_exception_handler(function (\Throwable $e) use ($logger): void {
    $errorId = strtoupper(bin2hex(random_bytes(4)));

    $logger->critical('Excepción no capturada', [
        'error_id' => $errorId,
        'type' => get_class($e),
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString(),
        'url' => $_SERVER['REQUEST_URI'] ?? null,
        'method' => $_SERVER['REQUEST_METHOD'] ?? null,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        'user_id' => $_SESSION['user_id'] ?? null,
    ]);

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
    }

    $supportEmail = getenv('APP_SUPPORT_EMAIL') ?: null;

    require dirname(__DIR__) . '/views/errors/500.php';
    exit;
});

// ─────────────────────────────────────────────
// 5. Errores fatales (parse error, OOM…) → log
// ─────────────────────────────────────────────
register_shutdown_function(function () use ($logger): void {
    $err = error_get_last();
    if ($err === null) {
        return;
    }

    $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR];
    if (!in_array($err['type'], $fatalTypes, true)) {
        return;
    }

    $logger->critical('Error fatal', [
        'type' => $err['type'],
        'message' => $err['message'],
        'file' => $err['file'],
        'line' => $err['line'],
    ]);

    if (!headers_sent()) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
        require dirname(__DIR__) . '/views/errors/500.php';
    }
});