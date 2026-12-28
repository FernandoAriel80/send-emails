<?php
declare(strict_types=1);

namespace Utils;

use DateTime;
use DateTimeZone;

class Date
{

    /**
     * Fecha y hora actual en formato MySQL, en UTC.
     * Úsalo para guardar en la BD.
     */
    public static function now(): string
    {
        return (new DateTime('now', new DateTimeZone('UTC')))
            ->format('Y-m-d H:i:s');
    }

    /**
     * Fecha y hora actual en formato MySQL, en UTC.
     * Úsalo para guardar en la BD.
     */
    public static function nowArg(): string
    {
        return (new DateTime('now', new DateTimeZone('America/Argentina/Buenos_Aires')))
            ->format('Y-m-d H:i:s');
    }

    /**
     * Fecha actual (sin hora) en formato MySQL, en UTC.
     * Ej: "2026-10-29"
     */
    public static function today(): string
    {
        return (new DateTime('now', new DateTimeZone('UTC')))
            ->format('Y-m-d');
    }

    /**
     * Fecha y hora actual formateada para mostrar en Argentina.
     * Ej: "29/10/2026 14:35"
     */
    public static function nowLocal(string $format = 'd/m/Y H:i'): string
    {
        return (new DateTime('now', new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone('America/Argentina/Buenos_Aires'))
            ->format($format);
    }

    /**
     * Convierte una fecha de la BD (UTC) a hora de Argentina.
     *
     * @param string $dbDate Fecha en formato "Y-m-d H:i:s" (UTC)
     * @param string $format Formato de salida
     * @return string
     */
    public static function toLocal(string $dbDate, string $format = 'd/m/Y H:i'): string
    {
        $dt = $dt = DateTime::createFromFormat('Y-m-d H:i:s', $dbDate, new DateTimeZone('UTC'));

        return $dt->setTimezone(new DateTimeZone('America/Argentina/Buenos_Aires'))->format($format);
    }



    /**
     * Formatea una fecha de la BD (UTC) a un formato personalizado,
     * SIN convertir de zona horaria.
     */
    public static function format(string $dbDate, string $format = 'd/m/Y H:i'): string
    {
        $dt = $dt = DateTime::createFromFormat('Y-m-d H:i:s', $dbDate, new DateTimeZone('UTC'));

        return $dt->format($format);
    }

    /**
     * Fecha y hora (UTC) que resulta de sumar N horas a "ahora".
     * Úsalo para guardar expiraciones en la BD.
     *
     * Ej: expiresInHours(24) → "2026-10-30 14:35:00" (UTC)
     */
    public static function expiresInHours(int $hours): string
    {
        return (new DateTime('now', new DateTimeZone('UTC')))
            ->modify("+{$hours} hours")
            ->format('Y-m-d H:i:s');
    }

    /**
     * Comprueba si una fecha/hora de la BD (UTC) ya expiró.
     * Devuelve true si la fecha es anterior a "ahora" (UTC), o si es null.
     *
     * Ej: hasExpired("2026-10-29 10:00:00") → true si ya pasó
     */
    public static function hasExpired(?string $dbDate): bool
    {
        if ($dbDate === null || $dbDate === '') {
            return true;
        }

        $dt = DateTime::createFromFormat('Y-m-d H:i:s', $dbDate, new DateTimeZone('UTC'));

        if ($dt === false) {
            return true;
        }

        return $dt < new DateTime('now', new DateTimeZone('UTC'));
    }

}