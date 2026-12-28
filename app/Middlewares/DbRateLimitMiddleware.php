<?php
declare(strict_types=1);

namespace App\Middlewares;

use PDO;
class DbRateLimitMiddleware
{
    /**
     * Verifica y registra un hit para el bucket.
     * Corta con 429 si se excede el límite.
     */
    public static function handle(PDO $PDO, string $key, int $max, int $windowSec): void
    {
        $now = time();
        $since = $now - $windowSec;

        // Limpieza probabilística (1 de cada 100 requests)
        if (random_int(1, 100) === 1) {
            $PDO->prepare('DELETE FROM rate_limits WHERE hit_at < ?')
                ->execute([$now - 86400]);
        }

        $stmt = $PDO->prepare(
            'SELECT COUNT(*) AS total, MIN(hit_at) AS oldest
             FROM rate_limits
             WHERE bucket_key = ? AND hit_at > ?'
        );
        $stmt->execute([$key, $since]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $count = (int) ($row['total'] ?? 0);
        $oldest = (int) ($row['oldest'] ?? 0);

        if ($count >= $max) {
            $retryAfter = max(1, ($oldest + $windowSec) - $now);
            $minutes = (int) ceil($retryAfter / 60);

            if (!headers_sent()) {
                http_response_code(429);
                header('Retry-After: ' . $retryAfter);
            }

            $GLOBALS['log_middleware']->warning('dbRateLimit: demaciados intentos.', [
                'user_ip' => self::clientIp()
            ]);

            backWith([
                'message' => [
                    'error' => "Demasiados intentos. Probá de nuevo en {$minutes} minuto(s)."
                ]
            ], 429);
            exit;
        }

        $PDO->prepare('INSERT IGNORE INTO rate_limits (bucket_key, hit_at) VALUES (?, ?)')
            ->execute([$key, $now]);
    }

    /**
     * Limpia todos los hits de un bucket (ej. login exitoso).
     */
    public static function reset(PDO $PDO, string $key): void
    {
        $PDO->prepare('DELETE FROM rate_limits WHERE bucket_key = ?')
            ->execute([$key]);
    }

    /**
     * Devuelve la IP real del cliente respetando proxies de confianza.
     */
    public static function clientIp(): string
    {
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            return $_SERVER['HTTP_CF_CONNECTING_IP'];
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = array_map('trim', explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']));
            return $ips[0];
        }
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
}


/* 

DbRateLimitMiddleware::handle($this->db, 'resend:email:' . $email, 3, 3600);
// Máximo 10 reenvíos por IP cada hora
DbRateLimitMiddleware::handle($this->db, 'resend:ip:' . $ip, 10, 3600);





CREATE TABLE rate_limits (
    bucket_key VARCHAR(191) NOT NULL,
    hit_at     INT UNSIGNED NOT NULL,
    PRIMARY KEY (bucket_key, hit_at),
    KEY idx_hit_at (hit_at)
) ENGINE=InnoDB;
*/