<?php
declare(strict_types=1);

namespace App\Auth;

use App\Models\User;
use RuntimeException;
use Utils\Date;
use Utils\Str;

class AuthService
{

    public function __construct(private User $user)
    {
    }

    public function login(array $data)
    {
        $user = $this->user->where('email', '=', $data['email'])->first(['id', 'name', 'email', 'password', 'session_version', 'email_verified_at', 'role']);
        if (!$user)
            throw new RuntimeException('Error, datos no validos.');

        if ($user['email_verified_at'] === null)
            throw new RuntimeException('Cuenta sin verificar, revise su correo.');

        $verify = password_verify($data['password'], $user['password']);

        if (!$verify)
            throw new RuntimeException('Error, datos no validos.');

        $updated = $this->user->update($user['id'], [
            'last_login_at' => Date::now()
        ]);

        if (!$updated)
            throw new RuntimeException('Error al actualizar datos.');

        return $user;

    }
    public function register(array $data)
    {
        $id = Str::uuid4();
        $payload = [
            'id' => $id,
            'name' => Str::normalizeName($data['name']),
            'email' => trim($data['email']),
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
        ];
        $existing = $this->user->where('email', '=', $data['email'])->first();
        if ($existing)
            throw new RuntimeException('Error, usuario ya registrado.');

        $created = $this->user->create($payload);
        if (!$created)
            throw new RuntimeException('Error al crear usuario.');
        return $this->user->find($id, ['id', 'name', 'email']);
    }

    public function getByEmail(string $email)
    {
        $user = $this->user->where('email', '=', $email)->first(['id', 'name', 'email']);
        if (!$user)
            throw new RuntimeException('Error al obtener el usuario');

        return $user;
    }

    public function saveEmailVerify($id, $token)
    {
        $existing = $this->user->find($id, ['id', 'email_verified_at']);

        if ($existing === null) {
            throw new RuntimeException('Usuario no encontrado.');
        }
        if ($existing['email_verified_at'] !== null) {
            throw new RuntimeException('La cuenta ya está validada.');
        }

        $updated = $this->user->update($id, [
            'email_verification_token' => $token,
            'email_verification_token_expires_at' => Date::expiresInHours(24)
        ]);
        if (!$updated)
            throw new RuntimeException('Error al actualizar token');
        return $updated;
    }

    public function verifyEmail($token)
    {
        $result = $this->user->where('email_verification_token', '=', $token)->first(['id', 'email', 'name', 'email_verified_at', 'email_verification_token', 'email_verification_token_expires_at']);
        if ($result === null) {
            throw new RuntimeException('Token inválido.');
        }

        if ($result['email_verified_at'] !== null) {
            throw new RuntimeException('La cuenta ya está validada.');
        }

        // Comprobar expiración
        if (Date::hasExpired($result['email_verification_token_expires_at'])) {
            throw new RuntimeException('El token ha expirado.');
        }

        $updated = $this->user->update($result['id'], [
            'email_verified_at' => Date::now(),
            'email_verification_token' => null,
            'email_verification_token_expires_at' => null,
        ]);

        if (!$updated)
            throw new RuntimeException('Error al actualizar token de verificación.');

        return $result;
    }

    public function saveEmailVerifyPassword($id, string $token)
    {
        $updated = $this->user->update($id, [
            'password_reset_token' => $token,
            'password_reset_expires_at' => Date::expiresInHours(1)
        ]);

        if (!$updated)
            throw new RuntimeException('Error al actualziar token.');
        return $updated;
    }

    public function resetPassword($data)
    {
        $result = $this->user->find($data['id'], ['password_reset_token', 'password_reset_expires_at', 'session_version']);
        if (!$result)
            throw new RuntimeException('Errro al obtener usuario');

        if ($data['token'] !== $result['password_reset_token'] || $result['password_reset_token'] === null)
            throw new RuntimeException('Error, token no valido.');

        if (Date::hasExpired($result['password_reset_expires_at']))
            throw new RuntimeException('El token ha expirado.');

        $updated = $this->user->update($data['id'], [
            'password_reset_expires_at' => null,
            'password_reset_token' => null,
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'session_version' => ($result['session_version'] + 1)
        ]);

        if (!$updated)
            throw new RuntimeException('Error al actualizar la contraseña');
        return $updated;
    }

}