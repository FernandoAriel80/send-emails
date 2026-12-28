<?php
declare(strict_types=1);

namespace App\Middlewares;
class CsrfMiddleware
{
    /**
     * Métodos que no modifican estado → no requieren CSRF.
     */
    private const SAFE_METHODS = ['GET', 'HEAD', 'OPTIONS'];

    public static function handle(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        // GET/HEAD/OPTIONS pasan siempre
        if (in_array($method, self::SAFE_METHODS, true)) {
            return;
        }

        $expected = $_SESSION['_csrf'] ?? null;
        $received = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);

        if (empty($expected) || empty($received) || !hash_equals($expected, $received)) {
            $GLOBALS['log_middleware']->warning('csrf: intento entrar sin token cssrf valida.');
            backWith([
                'message' => [
                    'error' => 'CSRF token inválido o expirado, recargue la página.'
                ]
            ], 419);
        }

    }
}