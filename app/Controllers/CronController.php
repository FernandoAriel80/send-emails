<?php
declare(strict_types=1);


namespace App\Controllers;

use App\Middlewares\CsrfMiddleware;
use App\Services\CronService;
use App\Services\TemplateService;
use RuntimeException;
use Utils\Controller;
use Utils\Validator;
use Utils\ValidatorException;

class CronController extends Controller
{

    public function __construct(private CronService $cronService, private TemplateService $templateService)
    {
    }
    public function index()
    {
        try {

            $schedules = $this->cronService->getLastSchedules();
            $stories = $this->cronService->getLastStories();

            return $this->view('admin/crons-panel', [
                'schedules' => $schedules,
                'stories' => $stories
            ]);

        } catch (RuntimeException $e) {
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function showSchedules()
    {
        try {
            $page = (int) $_GET['page'] ?? 1;
            $schedules = $this->cronService->getAllSchedules($page);

            return $this->view('admin/components/cron/all-schedules', [
                'schedules' => $schedules
            ]);
        } catch (RuntimeException $e) {
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }
    public function showStories()
    {
        try {

            $page = (int) $_GET['page'] ?? 1;
            $stories = $this->cronService->getAllStories($page);

            return $this->view('admin/components/cron/all-stories', [
                'stories' => $stories
            ]);

        } catch (RuntimeException $e) {
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }
    public function showCreate()
    {
        try {
            $templates = $this->templateService->listCustomTemplates();

            return $this->view('admin/components/cron/create-crons', [
                'templates' => $templates
            ]);
        } catch (RuntimeException $e) {
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function showUpdate($id)
    {
        try {

            $schedule = $this->cronService->getScheduleById($id);
            $templates = $this->templateService->listCustomTemplates();

            return $this->view('admin/components/cron/update-crons', [
                'schedule' => $schedule,
                'templates' => $templates
            ]);

        } catch (RuntimeException $e) {
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function showHistory($id)
    {

        try {
            $history = $this->cronService->getHistoryById($id);

            return $this->view('admin/components/cron/history-info', [
                'history' => $history
            ]);
        } catch (RuntimeException $e) {
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function active($id)
    {
        CsrfMiddleware::handle();

        try {
            $this->cronService->active($id);

            backWith([
                'message' => [
                    'success' => 'cronograma actualizado'
                ]
            ]);
        } catch (RuntimeException $e) {

            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function createSchedules()
    {
        CsrfMiddleware::handle();

        try {
            $dataForm = [
                'subject' => trim($_POST['subject'] ?? ''),
                'template' => $_POST['template'] ?? 'default',
                'body' => $_POST['template'] == 'default' ? trim($_POST['body']) : null,
                'send_time' => trim($_POST['send_time'] ?? ''),
                'days_of_week' => $_POST['days'] ?? [],
            ];

            $this->validate('createSchedules', $dataForm);

            $id = $this->cronService->createSchedules($dataForm);

            return $this->redirectWith("/admin/actualizar/tarea/$id", [
                'message' => [
                    'success' => 'Cronograma creado exitosamente'
                ]
            ]);

        } catch (ValidatorException $e) {

            return $this->backWith([
                'old' => $dataForm,
                'errors' => $e->getErrors(),
                'message' => [
                    'error' => 'Error de validación de formulario'
                ]
            ]);

        } catch (RuntimeException $e) {

            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function createSchedulesResipients($id)
    {
        CsrfMiddleware::handle();

        try {
            $dataForm = [
                'recipient_name' => trim($_POST['recipient_name'] ?? ''),
                'recipient' => trim($_POST['recipient'] ?? ''),
            ];

            $this->validate('createSchedulesResipients', $dataForm);

            $this->cronService->createSchedulesResipients($id, $dataForm);

            return $this->backWith([
                'message' => [
                    'success' => 'Cronograma creado exitosamente'
                ]
            ]);

        } catch (ValidatorException $e) {

            return $this->backWith([
                'old' => $dataForm,
                'errors' => $e->getErrors(),
                'message' => [
                    'error' => 'Error de validación de formulario'
                ]
            ]);

        } catch (RuntimeException $e) {

            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function deleteEmail($id)
    {
        CsrfMiddleware::handle();

        try {
            $this->cronService->deleteEmail($id);
            return backWith([
                'message' => [
                    'success' => 'Correo eliminado con exito.'
                ]
            ]);
        } catch (RuntimeException $e) {
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }


    public function updateSchedule($id)
    {
        CsrfMiddleware::handle();

        try {
            $dataForm = [
                'subject' => trim($_POST['subject'] ?? ''),
                'template' => $_POST['template'] ?? 'default',
                'body' => $_POST['template'] == 'default' ? trim($_POST['body']) : null,
                'send_time' => substr(trim($_POST['send_time'] ?? ''), 0, 5),
                'days_of_week' => $_POST['days'] ?? [],
            ];

            $this->validate('createSchedules', $dataForm);


            $this->cronService->updateSchedule($id, $dataForm);

            return $this->backWith([
                'message' => [
                    'success' => 'Cronograma actualizado exitosamente'
                ]
            ]);
        } catch (RuntimeException $e) {
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }


    private function validate(string $type, $data)
    {

        $errors = [];

        if ($type === 'createSchedules') {
            foreach ($data as $key => $value) {

                switch ($key) {
                    case 'subject':
                        if (!Validator::required($value)) {
                            $errors[$key] = 'El asunto es requerido.';
                        }
                        break;

                    case 'body':
                        if (!Validator::required($value) && Validator::same($data['template'], 'default')) {
                            $errors[$key] = 'La descripción es requerido.';
                        }
                        break;

                    case 'send_time':
                        if (!Validator::required($value)) {
                            $errors[$key] = 'La hora es requerido.';
                            break;
                        }
                        if (!Validator::dateFormat($value, 'H:i')) {
                            $errors[$key] = 'La hora tiene que ser de formato valido.';
                            break;
                        }
                        break;
                    case 'days_of_week':
                        if (!Validator::required($value)) {
                            $errors[$key] = 'El dia es requerido.';
                            break;

                        }
                        if (!Validator::allIn($value, ['1', '2', '3', '4', '5', '6', '7'])) {
                            $errors[$key] = 'El dia tiene que ser una de las opciones disponibles.';
                            break;
                        }
                        break;
                    default:
                        # code...
                        break;
                }

            }
        }

        if ($type === 'createSchedulesResipients') {
            foreach ($data as $key => $value) {
                switch ($key) {
                    case 'recipient':
                        if (!Validator::required($value)) {
                            $errors[$key] = 'El correo es requerido.';
                            break;
                        }
                        if (!Validator::email($value)) {
                            $errors[$key] = 'El correo tiene que ser valido.';
                            break;
                        }
                        break;
                    case 'recipient_name':
                        if (!Validator::alphaSpace($value) && Validator::required($value)) {
                            $errors[$key] = 'El nombre tiene que ser solo letras y espacios.';
                        }
                        break;

                    default:
                        # code...
                        break;
                }
            }
        }

        if (!empty($errors)) {
            throw new ValidatorException($errors);
        }
    }
}