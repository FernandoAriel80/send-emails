<?php
declare(strict_types=1);

namespace App\Middlewares;

class GuestMiddleware
{

    public static function handle(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $GLOBALS['log_middleware']->warning('guest: intento de entrar a seccion auth, estando con la sesión iniciada.', [
                'user_id' => $_SESSION['user_id'],
                'user_email' => maskEmail($_SESSION['user_email'])
            ]);
            header('Location: /');
            exit;
        }
    }
}