<?php
declare(strict_types=1);

namespace Utils;

class Controller
{

    protected function json(array $data, int $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }


    protected function view(string $path, array $data = [], string $extension = 'php')
    {

        if (!empty($data)) {
            extract($data, EXTR_SKIP);
        }

        $path = dirname(__DIR__, 1) . "/views/{$path}.{$extension}";

        if (file_exists($path)) {
            ob_start();
            try {
                include $path;
                $this->sessionReset();
            } catch (\Throwable $th) {
                ob_clean();
                throw $th;
            }
            return ob_get_clean();
        }

    }

    protected function redirect(string $url, int $status = 302)
    {
        http_response_code($status);
        header("Location: {$url}");
        exit;
    }

    protected function redirectWith(string $url, array $message = [])
    {
        $this->sessionReset();

        if (!empty($message['message']) && is_array($message['message'])) {
            $_SESSION['_message'] = $message['message'];
        }
        $this->redirect($url);
    }

    protected function back()
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $this->redirect($referer);
    }

    protected function backWith(array $data = [])
    {
        $this->sessionReset();

        if (!empty($data['old']) && is_array($data['old'])) {
            $_SESSION['_old'] = $data['old'];
        }

        if (!empty($data['errors']) && is_array($data['errors'])) {
            $_SESSION['_errors'] = $data['errors'];
        }

        if (!empty($data['message']) && is_array($data['message'])) {
            $_SESSION['_message'] = $data['message'];
        }

        $this->back();
        //session_destroy();
    }

    private function sessionReset()
    {
        unset($_SESSION['_errors'], $_SESSION['_old'], $_SESSION['_message']);
    }
}