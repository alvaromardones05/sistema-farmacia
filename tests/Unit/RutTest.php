<?php

namespace Tests\Unit;

use App\Support\Rut;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RutTest extends TestCase
{
    #[DataProvider('rutsValidos')]
    public function test_acepta_ruts_validos_en_distintos_formatos(string $rut): void
    {
        $validator = Validator::make(['rut' => $rut], ['rut' => ['required', Rut::regla()]]);

        $this->assertTrue($validator->passes());
    }

    public static function rutsValidos(): array
    {
        return [
            'sin formato' => ['123456785'],
            'con guion' => ['12345678-5'],
            'con puntos y guion' => ['12.345.678-5'],
            'digito verificador K' => ['6000000-K'],
            'K en minúscula' => ['6.000.000-k'],
        ];
    }

    #[DataProvider('rutsInvalidos')]
    public function test_rechaza_ruts_invalidos(string $rut): void
    {
        $validator = Validator::make(['rut' => $rut], ['rut' => ['required', Rut::regla()]]);

        $this->assertFalse($validator->passes());
    }

    public static function rutsInvalidos(): array
    {
        return [
            'digito incorrecto' => ['12.345.678-9'],
            'DV K incorrecto' => ['6.000.000-1'],
            'puntuación mal ubicada' => ['123.45678-5'],
            'caracteres no numéricos' => ['12.345.67A-5'],
        ];
    }
}
