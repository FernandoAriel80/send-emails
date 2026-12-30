<?php
declare(strict_types=1);

namespace App\Services;

use RuntimeException;
use Utils\Str;

class TemplateService
{
    private string $dir = __DIR__ . '/../../views/email/templates';
    public function save($name, $file)
    {
        if (!is_dir($this->dir)) {
            mkdir($this->dir, 0775, true);
        }


        $destination = $this->dir . '/' . $name . '.html';
        if (file_exists($destination))
            throw new RuntimeException('Ya existe una plantilla con ese nombre.');

        if (!move_uploaded_file($file['tmp_name'], $destination))
            throw new RuntimeException('No se pudo guardar el archivo.');
    }

    public function listCustomTemplates(): array
    {
        if (!is_dir($this->dir)) {
            return [];
        }

        $files = glob($this->dir . '/*.html');
        $templates = [];

        foreach ($files as $file) {
            $templates[] = [
                'name' => pathinfo($file, PATHINFO_FILENAME), // sin extensión
                'file' => basename($file),                     // con extensión
                'size' => filesize($file),
                'modified' => date('Y-m-d H:i:s', filemtime($file)),
            ];
        }

        return $templates;
    }

    public function deleteTemplate($name)
    {
        $destination = $this->dir . '/' . $name . '.html';
        if (!is_file($destination))
            throw new RuntimeException('La plantilla no existe.');

        if (!unlink($destination))
            throw new RuntimeException('No se pudo eliminar la plantilla.');
    }
}