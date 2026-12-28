<?php
declare(strict_types=1);

namespace App\Middlewares;
class SessionRateLimitMiddleware
{
    /**
     * Summary of handle 
     * RateLimitMiddleware::handle('resend:email:' . strtolower($userEmail), 3, 3600);
     * RateLimitMiddleware::handle('resend:ip:' . $_SERVER['REMOTE_ADDR'], 10, 3600);
     * @param string $key
     * @param int $max
     * @param int $windowSec
     * @return void
     */
    public static function handle(string $key, int $max, int $windowSec): void
    {
        $now = time();

        $hits = $_SESSION['_rl'][$key] ?? [];

        $hits = array_values(array_filter($hits, fn($t) => $t > $now - $windowSec));

        if (count($hits) >= $max) {
            $retry = max(0, ($hits[0] + $windowSec) - $now);
            header('Retry-After: ' . $retry);
            $GLOBALS['log_middleware']->warning('sessionRateLimit: demaciados intentos.');
            backWith([
                'message' => [
                    'error' => 'Demasiados intentos. Probá de nuevo en ' . (int) ($retry / 60) . ' minutos.'
                ]
            ], 429);
        }

        $hits[] = $now;
        $_SESSION['_rl'][$key] = $hits;
    }
}

/* 
RateLimitMiddleware::handle('resend:email:' . strtolower($userEmail), 3, 3600);
RateLimitMiddleware::handle('resend:ip:' . $_SERVER['REMOTE_ADDR'], 10, 3600); */