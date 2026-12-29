<?php
declare(strict_types=1);

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
if (!function_exists('formError')) {
    function formError(string $key): string
    {
        $error = $_SESSION['_errors'][$key] ?? '';

        if (is_array($error)) {
            $error = $error[0] ?? '';
        }

        return e((string) $error);
    }
}

if (!function_exists('old')) {
    function old(string $key): string
    {
        $value = $_SESSION['_old'][$key] ?? '';

        if (is_array($value)) {
            $value = $value[0] ?? '';
        }

        return e((string) $value);
    }
}
if (!function_exists('message')) {
    function message(string $type): string
    {
        $msg = $_SESSION['_message'][$type] ?? '';

        // Por si algún día llega un array en vez de string
        if (is_array($msg)) {
            $msg = $msg[0] ?? '';
        }

        return e((string) $msg);
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Genera un token CSRF nuevo en cada llamada.
     * NO lo guarda en sesión.
     *
     * Para validarlo, guarda el valor tú mismo:
     *   $token = csrf_token();
     *   $_SESSION['_csrf'] = $token;
     */
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }
}

if (!function_exists('csrf_field')) {
    /**
     * <input hidden> con el token CSRF.
     * Uso: <?= csrf_field() ?>
     *
     * Genera un token nuevo en cada llamada. Si quieres reutilizar
     * el mismo token para validar en el POST, guárdalo en sesión:
     *
     *   $token = csrf_token();
     *   $_SESSION['_csrf'] = $token;
     *
     *   // Y en la vista:
     *   <?= csrf_field($token) ?>
     */
    function csrf_field(?string $token = null): string
    {
        $token = $token ?? csrf_token();
        return '<input type="hidden" name="_csrf" value="' . e($token) . '">';
    }
}

if (!function_exists('backWith')) {
    function backWith(array $message = [], int $status = 302)
    {
        unset($_SESSION['_message']);
        if (!empty($message['message']) && is_array($message['message'])) {
            $_SESSION['_message'] = $message['message'];
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        http_response_code($status);
        header("Location: {$referer}");
        exit;
    }
}

if (!function_exists('backUrl')) {
    function backUrl()
    {
        return $_SERVER['HTTP_REFERER'];
    }
}


if (!function_exists('view')) {
    function view(string $path, array $datas = [])
    {
        if (!empty($datas)) {
            extract($datas, EXTR_SKIP);
        }

        ob_start();
        try {
            include dirname(__DIR__, 1) . '/views/' . $path . '.php';
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        return ob_get_clean();
    }
}


if (!function_exists('stop')) {
    function stop(mixed $value)
    {
        echo '<pre>';
        var_dump($value);
        echo '</pre>';
        //print_r($value);
        die;
    }
}

if (!function_exists('base_url')) {
    /**
     * URL base del proyecto, tomada de APP_URL en .env.
     * Ej: APP_URL=https://midominio.com
     *     APP_URL=https://midominio.com/miapp
     *
     * Si APP_URL no está definida, cae a detección automática.
     */
    function base_url(): string
    {
        $appUrl = getenv('APP_URL');

        if ($appUrl !== null && $appUrl !== '') {
            return rtrim($appUrl, '/');
        }

        // Fallback: detección automática
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');

        return $scheme . '://' . $host . $base;
    }
}

if (!function_exists('url')) {
    /**
     * URL absoluta a una ruta interna.
     * Uso: url('/login')     → https://midominio.com/login
     *      url('/dashboard') → https://midominio.com/dashboard
     */
    function url(string $path = '/'): string
    {
        return base_url() . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    /**
     * URL a un asset estático.
     * Uso: asset('css/app.css') → https://midominio.com/css/app.css
     *      asset('js/app.js')   → https://midominio.com/js/app.js
     *
     * Asume que public/ es el docroot del servidor,
     * o que los assets viven directamente en la raíz web.
     */
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}


if (!function_exists('minutes')) {
    /**
     * Convert minutes to seconds
     * @param int $min
     * @return int
     */
    function minutes(int $min): int
    {
        return $min * 60;
    }
}

if (!function_exists('toInitials')) {
    /**
     * Summary of toInitials, only return the initials of the name
     * @param string $name
     * @return string
     */
    function toInitials(string $name): string
    {
        return implode('', array_map(
            fn($word) => mb_strtoupper(mb_substr($word, 0, 1)),
            array_filter(explode(' ', trim($name)))
        ));
    }
}

if (!function_exists('debug_log')) {
    function debug_log(mixed $value, ?string $label = null): void
    {
        $prefix = $label !== null ? "[{$label}] " : '';

        if (is_array($value) || is_object($value)) {
            error_log($prefix . print_r($value, true));
        } else {
            error_log($prefix . var_export($value, true));
        }
    }
}

if (!function_exists('maskEmail')) {
    function maskEmail(string $email): string
    {
        [$local, $domain] = explode('@', $email, 2) + ['', ''];
        $visible = mb_substr($local, 0, 2);
        return $visible . '***@' . $domain;
    }
}