<?php

use App\Auth\AuthController;
use App\Auth\AuthService;
use App\Controllers\AdminController;
use App\Controllers\CronController;
use App\Controllers\HomeController;
use App\Controllers\ProfileController;
use App\Controllers\TemplateController;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\GuestMiddleware;
use App\Middlewares\RoleMiddleware;
use App\Models\EmailScheduleRecipients;
use App\Models\EmailSchedules;
use App\Models\JobHistory;
use App\Models\User;
use App\Services\CronService;
use App\Services\ProfileService;
use App\Services\TemplateService;
use App\Services\UserService;
use Utils\Database;
use Utils\Router;


$pdo = Database::connect();
$userModel = new User($pdo);
$emailSchedulesModel = new EmailSchedules($pdo);
$emailScheduleRecipientsModel = new EmailScheduleRecipients($pdo);
$jobHistoryModel = new JobHistory($pdo);

$authService = new AuthService($userModel);
$profileService = new ProfileService($userModel);
$userService = new UserService($userModel);
$cronService = new CronService($emailSchedulesModel, $emailScheduleRecipientsModel, $jobHistoryModel);
$templateService = new TemplateService();

$homeController = new HomeController();
$authController = new AuthController($authService, $pdo);
$profileController = new ProfileController($profileService);
$adminController = new AdminController($userService);
$cronController = new CronController($cronService, $templateService);
$templateCrontroller = new TemplateController($templateService);


Router::get('/', function () use ($homeController, $userModel) {
    if (isset($_SESSION['user_id'])) {
        AuthMiddleware::handle($userModel);
    }
    return $homeController->index();
});
Router::get('/inicia-sesion', function () use ($authController) {
    GuestMiddleware::handle();
    return $authController->loginShow();
});
Router::post('/inicia-sesion', fn() => $authController->login());
/* Router::get('/registrarse', function () use ($authController) {
    GuestMiddleware::handle();
    return $authController->registerShow();
});
Router::post('/registrarse', fn() => $authController->register());  */
Router::get('/:userEmail/verificar-correo', function ($userEmail) use ($authController) {
    GuestMiddleware::handle();
    return $authController->verificadorShow($userEmail);
});
Router::get('/email-verify/:email/:token', function ($email, $token) use ($authController) {
    GuestMiddleware::handle();
    return $authController->emailVerify($email, $token);
});
Router::post('/ree-send-email', fn() => $authController->reSendEmail());


Router::get('/olvide-mi-contrasena', function () use ($authController) {
    GuestMiddleware::handle();
    return $authController->forgotPasswordShow();
});

Router::post('/forgot-password', function () use ($authController) {
    GuestMiddleware::handle();
    return $authController->emailVerifyPassword();
});

Router::get('/forgot-password-verify/:id/:token', function ($id, $token) use ($authController) {
    GuestMiddleware::handle();
    return $authController->resetPasswordShow($id, $token);
});

Router::post('/restablecer-contrasena', function () use ($authController) {
    GuestMiddleware::handle();
    return $authController->resetPassword();
});



Router::get('/dashboard', function () use ($userModel) {
    AuthMiddleware::handle($userModel);
    return view('dashboard');
});

Router::post('/cerrar-sesion', function () use ($authController, $userModel) {
    AuthMiddleware::handle($userModel);
    return $authController->logout();
});

Router::get('/perfil/general/:id', function ($id) use ($profileController, $userModel) {
    AuthMiddleware::handle($userModel);
    return $profileController->generalShow($id);
});

Router::get('/perfil/seguridad/:id', function ($id) use ($profileController, $userModel) {
    AuthMiddleware::handle($userModel);
    RoleMiddleware::handle($userModel, ['customer', 'owner']);
    return $profileController->securityShow($id);
});

Router::post('/profile/change-password/:id', function ($id) use ($profileController, $userModel) {
    AuthMiddleware::handle($userModel);
    RoleMiddleware::handle($userModel, ['customer', 'owner']);
    return $profileController->changePassword($id);
});

Router::post('/profile/delete-account/:id', function ($id) use ($profileController, $userModel) {
    AuthMiddleware::handle($userModel);
    RoleMiddleware::handle($userModel, ['customer']);
    return $profileController->deleteAccount($id);
});


/* ///////////////// admin /////////////////////////// */

Router::get('/admin/general', function () use ($adminController, $userModel) {
    AuthMiddleware::handle($userModel);
    RoleMiddleware::handle($userModel, ['admin', 'owner', 'employee']);
    return $adminController->generalShow();
});

Router::get('/admin/clientes', function () use ($adminController, $userModel) {
    AuthMiddleware::handle($userModel);
    RoleMiddleware::handle($userModel, ['admin', 'owner']);
    return $adminController->customerShow();
});
Router::get('/admin/empleados', function () use ($adminController, $userModel) {
    AuthMiddleware::handle($userModel);
    RoleMiddleware::handle($userModel, ['admin', 'owner']);
    return $adminController->employeeShow();
});

Router::get('/admin/customers/:page', function ($page) use ($adminController, $userModel) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $adminController->getCustomers($page);
});

Router::get('/admin/employees/:page', function ($page) use ($adminController, $userModel) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $adminController->getEmployees($page);
});

Router::post('/admin/employee', function () use ($adminController, $userModel) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $adminController->createEmployee();
});

Router::put('/admin/employee/:id', function ($id) use ($adminController, $userModel) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $adminController->updateEmployee($id);
});

Router::delete('/admin/employee/:id', function ($id) use ($adminController, $userModel) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $adminController->deleteEmployee($id);
});
Router::put('/admin/employee/password/:id', function ($id) use ($adminController, $userModel) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $adminController->updatePasswordEmployee($id);
});


Router::get('/admin/user/:id', function ($id) use ($adminController, $userModel) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $adminController->getUser($id);
});

Router::put('/admin/user/update/:id', function ($id) use ($adminController, $userModel) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $adminController->activeUser($id);
});



Router::get('admin/tareas', function () use ($userModel, $cronController) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $cronController->index();
});

Router::get('admin/crear/tarea', function () use ($userModel, $cronController) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $cronController->showCreate();
});

Router::post('admin/crear/tarea', function () use ($userModel, $cronController) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $cronController->createSchedules();
});

Router::get('admin/actualizar/tarea/:id', function ($id) use ($userModel, $cronController) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $cronController->showUpdate($id);
});

Router::post('admin/create/resipients/:id', function ($id) use ($userModel, $cronController) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $cronController->createSchedulesResipients($id);
});

Router::post('admin/actualizar/tarea/activar/:id', function ($id) use ($userModel, $cronController) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $cronController->active($id);
});

Router::post('admin/eliminar/tarea/activar/:id', function ($id) use ($userModel, $cronController) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $cronController->deleteEmail($id);
});

Router::post('admin/actualizar/tarea/:id', function ($id) use ($userModel, $cronController) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $cronController->updateSchedule($id);
});

Router::get('admin/ver/historial/:id', function ($id) use ($userModel, $cronController) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $cronController->showHistory($id);
});


Router::get('admin/tareas/todas-las-tareas', function () use ($userModel, $cronController) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $cronController->showSchedules();
});

Router::get('admin/tareas/todo-el-historial', function () use ($userModel, $cronController) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $cronController->showStories();
});

Router::post('admin/tareas/save-template', function () use ($userModel, $templateCrontroller) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $templateCrontroller->saveTemplate();
});

Router::post('admin/tareas/delete-template/:name', function ($name) use ($userModel, $templateCrontroller) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $templateCrontroller->deleteTemplate($name);
});

Router::get('admin/ver/plantilla/:template', function ($template) use ($userModel, $templateCrontroller) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $templateCrontroller->showTemplate($template);
});

Router::get('admin/pre-vista/plantilla/:template', function ($template) use ($userModel, $templateCrontroller) {
    RoleMiddleware::handle($userModel, ['owner', 'admin']);
    return $templateCrontroller->showPreViewTemplate($template);
});
Router::dispatch('views/errors/404');