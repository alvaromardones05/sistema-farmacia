<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\DB;

class Rut
{
    public static function regla(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! self::isValidRut($value)) {
                $fail('El :attribute no es un RUT chileno válido.');
            }
        };
    }

    public static function uniqueRule(string $table, ?int $ignoreId = null): Closure
    {
        $tables = ['pacientes', 'proveedores', 'medicos', 'users'];
        if (! in_array($table, $tables, true)) {
            throw new \InvalidArgumentException('Tabla de RUT no permitida.');
        }

        return function (string $attribute, mixed $value, Closure $fail) use ($table, $ignoreId): void {
            $rutLimpio = self::cleanRut($value);
            if ($rutLimpio === '') {
                return;
            }

            $query = DB::table($table)
                ->whereRaw("regexp_replace(upper(rut), '[^0-9K]', '', 'g') = ?", [$rutLimpio]);
            if ($ignoreId !== null) {
                $query->where('id', '!=', $ignoreId);
            }

            if ($query->exists()) {
                $fail('El RUT ya está registrado.');
            }
        };
    }

    public static function cleanRut(mixed $rut): string
    {
        if (! is_string($rut)) {
            return '';
        }

        $rut = trim($rut);
        if ($rut === '' || preg_match('/[^0-9.\-\sKk]/u', $rut)) {
            return '';
        }

        $limpio = preg_replace('/[.\-\s]/u', '', strtoupper($rut));
        if (! is_string($limpio) || ! preg_match('/^\d{7,8}[0-9K]$/', $limpio)) {
            return '';
        }

        $cuerpo = substr($limpio, 0, -1);
        if ((int) $cuerpo <= 0) {
            return '';
        }

        return $limpio;
    }

    public static function dvCalculado(string $cuerpo): string
    {
        $suma = 0;
        $factor = 2;

        for ($indice = strlen($cuerpo) - 1; $indice >= 0; $indice--) {
            $suma += (int) $cuerpo[$indice] * $factor;
            $factor = $factor === 7 ? 2 : $factor + 1;
        }

        $dvCalculado = 11 - ($suma % 11);

        return match ($dvCalculado) {
            11 => '0',
            10 => 'K',
            default => (string) $dvCalculado,
        };
    }

    public static function isValidRut(mixed $rut): bool
    {
        $limpio = self::cleanRut($rut);
        if ($limpio === '') {
            return false;
        }

        $cuerpo = substr($limpio, 0, -1);
        $dvIngresado = substr($limpio, -1);

        return $dvIngresado === self::dvCalculado($cuerpo);
    }

    public static function formatRut(mixed $rut): string
    {
        if (! self::isValidRut($rut)) {
            return '';
        }

        $limpio = self::cleanRut($rut);
        $cuerpo = substr($limpio, 0, -1);
        $dv = substr($limpio, -1);
        $grupos = [];

        while (strlen($cuerpo) > 3) {
            array_unshift($grupos, substr($cuerpo, -3));
            $cuerpo = substr($cuerpo, 0, -3);
        }
        array_unshift($grupos, $cuerpo);

        $cuerpoFormateado = implode('.', $grupos);

        return $cuerpoFormateado.'-'.$dv;
    }

    public static function esValido(mixed $rut): bool
    {
        return self::isValidRut($rut);
    }
}
