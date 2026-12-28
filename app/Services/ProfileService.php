<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use RuntimeException;
use Utils\Date;
use Utils\Str;

class ProfileService
{
    public function __construct(private User $user)
    {

    }

    public function getUser($id)
    {
        $user = $this->user->find($id, ['id', 'name', 'email', 'email_verified_at', 'created_at']);
        if (!$user)
            throw new RuntimeException('Error al buscar usuario.');

        $payload = [
            ...$user,
            'is_verified' => $user['email_verified_at'] !== null ? true : false,
            'created_at' => Date::toLocal($user['created_at'])
        ];
        return $payload;
    }


    public function changePassword($data)
    {

        $user = $this->user->find($data['id'], ['password', 'session_version']);

        if (!$user)
            throw new RuntimeException('Error al encontrar datos del usuario.');

        if (!password_verify($data['current_password'], $user['password']))
            throw new RuntimeException('Error, la contraseña actual no es valida.');

        $updated = $this->user->update($data['id'], [
            'password' => password_hash($data['new_password'], PASSWORD_DEFAULT),
            'session_version' => ($user['session_version'] + 1)
        ]);

        if (!$updated)
            throw new RuntimeException('Error al actualizar la contraseña.');

        return $updated;
    }

    public function deleteAccount($id)
    {
        $user = $this->user->find($id, ['session_version']);

        if (!$user)
            throw new RuntimeException('Error al encontrar datos del usuario.');

        $payload = [
            'name' => 'Usuario eliminado',
            'email' => "deleted-{$id}@invalid.example",
            'password' => password_hash(Str::generateToken(), PASSWORD_DEFAULT),
            'active' => 0,
            'session_version' => ($user['session_version'] + 1),
            'deleted_at' => Date::now(),
            'email_verified_at' => null,
            'email_verification_token' => null,
            'email_verification_token_expires_at' => null,
            'password_reset_token' => null,
            'password_reset_expires_at' => null,
            'remember_token' => null,
            'google_id' => null,
            'last_login_at' => null
        ];

        $deleted = $this->user->update($id, $payload);

        if (!$deleted)
            throw new RuntimeException('Error al eliminar cuenta.');
        return $deleted;
    }

}