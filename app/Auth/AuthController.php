<?php
declare(strict_types=1);

namespace App\Auth;

use App\Middlewares\CsrfMiddleware;
use App\Middlewares\DbRateLimitMiddleware;
use App\Middlewares\SessionRateLimitMiddleware;
use PDO;
use RuntimeException;
use Utils\Controller;
use Utils\Mailer;
use Utils\Str;
use Utils\Validator;
use Utils\ValidatorException;


class AuthController extends Controller
{

    public function __construct(private AuthService $authService, private PDO $pdo)
    {
    }
    public function loginShow()
    {
        return $this->view('auth/login', ['title' => 'Inicia Sesión']);
    }

    public function registerShow()
    {
        return $this->view('auth/register', ['title' => 'Registrase']);
    }

    public function verificadorShow($userEmail)
    {
        return $this->view('auth/check-your-email', [
            'title' => 'Verificación de Correo',
            'email' => $userEmail
        ]);
    }

    public function forgotPasswordShow()
    {
        return $this->view('auth/forgotPassword', ['title' => 'Recuperar contraseña']);
    }

    public function resetPasswordShow($id, $token)
    {
        return $this->view('auth/resetPassword', [
            'title' => 'Actualizar contraseña',
            'id' => $id,
            'token' => $token
        ]);
    }

    public function login()
    {
        try {
            CsrfMiddleware::handle();

            $dataForm = [
                'email' => $_POST['email'],
                'password' => $_POST['password'],
            ];

            $this->validator('login', $dataForm);
            $ip = DbRateLimitMiddleware::clientIp();
            DbRateLimitMiddleware::handle($this->pdo, 'login:email:' . strtolower($dataForm['email']), 5, minutes(60));
            DbRateLimitMiddleware::handle($this->pdo, 'login:ip:' . $ip, 20, minutes(60));

            $GLOBALS['log_auth']->info('Login intentado', [
                'email' => maskEmail($dataForm['email']),
                'ip' => $ip,
            ]);

            $user = $this->authService->login($dataForm);

            if ($user) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['session_version'] = (int) $user['session_version'];

                DbRateLimitMiddleware::reset($this->pdo, 'login:email:' . strtolower($user['email']));
                $GLOBALS['log_auth']->info('Login exitoso', [
                    'email' => maskEmail($dataForm['email']),
                    'ip' => $ip,
                ]);
                return $this->backWith([
                    'message' => [
                        'success' => 'Bienvenido ' . $user['name']
                    ]
                ]);
            }

            $GLOBALS['log_auth']->warning('Login fallido', [
                'email' => maskEmail($dataForm['email']),
                'ip' => $ip,
                'reason' => 'credenciales inválidas'
            ]);

        } catch (ValidatorException $e) {

            $GLOBALS['log_auth']->warning('Login: validación fallida', [
                'email' => maskEmail($_POST['email']) ?? null,
                'errors' => $e->getErrors(),
            ]);

            return $this->backWith([
                'old' => $dataForm,
                'errors' => $e->getErrors(),
                'message' => [
                    'error' => 'Error, al validar formulario.'
                ]
            ]);
        } catch (RuntimeException $e) {

            $GLOBALS['log_auth']->warning('Login fallido', [
                'email' => maskEmail($_POST['email']) ?? null,
                'ip' => DbRateLimitMiddleware::clientIp(),
                'reason' => $e->getMessage(),
            ]);

            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function register()
    {
        try {
            CsrfMiddleware::handle();

            $dataForm = [
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'password' => $_POST['password'],
                'password_confirmed' => $_POST['password_confirmed'],
                'cf-turnstile-response' => $_POST['cf-turnstile-response']
            ];

            $this->validator('register', $dataForm);
            $ip = DbRateLimitMiddleware::clientIp();
            DbRateLimitMiddleware::handle($this->pdo, 'register:email:' . strtolower($dataForm['email']), 5, minutes(60));
            DbRateLimitMiddleware::handle($this->pdo, 'register:ip:' . $ip, 10, minutes(60));

            $GLOBALS['log_auth']->info('Login intentado', [
                'email' => maskEmail($dataForm['email']),
                'ip' => $ip,
            ]);


            $url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
            $ch = curl_init($url);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                'secret' => getenv('RE_CAPTCHA_CLOUDFLARE_SECRET_KEY'),
                'response' => $dataForm['cf-turnstile-response']
            ]));

            curl_exec($ch);

            if (curl_error($ch)) {

                $GLOBALS['log_auth']->warning('recaptcha validation fallido', [
                    'user_id' => $_SESSION['user_id'] ?? null,
                    'email' => maskEmail($dataForm['email']),
                    'reason' => 'Error al validar el recaptcha',
                ]);

                return $this->backWith([
                    'message' => [
                        'error' => "Error, token no valido."
                    ]
                ]);
            }
            $result = $this->authService->register($dataForm);

            $config = [
                'host' => getenv('MAIL_HOST'),
                'port' => getenv('MAIL_PORT'),
                'username' => getenv('MAIL_USERNAME'),
                'password' => getenv('MAIL_PASSWORD'),
                'encryption' => getenv('MAIL_ENCRYPTION'),
                'from_address' => getenv('MAIL_FROM_ADDRESS'),
                'from_name' => getenv('MAIL_FROM_NAME'),
                'app_name' => getenv('APP_NAME'),
            ];

            $mailer = new Mailer($config);

            $token = Str::generateToken();
            $userId = $result['id'];
            $userEmail = $result['email'];
            $this->authService->saveEmailVerify($userId, $token);

            $verifyUrl = getenv('APP_URL') . "/email-verify/{$userEmail}/{$token}";
            $checkEmailUrl = getenv('APP_URL') . "/{$userEmail}/verificar-correo";

            $sent = $mailer->send(
                toEmail: $userEmail,
                toName: $result['name'],
                subject: 'Validá tu correo',
                viewPath: __DIR__ . '/../../views/email/verify-email.php',
                viewData: [
                    'userName' => $result['name'],
                    'verifyUrl' => $verifyUrl,
                    'checkEmailUrl' => $checkEmailUrl,
                    'appName' => getenv('APP_NAME'),
                    'expiresHours' => 24,
                ]
            );

            if (!$sent) {
                $GLOBALS['log_auth']->warning('email fallido', [
                    'user_id' => $_SESSION['user_id'] ?? null,
                    'email' => maskEmail($dataForm['email']),
                    'reason' => 'Error al enviar el correo de verificación',
                ]);

                return $this->redirectWith("{$userEmail}/verificar-correo", [
                    'message' => [
                        'warning' => 'Tu cuenta fue creada, pero no pudimos enviar el correo de verificación. Usa "reenviar" o contacta a soporte.'
                    ]
                ]);
            }

            DbRateLimitMiddleware::reset($this->pdo, 'register:email:' . strtolower($result['email']));

            $GLOBALS['log_auth']->info('Login exitoso', [
                'user_id' => $result['id'],
                'email' => maskEmail($dataForm['email']),
                'ip' => $ip,
            ]);

            return $this->redirectWith("{$userEmail}/verificar-correo", [
                'message' => [
                    'success' => 'Cuenta creada exitosamente, ahora la ténes que verificar, verifica tu correo.'
                ]
            ]);
        } catch (ValidatorException $e) {
            $GLOBALS['log_auth']->warning('Register: validación fallido', [
                'email' => maskEmail($_POST['email']) ?? null,
                'errors' => $e->getErrors(),
            ]);

            return $this->backWith([
                'old' => $dataForm,
                'errors' => $e->getErrors(),
                'message' => [
                    'error' => 'Error, al validar formulario.'
                ]
            ]);
        } catch (RuntimeException $e) {
            $GLOBALS['log_auth']->warning('register fallido', [
                'email' => maskEmail($_POST['email']) ?? null,
                'ip' => DbRateLimitMiddleware::clientIp(),
                'reason' => $e->getMessage(),
            ]);

            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function logout()
    {

        try {
            CsrfMiddleware::handle();

            $userId = $_SESSION['user_id'] ?? null;
            $userEmail = $_SESSION['user_email'] ?? null;
            $GLOBALS['log_auth']->warning('Intento de lougot', [
                'user_id' => $_SESSION['user_id'] ?? null,
                'user_email' => $userEmail ?? null
            ]);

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

            if ($userId !== null) {
                $GLOBALS['log_auth']->info('Logout exitoso', [
                    'user_id' => $userId,
                    'user_email' => $userEmail ?? null
                ]);
            } else {
                $GLOBALS['log_auth']->info('Logout sin sesión activa');
            }

            return $this->redirect('/');
        } catch (RuntimeException $e) {

            $GLOBALS['log_auth']->warning('Logout fallido', [
                'user_id' => $_SESSION['user_id'] ?? null,
                'user_email' => $userEmail ?? null,
                'reason' => $e->getMessage(),
            ]);

            return $this->redirect('/');
        }
    }

    public function reSendEmail()
    {
        try {
            CsrfMiddleware::handle();

            $userEmail = $_POST['email'];
            SessionRateLimitMiddleware::handle('resend:email:' . strtolower($userEmail), 3, minutes(10));

            $GLOBALS['log_auth']->info('intento de ree envio de correo', [
                'user_email' => maskEmail($userEmail) ?? null
            ]);

            $result = $this->authService->getByEmail($userEmail);
            $token = Str::generateToken();

            $userId = $result['id'];
            $this->authService->saveEmailVerify($userId, $token);

            $verifyUrl = getenv('APP_URL') . "/email-verify/{$userEmail}/{$token}";
            $checkEmailUrl = getenv('APP_URL') . "/{$userEmail}/verificar-correo";

            $config = [
                'host' => getenv('MAIL_HOST'),
                'port' => getenv('MAIL_PORT'),
                'username' => getenv('MAIL_USERNAME'),
                'password' => getenv('MAIL_PASSWORD'),
                'encryption' => getenv('MAIL_ENCRYPTION'),
                'from_address' => getenv('MAIL_FROM_ADDRESS'),
                'from_name' => getenv('MAIL_FROM_NAME'),
                'app_name' => getenv('APP_NAME'),
            ];
            $mailer = new Mailer($config);
            $sent = $mailer->send(
                toEmail: $userEmail,
                toName: $result['name'],
                subject: 'Validá tu correo',
                viewPath: __DIR__ . '/../../views/email/verify-email.php',
                viewData: [
                    'userName' => $result['name'],
                    'verifyUrl' => $verifyUrl,
                    'checkEmailUrl' => $checkEmailUrl,
                    'appName' => getenv('APP_NAME'),
                    'expiresHours' => 24,
                ]
            );


            if (!$sent) {

                $GLOBALS['log_auth']->warning('email fallido', [
                    'user_id' => $result['id'] ?? null,
                    'user_email' => maskEmail($userEmail) ?? null,
                    'reason' => 'Error al enviar el correo de verificación',
                ]);
                return $this->redirectWith("{$userEmail}/verificar-correo", [
                    'message' => [
                        'warning' => 'No pudimos enviar el correo de verificación. Usa "reenviar" o contacta a soporte.'
                    ]
                ]);
            }

            $GLOBALS['log_auth']->info('email exitoso', [
                'user_id' => $result['id'] ?? null,
                'user_email' => maskEmail($userEmail) ?? null,
                'reason' => 'la verificacion a sido ree enviada',
            ]);

            return $this->redirectWith("{$userEmail}/verificar-correo", [
                'message' => [
                    'info' => 'La verificación a sido ree enviada, verifica tu correo.'
                ]
            ]);
        } catch (RuntimeException $e) {

            $GLOBALS['log_auth']->warning('error al valdiar correo', [
                'user_email' => maskEmail($_POST['email']) ?? null,
                'reason' => $e->getMessage(),
            ]);
            return $this->redirectWith("{$userEmail}/verificar-correo", [
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function emailVerify($email, $token)
    {

        try {
            $result = $this->authService->verifyEmail($token);

            $GLOBALS['log_auth']->info('intento email verificación', [
                'user_id' => $result['id'] ?? null,
                'user_email' => maskEmail($email) ?? null
            ]);

            if ($result) {

                $config = [
                    'host' => getenv('MAIL_HOST'),
                    'port' => getenv('MAIL_PORT'),
                    'username' => getenv('MAIL_USERNAME'),
                    'password' => getenv('MAIL_PASSWORD'),
                    'encryption' => getenv('MAIL_ENCRYPTION'),
                    'from_address' => getenv('MAIL_FROM_ADDRESS'),
                    'from_name' => getenv('MAIL_FROM_NAME'),
                    'app_name' => getenv('APP_NAME'),
                ];
                $mailer = new Mailer($config);
                $mailer->send(
                    toEmail: $result['email'],
                    toName: $result['name'],
                    subject: '¡Bienvenido/a a Mi App!',
                    viewPath: __DIR__ . '/../../views/email/welcome.php',
                    viewData: [
                        'userName' => $result['name'],
                        'userEmail' => $result['email'],
                        'loginUrl' => getenv('APP_URL') . "/inicia-sesion",
                        'appName' => getenv('APP_NAME'),
                    ]
                );

                $GLOBALS['log_auth']->info('email verificado exitoso', [
                    'user_id' => $result['id'] ?? null,
                    'user_email' => maskEmail($email) ?? null

                ]);

                return $this->redirectWith('/inicia-sesion', [
                    'message' => [
                        'success' => 'Bienvenido, tu cuenta a sido verificada.'
                    ]
                ]);
            }
        } catch (RuntimeException $e) {
            $GLOBALS['log_auth']->warning('verificado email fallido', [
                'user_id' => $result['id'] ?? null,
                'user_email' => maskEmail($email) ?? null,
                'reason' => $e->getMessage(),
            ]);

            return $this->redirectWith("/{$email}/verificar-correo", [
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function emailVerifyPassword()
    {
        try {
            CsrfMiddleware::handle();

            $formData = [
                'email' => trim($_POST['email'])
            ];

            $this->validator('emailVarify', $formData);

            $result = $this->authService->getByEmail($formData['email']);

            $GLOBALS['log_auth']->info('intento verificado password', [
                'user_id' => $result['id'] ?? null,
                'user_email' => maskEmail($_POST['email']) ?? null
            ]);

            if ($result) {

                $userId = $result['id'];
                $token = Str::generateToken();


                $resetUrl = getenv('APP_URL') . "/forgot-password-verify/{$userId}/{$token}";

                $this->authService->saveEmailVerifyPassword($result['id'], $token);
                $config = [
                    'host' => getenv('MAIL_HOST'),
                    'port' => getenv('MAIL_PORT'),
                    'username' => getenv('MAIL_USERNAME'),
                    'password' => getenv('MAIL_PASSWORD'),
                    'encryption' => getenv('MAIL_ENCRYPTION'),
                    'from_address' => getenv('MAIL_FROM_ADDRESS'),
                    'from_name' => getenv('MAIL_FROM_NAME'),
                    'app_name' => getenv('APP_NAME'),
                ];
                $mailer = new Mailer($config);
                $sent = $mailer->send(
                    toEmail: $result['email'],
                    toName: $result['name'],
                    subject: '¡Bienvenido/a a Mi App!',
                    viewPath: __DIR__ . '/../../views/email/reset-password.php',
                    viewData: [
                        'userName' => $result['name'],
                        'userEmail' => $result['email'],
                        'appName' => getenv('APP_NAME'),
                        'resetUrl' => $resetUrl,
                        'expiresMinutes' => 60,
                        'forgotUrl' => getenv('APP_URL') . '/olvide-mi-contrasena',
                    ]
                );

                if (!$sent) {
                    $GLOBALS['log_auth']->warning('Error al enviar el correo', [
                        'user_id' => $result['id'],
                        'user_email' => maskEmail($_POST['email']) ?? null,
                        'motive' => 'No se pudo enviar el correo.'
                    ]);

                    return $this->backWith([
                        'message' => [
                            'warning' => 'No pudimos enviar el correo. Intenta más tarde o contacta a soporte.'
                        ]
                    ]);
                }
            }

            $GLOBALS['log_auth']->info('Envio de correo exitoso', [
                'user_id' => $result['id'],
                'user_email' => maskEmail($_POST['email']) ?? null
            ]);

            return backWith([
                'message' => [
                    'success' => 'Si el correo existe, te enviamos un enlace.'
                ]
            ]);

        } catch (ValidatorException $e) {

            $GLOBALS['log_auth']->warning('Error de validacion', [
                'user_email' => maskEmail($formData['email']) ?? null,
                'errors' => $e->getErrors(),
            ]);

            return $this->backWith([
                'old' => $formData,
                'errors' => $e->getErrors(),
                'message' => [
                    'error' => 'Error al validar formulario'
                ]
            ]);
        }
    }

    public function resetPassword()
    {
        try {
            CsrfMiddleware::handle();

            $formData = [
                'id' => $_POST['id'],
                'token' => $_POST['token'],
                'password' => $_POST['password'],
                'password_confirmed' => $_POST['password_confirmed'],
            ];

            $this->validator('newPassword', $formData);

            $GLOBALS['log_auth']->info('Intento de reset de password', [
                'user_id' => $_POST['id'],
                'user_email' => maskEmail($_POST['email']) ?? null
            ]);

            $result = $this->authService->resetPassword($formData);

            if ($result) {
                unset(
                    $_SESSION['user_id'],
                    $_SESSION['user_name'],
                    $_SESSION['user_email'],
                    $_SESSION['user_role'],
                    $_SESSION['session_version']
                );

                session_regenerate_id(true);

                $GLOBALS['log_auth']->info('Reset de password exitoso', [
                    'user_id' => $_POST['id'],
                    'user_email' => maskEmail($_POST['email']) ?? null
                ]);

                return $this->redirectWith('/inicia-sesion', [
                    'message' => [
                        'success' => 'Contraseña recuperada, inicia sesión'
                    ]
                ]);
            }
        } catch (ValidatorException $e) {

            $GLOBALS['log_auth']->warning('Reset de password: error de validación', [
                'user_id' => $_POST['id'],
                'user_email' => maskEmail($_POST['email']) ?? null,
                'errors' => $e->getErrors(),
                'motive' => 'Error de validación de formulario.'
            ]);

            return $this->backWith([
                'old' => $formData,
                'errors' => $e->getErrors(),
                'message' => [
                    'error' => 'Error de formulario.'
                ]
            ]);
        } catch (RuntimeException $e) {

            $GLOBALS['log_auth']->warning('Error al reset de password', [
                'user_id' => $_POST['id'],
                'user_email' => maskEmail($_POST['email']) ?? null,
                'motive' => 'Error al reser password.'
            ]);

            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }
    private function validator(string $element, array $data)
    {
        $errors = [];

        if ($element == 'register') {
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
                    if (!Validator::alphaSpace($value)) {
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

                if ($key === 'name' || $key === 'email' || $key === 'password' || $key === 'password_confirmed' || $key === 'cf-turnstile-response') {
                    if (!Validator::required($value)) {
                        $errors[$key] = 'El campo es obligatorio.';
                    }
                }
            }
        }

        if ($element === 'login') {

            foreach ($data as $key => $value) {
                if ($key === 'email') {
                    if (!Validator::email($value)) {
                        $errors[$key] = 'Tiene que ser un correo valido';
                    }

                    if (!Validator::max($value, 140)) {
                        $errors[$key] = 'El correo solo puede tener hasta 140 caracteres.';
                    }
                }

                if ($key === 'password') {
                    if (!Validator::min($value, 8)) {
                        $errors[$key] = 'La contraseña tiene que tener 8 caracteres como minimo.';
                    }
                }

                if ($key === 'email' || $key === 'password') {
                    if (!Validator::required($value)) {
                        $errors[$key] = 'El campo es obligatorio';
                    }
                }
            }
        }

        if ($element === 'emailVarify') {
            if (!Validator::email($data['email'])) {
                $errors['email'] = 'Tiene que ser un correo valido.';
            }

            if (!Validator::max($data['email'], 140)) {
                $errors['email'] = 'El correo solo puede tener hasta 140 caracteres.';
            }

            if (!Validator::required($data['email'])) {
                $errors['email'] = 'El correo es un campo obligatoio';
            }
        }

        if ($element === 'newPassword') {
            if (!Validator::same($data['password'], $data['password_confirmed'])) {
                $errors['password'] = "Las contraseñas son diferentes.";
            }

            if (!Validator::min($data['password'], 8)) {
                $errors['password'] = 'La contraseña tiene que tener 8 caracteres como minimo.';
            }

            if (!Validator::required($data['password'])) {
                $errors['password'] = 'La contraseña es obligatoria.';
            }
        }

        if (!empty($errors)) {
            throw new ValidatorException($errors);
        }
    }
}