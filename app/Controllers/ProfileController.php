<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middlewares\CsrfMiddleware;
use App\Services\ProfileService;
use RuntimeException;
use Utils\Controller;
use Utils\Validator;
use Utils\ValidatorException;

class ProfileController extends Controller
{

    public function __construct(private ProfileService $profileService)
    {
    }
    public function generalShow($id)
    {
        try {
            $user = $this->profileService->getUser($id);

            return $this->view('profile/generalPanel', [
                'title' => 'Perfil',
                'user' => $user
            ]);
        } catch (RuntimeException $e) {
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function securityShow($id)
    {
        try {
            $user = $this->profileService->getUser($id);

            return $this->view('profile/securityPanel', [
                'title' => 'Perfil',
                'user' => $user
            ]);
        } catch (RuntimeException $e) {
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function changePassword($id)
    {
        try {
            CsrfMiddleware::handle();
            $formData = [
                'id' => $id,
                'current_password' => $_POST['current_password'],
                'new_password' => $_POST['new_password'],
                'new_password_confirmed' => $_POST['new_password_confirmed']
            ];
            $this->validate($formData, 'changePassword');

            $GLOBALS['log_users']->info('Profile: intento de cambio de contraseña', [
                'id' => $formData['id'],
                'email' => maskEmail($formData['email']) ?? null,
            ]);


            $result = $this->profileService->changePassword($formData);

            if ($result) {

                unset(
                    $_SESSION['user_id'],
                    $_SESSION['user_name'],
                    $_SESSION['user_email'],
                    $_SESSION['user_role'],
                    $_SESSION['session_version']
                );

                session_regenerate_id(true);
                $GLOBALS['log_users']->info('Profile: cambio de contraseña exitosamente', [
                    'id' => $formData['id'],
                    'email' => maskEmail($formData['email']) ?? null,
                ]);

                return $this->redirectWith('/inicia-sesion', [
                    'message' => [
                        'success' => "Contraseña cambiada exitosamente, volvé a iniciar sesión."
                    ]
                ]);
            }

        } catch (ValidatorException $e) {
            $GLOBALS['log_users']->warning('Profile: Error de validación', [
                'id' => $formData['id'],
                'email' => maskEmail($formData['email']) ?? null,
                'errors' => $e->getErrors()
            ]);

            return $this->backWith([
                'old' => $formData,
                'errors' => $e->getErrors(),
                'message' => [
                    'error' => "Error al valdiar formulario."
                ]
            ]);
        } catch (RuntimeException $e) {
            $GLOBALS['log_users']->warning('Profile: Error de validación', [
                'id' => $formData['id'],
                'email' => maskEmail($formData['email']) ?? null,
                'reason' => $e->getMessage()
            ]);
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function deleteAccount($id)
    {
        try {
            $user_id = $_SESSION['user_id'];
            $user_email = $_SESSION['user_email'];

            $GLOBALS['log_users']->info('Profile: intento de eliminar cuenta', [
                'id' => $user_id,
                'email' => maskEmail($user_email) ?? null,
            ]);
            $result = $this->profileService->deleteAccount($id);
            if ($result) {

                unset(
                    $_SESSION['user_id'],
                    $_SESSION['user_name'],
                    $_SESSION['user_email'],
                    $_SESSION['user_role'],
                    $_SESSION['session_version']
                );

                session_regenerate_id(true);

                $GLOBALS['log_users']->info('Profile: Eliminar cuenta exitosamente', [
                    'id' => $user_id,
                    'email' => maskEmail($user_email) ?? null,
                ]);
                return $this->redirectWith('/inicia-sesion', [
                    'message' => [
                        'success' => "La cuenta a sido eliminada exitosamente. Esperamos volver a verte."
                    ]
                ]);
            }
        } catch (RuntimeException $e) {
            $GLOBALS['log_users']->warning('Profile: Error a eliminar cuenta.', [
                'id' => $user_id,
                'email' => maskEmail($user_email) ?? null,
            ]);
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    private function validate($data, $type = '')
    {

        $errors = [];
        if ($type === 'changePassword') {
            foreach ($data as $key => $value) {
                if ($key === 'new_password') {
                    if (!Validator::same($value, $data[$key . "_confirmed"])) {
                        $errors[$key] = "La nueva contraseña y la contraseña de confirmación no coinciden.";
                    }
                }


                if ($key === 'current_password' || $key === 'new_password' || $key === 'new_password_confirmed') {
                    if (!Validator::min($value, 8)) {
                        $errors[$key] = "El campo tienen que tener como minimo 8 caracteres.";
                    }
                    if (!Validator::required($value)) {
                        $errors[$key] = "El campo es obligatorio.";
                    }
                }
            }
        }
        if (!empty($errors)) {
            throw new ValidatorException($errors);
        }
    }

}