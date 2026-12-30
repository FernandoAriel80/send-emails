<?php
declare(strict_types=1);

namespace Utils;

class Validator
{
    /**
     * Determina si el valor recibido es null.
     *
     * Se utiliza como método auxiliar interno para evitar que los
     * demás validadores procesen valores nulos.
     *
     * @param mixed $value Valor que se desea comprobar.
     * @return bool True si el valor es null, false en caso contrario.
     */
    private static function isNull($value): bool
    {
        return $value === null;
    }

    /**
     * Valida que un campo contenga un valor obligatorio.
     *
     * Rechaza valores null, cadenas vacías o compuestas únicamente
     * por espacios en blanco y arrays sin elementos.
     *
     * @param mixed $value Valor que se desea validar.
     * @return bool True si el valor contiene información, false en caso contrario.
     */
    public static function required($value): bool
    {
        if ($value === null) {
            return false;
        }
        if (is_string($value) && trim($value) === '') {
            return false;
        }
        if (is_array($value) && count($value) === 0) {
            return false;
        }
        return true;
    }

    /**
     * Valida que el valor recibido sea una cadena de texto.
     *
     * Primero descarta los valores null y luego comprueba que
     * el tipo de dato corresponda a string.
     *
     * @param mixed $value Valor que se desea validar.
     * @return bool True si el valor es una cadena, false en caso contrario.
     */
    public static function string($value): bool
    {
        if (self::isNull($value))
            return false;
        return is_string($value);
    }

    /**
     * Valida que el valor recibido represente un número entero válido.
     *
     * Utiliza FILTER_VALIDATE_INT para comprobar que el valor
     * pueda interpretarse como un entero sin parte decimal.
     *
     * @param mixed $value Valor que se desea validar.
     * @return bool True si representa un entero válido, false en caso contrario.
     */
    public static function integer($value): bool
    {
        if (self::isNull($value))
            return false;
        return filter_var($value, FILTER_VALIDATE_INT) !== false;
    }

    /**
     * Valida que el valor recibido sea numérico.
     *
     * Acepta números enteros y decimales, tanto en formato numérico
     * como en cadenas que puedan interpretarse como números.
     *
     * @param mixed $value Valor que se desea validar.
     * @return bool True si el valor es numérico, false en caso contrario.
     */
    public static function numeric($value): bool
    {
        if (self::isNull($value))
            return false;
        return is_numeric($value);
    }

    /**
     * Valida que el valor respete un formato numérico decimal.
     *
     * Permite números positivos y negativos, con una parte entera
     * obligatoria y una parte decimal opcional separada por un punto.
     *
     * @param mixed $value Valor que se desea validar.
     * @return bool True si cumple con el formato decimal, false en caso contrario.
     */
    public static function decimal($value): bool
    {
        if (self::isNull($value))
            return false;
        return (bool) preg_match('/^-?\d+(\.\d+)?$/', (string) $value);
    }

    /**
     * Valida que el valor corresponda a una representación booleana.
     *
     * Acepta los valores true, false, 0, 1, '0' y '1',
     * utilizando comparación estricta para evitar conversiones implícitas.
     *
     * @param mixed $value Valor que se desea validar.
     * @return bool True si representa un valor booleano permitido, false en caso contrario.
     */
    public static function boolean($value): bool
    {
        if (self::isNull($value))
            return false;
        return in_array($value, [true, false, 0, 1, '0', '1'], true);
    }

    /**
     * Valida que el valor recibido sea un array.
     *
     * Comprueba el tipo de dato sin evaluar la cantidad de elementos
     * que contiene el array.
     *
     * @param mixed $value Valor que se desea validar.
     * @return bool True si el valor es un array, false en caso contrario.
     */
    public static function array($value): bool
    {
        if (self::isNull($value))
            return false;
        return is_array($value);
    }

    /**
     * Valida que un número tenga una cantidad exacta de decimales.
     *
     * Permite configurar la cantidad de posiciones decimales y el
     * separador utilizado. También admite valores negativos.
     *
     * @param mixed $value Valor numérico que se desea validar.
     * @param int $decimals Cantidad exacta de decimales requerida.
     * @param string $separator Separador utilizado entre la parte entera y decimal.
     * @return bool True si cumple con la precisión indicada, false en caso contrario.
     */
    public static function decimalPrecision($value, int $decimals = 2, string $separator = '.'): bool
    {
        if (self::isNull($value))
            return false;
        if (!is_string($value) && !is_numeric($value)) {
            return false;
        }
        $sep = preg_quote($separator, '/');
        $pattern = '/^-?\d+' . $sep . '\d{' . $decimals . '}$/';
        return (bool) preg_match($pattern, (string) $value);
    }

    /**
     * Valida números decimales considerando formatos numéricos localizados.
     *
     * Permite configurar la cantidad exacta de decimales, el separador
     * decimal y el separador de miles. Admite valores negativos y
     * comprueba que la estructura de los separadores sea válida.
     *
     * @param mixed $value Valor numérico que se desea validar.
     * @param int $decimals Cantidad exacta de posiciones decimales.
     * @param string $decimalSep Separador utilizado para los decimales.
     * @param string $thousandSep Separador utilizado para los miles.
     * @return bool True si respeta el formato configurado, false en caso contrario.
     */
    public static function decimalPrecisionLocalized(
        $value,
        int $decimals = 2,
        string $decimalSep = '.',
        string $thousandSep = ''
    ): bool {
        if (self::isNull($value))
            return false;
        if (!is_string($value) && !is_numeric($value)) {
            return false;
        }

        $dec = preg_quote($decimalSep, '/');
        $tho = $thousandSep !== '' ? preg_quote($thousandSep, '/') : null;

        $integerPart = $tho
            ? '-?\d{1,3}(?:' . $tho . '\d{3})\*|-?\d+'
            : '-?\d+';

        $pattern = '/^(?:' . $integerPart . ')' . $dec . '\d{' . $decimals . '}$/';
        return (bool) preg_match($pattern, (string) $value);
    }

    /**
     * Valida que una descripción no contenga caracteres de control.
     *
     * Detecta caracteres no imprimibles que pueden interferir
     * con el procesamiento, almacenamiento o visualización del texto.
     *
     * @param mixed $value Descripción que se desea validar.
     * @return int|false Resultado de preg_match: 1 si encuentra caracteres prohibidos,
     *                   0 si no encuentra ninguno y false si ocurre un error.
     */
    public function description($value)
    {
        if (self::isNull($value))
            return false;
        return preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $value);
    }

    /**
     * Valida que un nombre contenga únicamente caracteres permitidos.
     *
     * La expresión regular está preparada para trabajar con letras
     * Unicode y contempla marcas diacríticas, espacios, apóstrofes,
     * guiones y puntos según el patrón definido.
     *
     * @param mixed $value Nombre que se desea validar.
     * @return bool True si coincide con el patrón establecido, false en caso contrario.
     */
    public static function name($value)
    {
        if (self::isNull($value))
            return false;
        return self::regex($value, "/^[\pL\pM]\(?:[\pL\pM'\\-\\.\x20]*[\pL\pM])?$/u");
    }

    /**
     * Valida que el valor tenga una estructura de correo electrónico válida.
     *
     * Utiliza el filtro nativo de PHP para comprobar el formato
     * de la dirección, sin verificar si el buzón existe realmente.
     *
     * @param mixed $value Dirección de correo electrónico que se desea validar.
     * @return bool True si el formato es válido, false en caso contrario.
     */
    public static function email($value): bool
    {
        if (self::isNull($value))
            return false;
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Valida que el valor tenga una estructura de URL reconocida por PHP.
     *
     * Comprueba el formato de la dirección, pero no verifica
     * que el recurso exista o que el servidor sea accesible.
     *
     * @param mixed $value URL que se desea validar.
     * @return bool True si la URL tiene un formato válido, false en caso contrario.
     */
    public static function url($value): bool
    {
        if (self::isNull($value))
            return false;
        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Valida que el valor corresponda a una dirección IP válida.
     *
     * Utiliza el filtro nativo de PHP para reconocer direcciones
     * IPv4 e IPv6.
     *
     * @param mixed $value Dirección IP que se desea validar.
     * @return bool True si la dirección IP es válida, false en caso contrario.
     */
    public static function ip($value): bool
    {
        if (self::isNull($value))
            return false;
        return filter_var($value, FILTER_VALIDATE_IP) !== false;
    }

    /**
     * Valida que el valor tenga la estructura estándar de un UUID.
     *
     * Comprueba la presencia de los cinco bloques hexadecimales
     * separados por guiones, sin distinguir entre mayúsculas y minúsculas.
     *
     * @param mixed $value Identificador UUID que se desea validar.
     * @return bool True si respeta la estructura del UUID, false en caso contrario.
     */
    public static function uuid($value): bool
    {
        if (self::isNull($value))
            return false;
        return (bool) preg_match(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            (string) $value
        );
    }

    /**
     * Valida que el contenido recibido sea una estructura JSON correctamente formada.
     *
     * Intenta decodificar el valor y comprueba el resultado mediante
     * el estado de error del decodificador de PHP.
     *
     * @param mixed $value Contenido JSON que se desea validar.
     * @return bool True si el contenido puede decodificarse sin errores, false en caso contrario.
     */
    public static function json($value): bool
    {
        if (self::isNull($value))
            return false;
        json_decode((string) $value);
        return json_last_error() === JSON_ERROR_NONE;
    }

    /**
     * Valida que una cadena alcance una longitud mínima determinada.
     *
     * Utiliza mb_strlen para contabilizar correctamente caracteres
     * multibyte, como letras acentuadas y caracteres Unicode.
     *
     * @param mixed $value Cadena que se desea validar.
     * @param int $min Cantidad mínima de caracteres permitida.
     * @return bool True si alcanza la longitud mínima, false en caso contrario.
     */
    public static function min($value, int $min): bool
    {
        if (self::isNull($value))
            return false;
        return is_string($value) && mb_strlen($value) >= $min;
    }

    /**
     * Valida que una cadena no supere una longitud máxima determinada.
     *
     * Utiliza mb_strlen para realizar el conteo de caracteres
     * teniendo en cuenta la codificación multibyte.
     *
     * @param mixed $value Cadena que se desea validar.
     * @param int $max Cantidad máxima de caracteres permitida.
     * @return bool True si no supera el límite, false en caso contrario.
     */
    public static function max($value, int $max): bool
    {
        if (self::isNull($value))
            return false;
        return is_string($value) && mb_strlen($value) <= $max;
    }

    /**
     * Valida que una cadena tenga una longitud exacta o que un número
     * coincida con el tamaño especificado.
     *
     * Para cadenas compara la cantidad de caracteres y para valores
     * numéricos compara su valor después de convertirlo a float.
     *
     * @param mixed $value Valor que se desea validar.
     * @param int $size Longitud o valor numérico esperado.
     * @return bool True si coincide exactamente con el tamaño indicado, false en caso contrario.
     */
    public static function size($value, int $size): bool
    {
        if (self::isNull($value))
            return false;
        if (is_string($value)) {
            return mb_strlen($value) === $size;
        }
        if (is_numeric($value)) {
            return (float) $value === (float) $size;
        }
        return false;
    }

    /**
     * Valida que una cadena tenga una longitud comprendida entre dos límites.
     *
     * Los valores mínimo y máximo se consideran inclusivos.
     * El conteo de caracteres contempla cadenas multibyte.
     *
     * @param mixed $value Cadena que se desea validar.
     * @param int $min Cantidad mínima de caracteres permitida.
     * @param int $max Cantidad máxima de caracteres permitida.
     * @return bool True si la longitud está dentro del rango, false en caso contrario.
     */
    public static function betweenLength($value, int $min, int $max): bool
    {
        if (self::isNull($value))
            return false;
        if (!is_string($value)) {
            return false;
        }
        $len = mb_strlen($value);
        return $len >= $min && $len <= $max;
    }

    /**
     * Valida que un valor numérico sea mayor o igual al límite mínimo indicado.
     *
     * Comprueba previamente que el valor sea numérico y realiza
     * la comparación utilizando valores de tipo float.
     *
     * @param mixed $value Valor numérico que se desea validar.
     * @param mixed $min Límite mínimo permitido.
     * @return bool True si alcanza o supera el mínimo, false en caso contrario.
     */
    public static function minValue($value, $min): bool
    {
        if (self::isNull($value))
            return false;
        return is_numeric($value) && (float) $value >= (float) $min;
    }

    /**
     * Valida que un valor numérico no supere el límite máximo indicado.
     *
     * Comprueba previamente que el valor sea numérico y realiza
     * la comparación utilizando valores de tipo float.
     *
     * @param mixed $value Valor numérico que se desea validar.
     * @param mixed $max Límite máximo permitido.
     * @return bool True si no supera el máximo, false en caso contrario.
     */
    public static function maxValue($value, $max): bool
    {
        if (self::isNull($value))
            return false;
        return is_numeric($value) && (float) $value <= (float) $max;
    }

    /**
     * Valida que un valor numérico se encuentre dentro de un rango determinado.
     *
     * Comprueba que el valor sea numérico y que se encuentre entre
     * los límites mínimo y máximo, incluyendo ambos extremos.
     *
     * @param mixed $value Valor numérico que se desea validar.
     * @param mixed $min Límite inferior del rango.
     * @param mixed $max Límite superior del rango.
     * @return bool True si el valor está dentro del rango, false en caso contrario.
     */
    public static function between($value, $min, $max): bool
    {
        if (self::isNull($value))
            return false;
        return is_numeric($value)
            && (float) $value >= (float) $min
            && (float) $value <= (float) $max;
    }

    /**
     * Valida que una cadena contenga exclusivamente letras.
     *
     * Admite caracteres Unicode, incluyendo letras acentuadas
     * y caracteres pertenecientes a distintos alfabetos.
     *
     * @param mixed $value Cadena que se desea validar.
     * @return bool True si contiene únicamente letras, false en caso contrario.
     */
    public static function alpha($value): bool
    {
        if (self::isNull($value))
            return false;
        return (bool) preg_match('/^[\pL]+$/u', (string) $value);
    }

    /**
     * Valida que una cadena contenga únicamente letras y espacios.
     *
     * Admite caracteres Unicode y espacios reconocidos por la expresión
     * regular, pero no permite números ni otros símbolos.
     *
     * @param mixed $value Cadena que se desea validar.
     * @return bool True si contiene únicamente letras y espacios, false en caso contrario.
     */
    public static function alphaSpace($value): bool
    {
        if (self::isNull($value))
            return false;
        return (bool) preg_match('/^[\pL\s]+$/u', (string) $value);
    }

    /**
     * Valida que una cadena contenga exclusivamente letras y números.
     *
     * Admite caracteres alfabéticos y numéricos Unicode,
     * sin permitir espacios ni signos de puntuación.
     *
     * @param mixed $value Cadena que se desea validar.
     * @return bool True si contiene únicamente letras y números, false en caso contrario.
     */
    public static function alphaNum($value): bool
    {
        if (self::isNull($value))
            return false;
        return (bool) preg_match('/^[\pL\pN]+$/u', (string) $value);
    }

    /**
     * Valida que una cadena comience con alguno de los prefijos permitidos.
     *
     * Recorre la lista recibida y devuelve true al encontrar
     * el primer prefijo que coincida con el inicio del valor.
     *
     * @param mixed $value Cadena que se desea comprobar.
     * @param array $prefixes Lista de prefijos permitidos.
     * @return bool True si encuentra un prefijo coincidente, false en caso contrario.
     */
    public static function startsWith($value, array $prefixes): bool
    {
        if (self::isNull($value))
            return false;
        foreach ($prefixes as $p) {
            if (str_starts_with((string) $value, $p)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Valida que una cadena termine con alguno de los sufijos permitidos.
     *
     * Recorre la lista recibida y devuelve true al encontrar
     * el primer sufijo que coincida con el final del valor.
     *
     * @param mixed $value Cadena que se desea comprobar.
     * @param array $suffixes Lista de sufijos permitidos.
     * @return bool True si encuentra un sufijo coincidente, false en caso contrario.
     */
    public static function endsWith($value, array $suffixes): bool
    {
        if (self::isNull($value))
            return false;
        foreach ($suffixes as $s) {
            if (str_ends_with((string) $value, $s)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Valida que un valor coincida con una expresión regular determinada.
     *
     * Permite definir patrones personalizados para realizar validaciones
     * específicas sobre cadenas de texto.
     *
     * @param mixed $value Valor que se desea validar.
     * @param string $pattern Expresión regular que debe cumplir el valor.
     * @return bool True si coincide con el patrón, false en caso contrario.
     */
    public static function regex($value, string $pattern): bool
    {
        if (self::isNull($value))
            return false;
        return (bool) preg_match($pattern, (string) $value);
    }

    /**
     * Valida que un valor contenga exactamente una cantidad determinada de dígitos.
     *
     * Comprueba que todos los caracteres sean numéricos
     * y que la longitud coincida exactamente con la indicada.
     *
     * @param mixed $value Valor que se desea validar.
     * @param int $length Cantidad exacta de dígitos requerida.
     * @return bool True si cumple ambas condiciones, false en caso contrario.
     */
    public static function digits($value, int $length): bool
    {
        if (self::isNull($value))
            return false;
        return (bool) preg_match('/^\d{' . $length . '}$/', (string) $value);
    }

    /**
     * Valida que un valor contenga únicamente dígitos y tenga una longitud
     * comprendida entre dos límites.
     *
     * La cantidad mínima y máxima de dígitos se considera inclusiva.
     *
     * @param mixed $value Valor que se desea validar.
     * @param int $min Cantidad mínima de dígitos permitida.
     * @param int $max Cantidad máxima de dígitos permitida.
     * @return bool True si cumple el formato y el rango, false en caso contrario.
     */
    public static function digitsBetween($value, int $min, int $max): bool
    {
        if (self::isNull($value))
            return false;
        if (!preg_match('/^\d+$/', (string) $value)) {
            return false;
        }
        $len = strlen((string) $value);
        return $len >= $min && $len <= $max;
    }

    /**
     * Valida que un valor esté incluido en una lista de valores permitidos.
     *
     * Utiliza la comparación predeterminada de in_array para determinar
     * si existe una coincidencia dentro del array recibido.
     *
     * @param mixed $value Valor que se desea comprobar.
     * @param array $allowed Lista de valores aceptados.
     * @return bool True si encuentra el valor en la lista, false en caso contrario.
     */
    public static function in($value, array $allowed): bool
    {
        if (self::isNull($value))
            return false;
        return in_array($value, $allowed);
    }

    /**
     * Valida que cada elemento del array sea uno de los valores permitidos.
     *
     * @param array $value   Array de valores a validar.
     * @param array $allowed Lista de valores permitidos.
     * @return bool Devuelve true si todos los elementos son permitidos, false en caso contrario.
     */
    public static function allIn(array $value, array $allowed): bool
    {
        return count(array_diff($value, $allowed)) === 0;
    }

    /**
     * Valida que un valor no esté incluido en una lista de valores prohibidos.
     *
     * Devuelve true únicamente cuando no encuentra una coincidencia
     * dentro del array recibido.
     *
     * @param mixed $value Valor que se desea comprobar.
     * @param array $disallowed Lista de valores rechazados.
     * @return bool True si el valor no está en la lista, false si está incluido.
     */
    public static function notIn($value, array $disallowed): bool
    {
        if (self::isNull($value))
            return false;
        return !in_array($value, $disallowed);
    }

    /**
     * Valida que dos valores sean idénticos mediante comparación estricta.
     *
     * Comprueba tanto el valor como el tipo de dato,
     * sin realizar conversiones automáticas.
     *
     * @param mixed $value Primer valor de comparación.
     * @param mixed $other Segundo valor de comparación.
     * @return bool True si ambos valores y sus tipos coinciden, false en caso contrario.
     */
    public static function same($value, $other): bool
    {
        if (self::isNull($value))
            return false;
        return $value === $other;
    }

    /**
     * Valida que dos valores sean diferentes mediante comparación estricta.
     *
     * Considera diferentes tanto los valores distintos como aquellos
     * que tienen el mismo contenido, pero pertenecen a tipos diferentes.
     *
     * @param mixed $value Primer valor de comparación.
     * @param mixed $other Segundo valor de comparación.
     * @return bool True si los valores son diferentes, false en caso contrario.
     */
    public static function different($value, $other): bool
    {
        if (self::isNull($value))
            return false;
        return $value !== $other;
    }

    /**
     * Valida que un valor sea mayor o igual que otro.
     *
     * Realiza una comparación utilizando los operadores relacionales
     * de PHP, sin convertir explícitamente los valores a un tipo específico.
     *
     * @param mixed $value Valor que se desea comprobar.
     * @param mixed $other Valor de referencia para la comparación.
     * @return bool True si el primer valor es mayor o igual al segundo, false en caso contrario.
     */
    public static function gte($value, $other): bool
    {
        if (self::isNull($value))
            return false;
        return $value >= $other;
    }

    /**
     * Valida que un valor sea menor o igual que otro.
     *
     * Realiza una comparación utilizando los operadores relacionales
     * de PHP, sin convertir explícitamente los valores a un tipo específico.
     *
     * @param mixed $value Valor que se desea comprobar.
     * @param mixed $other Valor de referencia para la comparación.
     * @return bool True si el primer valor es menor o igual al segundo, false en caso contrario.
     */
    public static function lte($value, $other): bool
    {
        if (self::isNull($value))
            return false;
        return $value <= $other;
    }

    /**
     * Valida que un valor pueda interpretarse como una fecha.
     *
     * Utiliza strtotime para determinar si PHP puede convertir
     * el contenido recibido en una marca temporal válida.
     *
     * @param mixed $value Fecha que se desea validar.
     * @return bool True si puede interpretarse como fecha, false en caso contrario.
     */
    public static function date($value): bool
    {
        if (self::isNull($value))
            return false;
        return strtotime((string) $value) !== false;
    }

    /**
     * Valida que una fecha coincida exactamente con un formato determinado.
     *
     * Intenta interpretar el valor mediante DateTime::createFromFormat
     * y compara el resultado formateado con la cadena original.
     *
     * @param mixed $value Fecha que se desea validar.
     * @param string $format Formato esperado, siguiendo las especificaciones de PHP.
     * @return bool True si la fecha coincide exactamente con el formato, false en caso contrario.
     */
    public static function dateFormat($value, string $format): bool
    {
        if (self::isNull($value))
            return false;
        $d = \DateTime::createFromFormat($format, (string) $value);
        return $d && $d->format($format) === (string) $value;
    }

    /**
     * Valida que una fecha sea igual o posterior a la fecha actual.
     *
     * Toma los primeros diez caracteres del valor recibido y los compara
     * con la fecha del sistema utilizando el formato Y-m-d.
     *
     * @param mixed $value Fecha que se desea validar.
     * @return bool True si la fecha es igual o posterior a hoy, false en caso contrario.
     */
    public static function afterOrEqualToday($value): bool
    {
        if (self::isNull($value))
            return false;
        $fechaInput = substr((string) $value, 0, 10);
        return $fechaInput >= date('Y-m-d');
    }

    /**
     * Valida que un array contenga como mínimo una cantidad determinada de elementos.
     *
     * Comprueba que el valor sea un array y que su cantidad de elementos
     * sea igual o superior al límite mínimo establecido.
     *
     * @param mixed $value Array que se desea validar.
     * @param int $min Cantidad mínima de elementos requerida.
     * @return bool True si cumple el mínimo establecido, false en caso contrario.
     */
    public static function arrayMin($value, int $min): bool
    {
        if (self::isNull($value))
            return false;
        return is_array($value) && count($value) >= $min;
    }

    /**
     * Valida que un array no supere una cantidad determinada de elementos.
     *
     * Comprueba que el valor sea un array y que su cantidad de elementos
     * sea igual o inferior al límite máximo establecido.
     *
     * @param mixed $value Array que se desea validar.
     * @param int $max Cantidad máxima de elementos permitida.
     * @return bool True si no supera el máximo establecido, false en caso contrario.
     */
    public static function arrayMax($value, int $max): bool
    {
        if (self::isNull($value))
            return false;
        return is_array($value) && count($value) <= $max;
    }

    /**
     * Valida que un archivo haya sido recibido y subido correctamente.
     *
     * Comprueba la existencia del campo dentro de $_FILES
     * y verifica que el proceso de carga haya finalizado sin errores.
     *
     * @param string $field Nombre del campo del archivo dentro de $_FILES.
     * @return bool True si el archivo se recibió correctamente, false en caso contrario.
     */
    public static function file(string $field): bool
    {
        return isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK;
    }

    /**
     * Valida que un archivo subido corresponda a una imagen.
     *
     * Primero comprueba que la carga se haya realizado correctamente
     * y luego identifica el tipo MIME real del archivo temporal.
     *
     * @param string $field Nombre del campo del archivo dentro de $_FILES.
     * @return bool True si el archivo corresponde a una imagen, false en caso contrario.
     */
    public static function image(string $field): bool
    {
        if (!self::file($field)) {
            return false;
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        return str_starts_with($finfo->file($_FILES[$field]['tmp_name']), 'image/');
    }

    /**
     * Valida que la extensión de un archivo esté incluida en una lista permitida.
     *
     * Obtiene la extensión del nombre original del archivo,
     * la convierte a minúsculas y la compara con las extensiones aceptadas.
     *
     * @param string $field Nombre del campo del archivo dentro de $_FILES.
     * @param array $extensions Lista de extensiones permitidas, sin necesidad de distinguir mayúsculas.
     * @return bool True si la extensión está permitida, false en caso contrario.
     */
    public static function mimes(string $field, array $extensions): bool
    {
        if (!self::file($field)) {
            return false;
        }
        $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
        return in_array($ext, array_map('strtolower', $extensions), true);
    }

    /**
     * Valida que el tipo MIME real de un archivo esté incluido en una lista permitida.
     *
     * Obtiene el tipo MIME a partir del contenido del archivo temporal,
     * en lugar de confiar únicamente en su nombre o extensión.
     *
     * @param string $field Nombre del campo del archivo dentro de $_FILES.
     * @param array $mimes Lista de tipos MIME permitidos.
     * @return bool True si el tipo MIME está permitido, false en caso contrario.
     */
    public static function mimetypes(string $field, array $mimes): bool
    {
        if (!self::file($field)) {
            return false;
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES[$field]['tmp_name']);
        return in_array($mime, $mimes, true);
    }

    /**
     * Valida que el tamaño de un archivo no supere el límite establecido.
     *
     * Compara el tamaño del archivo recibido, expresado en bytes,
     * con el límite indicado en kilobytes.
     *
     * @param string $field Nombre del campo del archivo dentro de $_FILES.
     * @param int $kilobytes Tamaño máximo permitido expresado en KB.
     * @return bool True si el archivo no supera el límite, false en caso contrario.
     */
    public static function maxSize(string $field, int $kilobytes): bool
    {
        if (!self::file($field)) {
            return false;
        }
        return $_FILES[$field]['size'] <= $kilobytes * 1024;
    }

    /**
     * Sanitiza el nombre de un archivo (sin extensión)
     * dejando solo caracteres alfanuméricos, guion y guion bajo.
     *
     * @param string $field Nombre del campo en $_FILES.
     * @return string|null El nombre seguro, o null si es inválido.
     */
    public static function fileSafeName(string $field): ?string
    {
        if (!self::file($field)) {
            return null;
        }

        $baseName = pathinfo($_FILES[$field]['name'], PATHINFO_FILENAME);
        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '', $baseName);

        return ($safeName === '') ? null : $safeName;
    }

    /**
     * Valida que las dimensiones de una imagen respeten los límites establecidos.
     *
     * Obtiene el ancho y el alto del archivo y comprueba las restricciones
     * opcionales de dimensiones mínimas y máximas.
     *
     * Las restricciones disponibles son min_width, max_width,
     * min_height y max_height.
     *
     * @param string $field Nombre del campo del archivo dentro de $_FILES.
     * @param array $constraints Restricciones de ancho y alto de la imagen.
     * @return bool True si las dimensiones cumplen todas las restricciones, false en caso contrario.
     */
    public static function dimensions(string $field, array $constraints): bool
    {
        if (!self::file($field)) {
            return false;
        }
        $info = @getimagesize($_FILES[$field]['tmp_name']);
        if ($info === false) {
            return false;
        }
        [$width, $height] = $info;

        if (isset($constraints['min_width']) && $width < $constraints['min_width'])
            return false;
        if (isset($constraints['max_width']) && $width > $constraints['max_width'])
            return false;
        if (isset($constraints['min_height']) && $height < $constraints['min_height'])
            return false;
        if (isset($constraints['max_height']) && $height > $constraints['max_height'])
            return false;

        return true;
    }

    /**
     * Valida que un número no supere una cantidad máxima de posiciones decimales.
     *
     * Admite números enteros y decimales positivos o negativos.
     * La parte decimal es opcional, pero cuando existe no puede
     * superar la cantidad de dígitos configurada.
     *
     * @param mixed $value Valor numérico que se desea validar.
     * @param int $maxDecimals Cantidad máxima de posiciones decimales permitida.
     * @return bool True si respeta la precisión máxima, false en caso contrario.
     */
    public static function maxDecimals($value, int $maxDecimals = 2): bool
    {
        if (self::isNull($value)) {
            return false;
        }
        if (!is_string($value) && !is_numeric($value)) {
            return false;
        }
        // Acepta enteros y decimales con hasta $maxDecimals dígitos
        $pattern = '/^-?\d+(\.\d{1,' . $maxDecimals . '})?$/';
        return (bool) preg_match($pattern, (string) $value);
    }
}