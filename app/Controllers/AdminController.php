<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\UserService;
use RuntimeException;
use Utils\Controller;
use Utils\Validator;
use Utils\ValidatorException;

class AdminController extends Controller
{

    public function __construct(private UserService $userService)
    {
    }
    public function generalShow()
    {
        $userId = $_SESSION['user_id'];

        $user = $this->userService->getById($userId);
        $dataCount = $this->userService->infoCustomersGeneral();

        return $this->view('admin/general-panel', [
            'title' => 'Panel Admin',
            'user' => $user,
            'dataCustomersCount' => $dataCount
        ]);
    }

    public function customerShow()
    {
        return $this->view('admin/customer-panel', [
            'title' => 'Panel Usuarios'
        ]);
    }

    public function employeeShow()
    {
        return $this->view('admin/employee-panel', [
            'title' => 'Panel Usuarios'
        ]);
    }

    public function getCustomers($page)
    {
        try {

            $allowedSorts = [
                'created_at_asc' => ['created_at', 'ASC'],
                'created_at_desc' => ['created_at', 'DESC'],
                'deleted_at_asc' => ['deleted_at', 'ASC'],
                'deleted_at_desc' => ['deleted_at', 'DESC'],
            ];

            $sort = $allowedSorts[$_GET['sort'] ?? ''] ?? ['created_at', 'DESC'];

            $query = $_GET['query'] ?? null;

            $filters = [
                'active' => isset($_GET['active']) ? (int) $_GET['active'] : null,
                'role' => isset($_GET['role']) ? (string) $_GET['role'] : null
            ];

            $rows = 20;
            $users = $this->userService->getCustomers($page, $rows, $query, $sort, $filters);

            return $this->json([
                'users' => $users
            ]);
        } catch (RuntimeException $e) {
            return $this->json([
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function getEmployees($page)
    {
        try {

            $allowedSorts = [
                'created_at_asc' => ['created_at', 'ASC'],
                'created_at_desc' => ['created_at', 'DESC'],
                'deleted_at_asc' => ['deleted_at', 'ASC'],
                'deleted_at_desc' => ['deleted_at', 'DESC'],
            ];

            $sort = $allowedSorts[$_GET['sort'] ?? ''] ?? ['created_at', 'DESC'];

            $query = $_GET['query'] ?? null;

            $filters = [
                'active' => isset($_GET['active']) ? (int) $_GET['active'] : null,
                'role' => isset($_GET['role']) ? (string) $_GET['role'] : null
            ];

            $rows = 20;
            $users = $this->userService->getEmployees($page, $rows, $query, $sort, $filters);
            return $this->json([
                'users' => $users
            ]);
        } catch (RuntimeException $e) {
            return $this->json([
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function getUser($id)
    {
        try {
            $user = $this->userService->getById($id);
            return $this->json([
                'user' => $user
            ]);
        } catch (RuntimeException $e) {
            return $this->json([
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function activeUser($id)
    {
        try {
            $GLOBALS['log_admin']->info('Admin: Intento de activar usuario.', [
                'id' => $_SESSION['user_id'],
                'role' => $_SESSION['user_role'],
                'email' => maskEmail($_SESSION['user_email']) ?? null,
            ]);
            $user = $this->userService->activeUser($id);
            $GLOBALS['log_admin']->info('Admin: Activar usuario de manera exitosa.', [
                'id' => $_SESSION['user_id'],
                'role' => $_SESSION['user_role'],
                'email' => maskEmail($_SESSION['user_email']) ?? null,
            ]);
            return $this->json([
                'user' => $user
            ]);
        } catch (RuntimeException $e) {
            $GLOBALS['log_admin']->info('Admin: Error al activar usuario.', [
                'id' => $_SESSION['user_id'],
                'role' => $_SESSION['user_role'],
                'email' => maskEmail($_SESSION['user_email']) ?? null,
            ]);
            return $this->json([
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function createEmployee()
    {

        $data = json_decode(file_get_contents('php://input'), true);

        $sessionData = [
            'id' => $_SESSION['user_id'],
            'email' => maskEmail($_SESSION['user_email']),
            'role' => $_SESSION['user_role']
        ];

        try {
            $formData = [
                'name' => $data['name'] ?? '',
                'email' => $data['email'] ?? '',
                'role' => $data['role'] ?? '',
                'active' => $data['active'] ?? '0',
                'password' => $data['password'] ?? '',
                'password_confirmed' => $data['password_confirmed'] ?? ''
            ];

            $GLOBALS['log_employee']->info('Intento de crear empleado', [
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['emial'],
                'user_role' => $sessionData['role']
            ]);

            $this->validator('createEmployee', $formData);

            $this->userService->createEmployee($formData);

            $GLOBALS['log_employee']->info('Se creó el empleado exitosamente', [
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['email'],
                'user_role' => $sessionData['role']
            ]);

            return $this->json([
                'message' => 'Empleado creado exitosamente.'
            ]);
        } catch (ValidatorException $e) {

            $GLOBALS['log_employee']->warning('Error de validacion', [
                'old' => $formData,
                'errors' => $e->getErrors(),
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['email'],
                'user_role' => $sessionData['role']
            ]);

            return $this->json([
                'old' => $formData,
                'errors' => $e->getErrors(),
                'message' => 'Error de validación de formulario'
            ], 422);

        } catch (RuntimeException $e) {
            $GLOBALS['log_employee']->warning('Error ejecución', [
                'motive' => $e->getMessage(),
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['email'],
                'user_role' => $sessionData['role']
            ]);

            return $this->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function updateEmployee($id)
    {
        $data = json_decode(file_get_contents('php://input'), true);

        $sessionData = [
            'id' => $_SESSION['user_id'],
            'email' => maskEmail($_SESSION['user_email']),
            'role' => $_SESSION['user_role']
        ];

        try {
            $formData = [
                'name' => $data['name'] ?? '',
                'email' => $data['email'] ?? '',
                'role' => $data['role'] ?? '',
                'active' => $data['active'] ?? '0'
            ];

            $GLOBALS['log_employee']->info('Intento de actualizar empleado', [
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['emial'],
                'user_role' => $sessionData['role']
            ]);

            $this->validator('updateEmployee', $formData);

            $this->userService->updateEmployee($id, $formData);

            $GLOBALS['log_employee']->info('Se actualizó el empleado exitosamente', [
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['email'],
                'user_role' => $sessionData['role']
            ]);

            return $this->json([
                'message' => 'Empleado actualizado exitosamente.'
            ]);
        } catch (ValidatorException $e) {

            $GLOBALS['log_employee']->warning('Error de validacion', [
                'old' => $formData,
                'errors' => $e->getErrors(),
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['email'],
                'user_role' => $sessionData['role']
            ]);

            return $this->json([
                'old' => $formData,
                'errors' => $e->getErrors(),
                'message' => 'Error de validación de formulario'
            ], 422);

        } catch (RuntimeException $e) {
            $GLOBALS['log_employee']->warning('Error ejecución', [
                'motive' => $e->getMessage(),
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['email'],
                'user_role' => $sessionData['role']
            ]);

            return $this->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function updatePasswordEmployee($id)
    {
        $data = json_decode(file_get_contents('php://input'), true);

        $sessionData = [
            'id' => $_SESSION['user_id'],
            'email' => maskEmail($_SESSION['user_email']),
            'role' => $_SESSION['user_role']
        ];

        try {
            $formData = [
                'password' => $data['password'] ?? '',
                'password_confirmed' => $data['password_confirmed'] ?? ''
            ];

            $GLOBALS['log_employee']->info('Intento de actualizar password del empleado', [
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['emial'],
                'user_role' => $sessionData['role']
            ]);

            $this->validator('updatepasswordEmployee', $formData);

            $this->userService->updatePasswordEmployee($id, $formData);

            $GLOBALS['log_employee']->info('Se actualizó la password del empleado exitosamente', [
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['email'],
                'user_role' => $sessionData['role']
            ]);

            return $this->json([
                'message' => 'Contraseña del empleado actualizado exitosamente.'
            ]);
        } catch (ValidatorException $e) {

            $GLOBALS['log_employee']->warning('Error de validacion', [
                'old' => $formData,
                'errors' => $e->getErrors(),
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['email'],
                'user_role' => $sessionData['role']
            ]);

            return $this->json([
                'old' => $formData,
                'errors' => $e->getErrors(),
                'message' => 'Error de validación de formulario'
            ], 422);

        } catch (RuntimeException $e) {
            $GLOBALS['log_employee']->warning('Error ejecución', [
                'motive' => $e->getMessage(),
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['email'],
                'user_role' => $sessionData['role']
            ]);

            return $this->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function deleteEmployee($id)
    {
        $sessionData = [
            'id' => $_SESSION['user_id'],
            'email' => maskEmail($_SESSION['user_email']),
            'role' => $_SESSION['user_role']
        ];
        try {
            $GLOBALS['log_employee']->info('Intento de eliminar empleado', [
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['emial'],
                'user_role' => $sessionData['role']
            ]);

            $this->userService->deleteEmployee($id);

            $GLOBALS['log_employee']->info('Se eliminó el empleado exitosamente.', [
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['email'],
                'user_role' => $sessionData['role']
            ]);

            return $this->json([
                'message' => 'Se eliminó el empleado exitosamente.'
            ]);
        } catch (RuntimeException $e) {
            $GLOBALS['log_employee']->warning('Error ejecución', [
                'motive' => $e->getMessage(),
                'user_id' => $sessionData['id'],
                'user_email' => $sessionData['email'],
                'user_role' => $sessionData['role']
            ]);

            return $this->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }



    private function validator($context, $data)
    {
        $errors = [];
        if ($context === 'createEmployee') {
            foreach ($data as $key => $value) {


                if ($key === 'email') {
                    if (!Validator::email($value)) {
                        $errors[$key] = 'Tiene que ser un correo valido';
                    }

                    if (!Validator::max($value, 140)) {
                        $errors[$key] = 'El correo solo puede tener hasta 140 caracteres.';
                    }
                }


                if ($key === 'name') {
                    $value = trim($value);
                    if (!Validator::name($value)) {
                        $errors[$key] = "El nombre debe ser solo letras.";
                    }

                    if (!Validator::max($value, 140)) {
                        $errors[$key] = 'El nombre solo puede tener hasta 140 caracteres.';
                    }
                }

                if ($key === 'password') {

                    if (!Validator::same($value, $data[$key . '_confirmed'])) {
                        $errors[$key] = "Las contraseñas son diferentes.";
                    }

                    if (!Validator::min($value, 8)) {
                        $errors[$key] = 'La contraseña tiene que tener 8 caracteres como minimo.';
                    }
                }

                if ($key === 'role') {
                    if (!Validator::in($value, ['owner', 'admin', 'employee'])) {
                        $errors[$key] = 'El rol ingresado no es valido.';
                    }
                }

                if ($key === 'name' || $key === 'email' || $key === 'password' || $key === 'password_confirmed') {
                    if (!Validator::required($value)) {
                        $errors[$key] = 'El campo es obligatorio.';
                    }
                }
            }
        }


        if ($context === 'updateEmployee') {
            foreach ($data as $key => $value) {


                if ($key === 'email') {
                    if (!Validator::email($value)) {
                        $errors[$key] = 'Tiene que ser un correo valido';
                    }

                    if (!Validator::max($value, 140)) {
                        $errors[$key] = 'El correo solo puede tener hasta 140 caracteres.';
                    }
                }


                if ($key === 'name') {
                    $value = trim($value);
                    if (!Validator::name($value)) {
                        $errors[$key] = "El nombre debe ser solo letras.";
                    }

                    if (!Validator::max($value, 140)) {
                        $errors[$key] = 'El nombre solo puede tener hasta 140 caracteres.';
                    }
                }

                if ($key === 'role') {
                    if (!Validator::in($value, ['owner', 'admin', 'employee'])) {
                        $errors[$key] = 'El rol ingresado no es valido.';
                    }
                }

                if ($key === 'name' || $key === 'email') {
                    if (!Validator::required($value)) {
                        $errors[$key] = 'El campo es obligatorio.';
                    }
                }
            }
        }


        if ($context === 'updatepasswordEmployee') {
            foreach ($data as $key => $value) {

                if ($key === 'password') {

                    if (!Validator::same($value, $data[$key . '_confirmed'])) {
                        $errors[$key] = "Las contraseñas son diferentes.";
                    }

                    if (!Validator::min($value, 8)) {
                        $errors[$key] = 'La contraseña tiene que tener 8 caracteres como minimo.';
                    }
                }

                if ($key === 'password' || $key === 'password_confirmed') {
                    if (!Validator::required($value)) {
                        $errors[$key] = 'El campo es obligatorio.';
                    }
                }
            }
        }
        if (!empty($errors)) {
            throw new ValidatorException($errors);
        }
    }

}