<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\TemplateService;
use RuntimeException;
use Utils\Controller;
use Utils\Str;
use Utils\Validator;
use Utils\ValidatorException;

class TemplateController extends Controller
{

    public function __construct(private TemplateService $templateService)
    {
    }

    public function showTemplate($template)
    {
        return $this->view('admin/components/cron/preview-template', [
            'template' => $template
        ]);
    }

    public function showPreViewTemplate($template)
    {
        return $this->view("email/templates/{$template}", extension: 'html');
    }

    public function saveTemplate()
    {
        try {
            $file = $_FILES['template_file'];
            $this->validate('createTemplate', $file);

            $name = Str::sanitizeFileName('template_file');
            $this->templateService->save($name, $file);

            return $this->backWith(['message' => ['success' => 'Plantilla subida correctamente.']]);

        } catch (RuntimeException $e) {
            return $this->backWith([
                'message' => [
                    'error' => $e->getMessage()
                ]
            ]);
        }
    }

    public function deleteTemplate($name)
    {
        try {
            $name = Str::normalizeName($name);
            $this->templateService->deleteTemplate($name);
            return $this->backWith(['message' => ['success' => 'Plantilla eliminada correctamente.']]);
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
        if ($type === 'createTemplate') {
            if (!Validator::required($data)) {
                $errors['template_file'] = 'El archivo es requerido.';
            }
            if (!Validator::file('template_file')) {
                $errors['template_file'] = 'No se recibió el archivo.';
            }
            if (!Validator::mimes('template_file', ['html'])) {
                $errors['template_file'] = 'Solo se permiten archivos .html.';
            }
            if (!Validator::mimetypes('template_file', ['text/html'])) {
                $errors['template_file'] = 'El archivo no es un HTML válido.';
            }
            if (!Validator::maxSize('template_file', 512)) {
                $errors['template_file'] = 'El archivo supera el tamaño máximo permitido (512 KB).';
            }
            if (!Validator::fileSafeName('template_file')) {
                $errors['template_file'] = 'Nombre de archivo inválido.';
            }
        }


        if (!empty($errors)) {
            throw new ValidatorException($errors);
        }
    }
}