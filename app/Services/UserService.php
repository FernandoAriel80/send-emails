<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use RuntimeException;
use Utils\Date;
use Utils\Str;

class UserService
{
    public function __construct(private User $user)
    {

    }

    public function getCustomers($page = 1, $rows = 15, $query = '', $sort = ['created_at', 'DESC'], $filters = []): array
    {
        [$sortColumn, $sortDirection] = $sort ?? ['created_at', 'DESC'];

        $query = trim($query ?? '');
        $filters = $filters ?? [];
        $page = filter_var(
            $page ?? 1,
            FILTER_VALIDATE_INT
        );

        if ($page === false || $page < 1) {
            throw new RuntimeException('Página inválida');
        }

        $qb = $this->user;

        $qb->orderBy($sortColumn, $sortDirection);

        if ($query !== '') {
            $like = "%{$query}%";

            $qb->whereGroup(function ($q) use ($like) {
                $q->where('name', 'LIKE', $like)
                    ->orWhere('email', 'LIKE', $like)
                    ->orWhere('id', 'LIKE', $like);
            });
        }

        if (!empty($filters)) {
            foreach ($filters as $field => $value) {
                if ($value !== null) {
                    $qb->where($field, '=', $value);
                }
            }
        }
        $qb->where('role', '=', 'customer');

        $users = $qb->paginate($page, $rows, [
            'id',
            'name',
            'email',
            'role',
            'active',
            'created_at',
            'deleted_at'
        ]);

        $data = [];

        foreach ($users['data'] as $value) {
            $data[] = [
                ...$value,
                'created_at' => Date::toLocal($value['created_at']),
                'deleted_at' => $value['deleted_at'] !== null ? Date::toLocal($value['deleted_at']) : null
            ];
        }

        $meta = $users['meta'];
        $payload = [
            'data' => $data,
            'meta' => $meta
        ];

        return $payload;
    }

    public function getEmployees($page = 1, $rows = 15, $query = '', $sort = ['created_at', 'DESC'], $filters = []): array
    {
        [$sortColumn, $sortDirection] = $sort ?? ['created_at', 'DESC'];

        $query = trim($query ?? '');
        $filters = $filters ?? [];
        $page = filter_var(
            $page ?? 1,
            FILTER_VALIDATE_INT
        );

        if ($page === false || $page < 1) {
            throw new RuntimeException('Página inválida');
        }

        $qb = $this->user;

        $qb->orderBy($sortColumn, $sortDirection);

        if ($query !== '') {
            $like = "%{$query}%";

            $qb->whereGroup(function ($q) use ($like) {
                $q->where('name', 'LIKE', $like)
                    ->orWhere('email', 'LIKE', $like)
                    ->orWhere('id', 'LIKE', $like);
            });
        }

        if (!empty($filters)) {
            foreach ($filters as $field => $value) {
                if ($value !== null) {
                    $qb->where($field, '=', $value);
                }
            }
        }
        $qb->whereIn('role', ['admin', 'owner', 'employee']);

        $users = $qb->paginate($page, $rows, [
            'id',
            'name',
            'email',
            'role',
            'active',
            'last_login_at',
            'created_at',
            'deleted_at'
        ]);

        $data = [];

        foreach ($users['data'] as $value) {
            $data[] = [
                ...$value,
                'last_login_at' => $value['last_login_at'] !== null ? Date::toLocal($value['last_login_at']) : null,
                'created_at' => Date::toLocal($value['created_at']),
                'deleted_at' => $value['deleted_at'] !== null ? Date::toLocal($value['deleted_at']) : null
            ];
        }

        $meta = $users['meta'];
        $payload = [
            'data' => $data,
            'meta' => $meta
        ];

        return $payload;
    }

    public function getById($id)
    {
        $user = $this->user->find($id, ['id', 'name', 'email', 'role', 'active', 'created_at', 'last_login_at', 'deleted_at']);

        if (!$user)
            throw new RuntimeException('Error al obtener el usuario.');
        $payload = [
            ...$user,
            'created_at' => $user['created_at'] !== null ? Date::toLocal($user['created_at']) : null,
            'last_login_at' => $user['last_login_at'] !== null ? Date::toLocal($user['last_login_at']) : null,
            'deleted_at' => $user['deleted_at'] !== null ? Date::toLocal($user['deleted_at']) : null
        ];

        return $payload;
    }

    public function activeUser($id)
    {

        $user = $this->user->find($id);
        if (!$user)
            throw new RuntimeException('Error al obtener usuario');

        $updated = $this->user->update($id, [
            'active' => $user['active'] === 1 ? 0 : 1
        ]);
        return $updated;
    }

    public function createEmployee($data)
    {
        $existing = $this->user->where('email', '=', $data['email'])->first();
        if ($existing)
            throw new RuntimeException('El correo ya existe en el sistema.');

        $payload = [
            'id' => Str::uuid4(),
            'name' => Str::normalizeName($data['name']),
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'active' => (int) $data['active'],
            'role' => $data['role'],
            'email_verified_at' => Date::now()
        ];
        $create = $this->user->create($payload);
        if (!$create)
            throw new RuntimeException('Error al crear empleado');
        return $create;
    }

    public function updateEmployee($id, $data)
    {
        $existing = $this->user->find($id, ['session_version']);
        if (!$existing)
            throw new RuntimeException('El empleado no existe en el sistema.');

        $payload = [
            'name' => Str::normalizeName($data['name']),
            'email' => $data['email'],
            'active' => (int) $data['active'],
            'role' => $data['role'],
            'session_version' => ($existing['session_version'] + 1)
        ];
        $updated = $this->user->update($id, $payload);
        if (!$updated)
            throw new RuntimeException('Error al actualizar empleado');
        return $updated;
    }

    public function updatePasswordEmployee($id, $data)
    {
        $existing = $this->user->find($id, ['session_version']);
        if (!$existing)
            throw new RuntimeException('El empleado no existe en el sistema.');

        $payload = [
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'session_version' => ($existing['session_version'] + 1)
        ];
        $updated = $this->user->update($id, $payload);
        if (!$updated)
            throw new RuntimeException('Error al actualizar contraseña del empleado');
        return $updated;
    }


    public function deleteEmployee($id)
    {
        $existing = $this->user->find($id, ['session_version']);
        if (!$existing)
            throw new RuntimeException('El empleado no existe en el sistema.');


        $payload = [
            'name' => 'Usuario eliminado',
            'email' => "deleted-{$id}@invalid.example",
            'password' => password_hash(Str::generateToken(), PASSWORD_DEFAULT),
            'active' => 0,
            'session_version' => ($existing['session_version'] + 1),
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

    public function infoCustomersGeneral()
    {
        $countCustomers = $this->user->where('role', '=', 'customer')->count();

        $countThisMonth = $this->user
            ->where('created_at', '>', date('Y-m-01'))
            ->where('role', '=', 'customer')
            ->count();

        /* if (!$countCustomers)
            throw new RuntimeException('problema al encontrar ultimo mes'); */
        return [
            'countCustomers' => $countCustomers !== null ? $countCustomers : 0,
            'countLastMonth' => $countThisMonth !== null ? $countThisMonth : 0
        ];
    }

}