<?php

namespace App\Support;

use Closure;

class Rut
{
    public static function regla(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! self::esValido($value)) {
                $fail('El RUT ingresado no es válido.');
            }
        };
    }

    public static function esValido(mixed $rut): bool
    {
        if (! is_string($rut)) {
            return false;
        }

        $rut = trim($rut);

        if (! preg_match('/^(?:\d{7,8}|\d{1,2}(?:\.\d{3}){2})-?[\dkK]$/', $rut)) {
            return false;
        }

        $digitos = preg_replace('/[.-]/', '', strtoupper($rut));
        $cuerpo = substr($digitos, 0, -1);
        $digitoVerificador = substr($digitos, -1);
        $suma = 0;
        $factor = 2;

        for ($indice = strlen($cuerpo) - 1; $indice >= 0; $indice--) {
            $suma += (int) $cuerpo[$indice] * $factor;
            $factor = $factor === 7 ? 2 : $factor + 1;
        }

        $resto = 11 - ($suma % 11);
        $calculado = match ($resto) {
            11 => '0',
            10 => 'K',
            default => (string) $resto,
        };

        return $digitoVerificador === $calculado;
    }
}
