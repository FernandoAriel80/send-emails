<?php
declare(strict_types=1);

namespace App\Middlewares;

use App\Models\User;

class RoleMiddleware
{
    public static function handle(User $user, array $list)
    {

        if (empty($_SESSION['user_id'])) {
            $GLOBALS['log_middleware']->warning('role: intento de entrar a seccion sin la seccion iniciada en sector de rol.');
            header('Location: /inicia-sesion');
            exit;
        }

        $result = $user->find($_SESSION['user_id'], ['role']);

        if (!in_array($result['role'], $list)) {
            $GLOBALS['log_middleware']->warning('role: intento realizar una acción sin los permisos suficientes.', [
                'user_id' => $_SESSION['user_id'],
                'user_email' => $_SESSION['user_email'],
                'user_role' => $result['role']
            ]);
            return backWith([
                'message' => [
                    'error' => 'Necesitas permisos para realizar esta acción'
                ]
            ]);

        }
    }

}