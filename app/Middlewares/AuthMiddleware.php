<?php
declare(strict_types=1);

namespace App\Middlewares;

use App\Models\User;
class AuthMiddleware
{
    public static function handle(User $user): void
    {
        if (empty($_SESSION['user_id'])) {
            $GLOBALS['log_middleware']->warning('auth: intento entrar sin session iniciada.');
            header('Location: /inicia-sesion');
            exit;
        }

        $userResult = $user->find($_SESSION['user_id'], ['active', 'session_version']);

        if (
            !$userResult || $userResult['active'] != 1
            || (int) $userResult['session_version'] !== (int) $_SESSION['session_version']
        ) {
            $_SESSION = [];

            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }
            session_destroy();
            $GLOBALS['log_middleware']->warning('auth: intento de ingreso de usuario incactivo o version de sesion invalida.', [
                'user_id' => $_SESSION['user_id'],
                'user_email' => maskEmail($_SESSION['user_email'])
            ]);
            header('Location: /inicia-sesion');
            exit;
        }
    }
}