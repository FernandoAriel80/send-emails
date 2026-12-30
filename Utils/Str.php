<?php
declare(strict_types=1);

namespace Utils;

class Str
{

    /**
     * Caracteres alfanuméricos para random().
     * Equivalente al charset por defecto de Laravel.
     */
    private const RANDOM_CHARS = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

    /**
     * Genera una cadena aleatoria criptográficamente segura.
     *
     * @param int $length Longitud de la cadena
     * @return string
     */
    public static function random(int $length = 16): string
    {
        if ($length < 1) {
            throw new \InvalidArgumentException('La longitud debe ser mayor que 0');
        }

        $chars = self::RANDOM_CHARS;
        $max = strlen($chars) - 1;
        $out = '';

        for ($i = 0; $i < $length; $i++) {
            $out .= $chars[random_int(0, $max)];
        }

        return $out;
    }


    /**
     * Genera un nombre de archivo aleatorio conservando la extensión.
     *
     * @param string $originalName Nombre original (ej: "mi foto.JPG")
     * @param int    $length       Longitud del nombre base
     * @return string
     */
    public static function randomFilename(string $originalName, int $length = 32): string
    {
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $name = self::random($length);

        return $ext === '' ? $name : "{$name}.{$ext}";
    }


    public static function slug(string $value, string $separator = '-'): string
    {
        // Transliterar caracteres no ASCII a ASCII (ñ → n, á → a, etc.)
        $value = self::ascii($value);

        // Reemplazar todo lo que no sea letra/número por el separador
        $value = preg_replace('/[^a-zA-Z0-9]+/', $separator, $value);

        // Quitar separadores al inicio y al final
        return strtolower(trim($value, $separator));
    }

    /**
     * Translitera caracteres UTF-8 a su equivalente ASCII.
     * "café" → "cafe", "ñandú" → "nandu"
     */
    public static function ascii(string $value): string
    {
        $map = [
            'á' => 'a',
            'à' => 'a',
            'ä' => 'a',
            'â' => 'a',
            'ã' => 'a',
            'å' => 'a',
            'é' => 'e',
            'è' => 'e',
            'ë' => 'e',
            'ê' => 'e',
            'í' => 'i',
            'ì' => 'i',
            'ï' => 'i',
            'î' => 'i',
            'ó' => 'o',
            'ò' => 'o',
            'ö' => 'o',
            'ô' => 'o',
            'õ' => 'o',
            'ú' => 'u',
            'ù' => 'u',
            'ü' => 'u',
            'û' => 'u',
            'ñ' => 'n',
            'ç' => 'c',
            'ý' => 'y',
            'ÿ' => 'y',
            'Á' => 'A',
            'À' => 'A',
            'Ä' => 'A',
            'Â' => 'A',
            'Ã' => 'A',
            'Å' => 'A',
            'É' => 'E',
            'È' => 'E',
            'Ë' => 'E',
            'Ê' => 'E',
            'Í' => 'I',
            'Ì' => 'I',
            'Ï' => 'I',
            'Î' => 'I',
            'Ó' => 'O',
            'Ò' => 'O',
            'Ö' => 'O',
            'Ô' => 'O',
            'Õ' => 'O',
            'Ú' => 'U',
            'Ù' => 'U',
            'Ü' => 'U',
            'Û' => 'U',
            'Ñ' => 'N',
            'Ç' => 'C',
            'Ý' => 'Y',
        ];

        $value = strtr($value, $map);

        // Quitar cualquier otro carácter multibyte que quede
        return preg_replace('/[^\x20-\x7E]/', '', $value);
    }


    /**
     * Genera un UUID v4.
     */
    public static function uuid4(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40); // versión 4
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80); // variante RFC 4122

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /**
     * Sanitiza el nombre de un archivo (sin extensión)
     * dejando solo caracteres alfanuméricos, guion y guion bajo.
     *
     * @param string $field Nombre del campo en $_FILES.
     * @return string El nombre sanitizado.
     */
    public static function sanitizeFileName(string $field): string
    {
        $baseName = pathinfo($_FILES[$field]['name'], PATHINFO_FILENAME);
        return preg_replace('/[^a-zA-Z0-9_-]+/', '_', $baseName);
    }

    /**
     * Enmascara parte de un string (útil para emails, tarjetas, etc.).
     * Str::mask("juan@example.com", 2, 5) → "ju*****ple.com"
     */
    public static function mask(
        string $value,
        int $start = 0,
        ?int $length = null,
        string $mask = '*'
    ): string {
        $chars = mb_str_split($value);
        $total = count($chars);

        $length = $length ?? ($total - $start);

        for ($i = $start; $i < $start + $length && $i < $total; $i++) {
            $chars[$i] = $mask;
        }

        return implode('', $chars);
    }


    public static function password(int $length = 16): string
    {
        if ($length < 8) {
            throw new \InvalidArgumentException('La contraseña debe tener al menos 4 caracteres');
        }

        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $digits = '0123456789';
        $symbols = '!@#$%^&*()-_=+[]{};:,.<>?';
        $all = $lower . $upper . $digits . $symbols;

        $password = [
            $lower[random_int(0, strlen($lower) - 1)],
            $upper[random_int(0, strlen($upper) - 1)],
            $digits[random_int(0, strlen($digits) - 1)],
            $symbols[random_int(0, strlen($symbols) - 1)],
        ];

        for ($i = 4; $i < $length; $i++) {
            $password[] = $all[random_int(0, strlen($all) - 1)];
        }

        // Mezclar para que los obligatorios no queden al principio
        shuffle($password);

        return implode('', $password);
    }


    /* Se genera un token de algun rango: 32 , 64 */

    public static function generateToken($range = 32)
    {
        return bin2hex(random_bytes(!isset($range) ? 32 : $range));
    }

    public static function normalizeName(string $name): string
    {
        $name = trim($name ?? '');
        $name = preg_replace('/\s+/u', ' ', $name);
        return mb_strtolower($name, 'UTF-8');
    }

    public static function stringToJson(?string $string): string
    {
        if ($string === null || trim($string) === '') {
            return json_encode([]);
        }

        $result = [];
        foreach (explode(',', $string) as $pair) {
            $parts = explode(':', $pair, 2);

            if (count($parts) !== 2) {
                continue;
            }

            $key = trim($parts[0]);
            $value = trim($parts[1]);

            if ($key === '' || $value === '') {
                continue;
            }
            $result[$key] = $value;
        }
        return json_encode($result, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }


    public static function jsonToString(?string $json): string
    {
        $data = json_decode($json ?? '', true);
        if (!is_array($data)) {
            return '';
        }

        $pairs = [];
        foreach ($data as $key => $value) {
            if (!is_scalar($value)) {
                continue;
            }
            $pairs[] = $key . ':' . $value;
        }
        return implode(',', $pairs);
    }

    /**
     * Convierte un array asociativo (o lista de pares) a JSON.
     *
     * Acepta:
     *  - array asociativo: ['clave' => 'valor', ...]
     *  - array de pares:   [['clave', 'valor'], ...] o [['key' => 'clave', 'value' => 'valor'], ...]
     *  - array de strings "clave:valor": ['clave:valor', ...]
     */
    public static function arrayToJson(?array $array): string
    {
        if ($array === null || $array === []) {
            return json_encode([]);
        }

        $result = [];

        foreach ($array as $key => $item) {
            // Caso 1: array asociativo simple ['clave' => 'valor']
            if (is_string($key)) {
                $k = trim($key);
                $v = is_scalar($item) ? trim((string) $item) : '';
                if ($k !== '' && $v !== '') {
                    $result[$k] = $v;
                }
                continue;
            }

            // Caso 2: elemento es array de par ['clave', 'valor']
            if (is_array($item)) {
                // 2a: ['clave', 'valor'] (índices 0 y 1)
                if (array_key_exists(0, $item) && array_key_exists(1, $item)) {
                    $k = trim((string) $item[0]);
                    $v = trim((string) $item[1]);
                    if ($k !== '' && $v !== '') {
                        $result[$k] = $v;
                    }
                    continue;
                }

                // 2b: ['key' => 'clave', 'value' => 'valor']
                if (array_key_exists('key', $item) && array_key_exists('value', $item)) {
                    $k = trim((string) $item['key']);
                    $v = trim((string) $item['value']);
                    if ($k !== '' && $v !== '') {
                        $result[$k] = $v;
                    }
                    continue;
                }

                continue;
            }

            // Caso 3: string "clave:valor"
            if (is_string($item)) {
                $parts = explode(':', $item, 2);
                if (count($parts) !== 2) {
                    continue;
                }
                $k = trim($parts[0]);
                $v = trim($parts[1]);
                if ($k !== '' && $v !== '') {
                    $result[$k] = $v;
                }
            }
        }

        return json_encode($result, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Convierte un JSON (string) a array asociativo.
     *
     * - Si el JSON es inválido, devuelve [].
     * - Si el JSON es un objeto, devuelve array asociativo.
     * - Si el JSON es una lista, la devuelve tal cual (array indexado).
     */
    public static function jsonToArray(?string $json): array
    {
        if ($json === null || trim($json) === '') {
            return [];
        }

        $decoded = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [];
        }

        if (!is_array($decoded)) {
            return [];
        }

        return $decoded;
    }

}