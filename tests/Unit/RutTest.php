<?php

namespace Tests\Unit;

use App\Support\Rut;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RutTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('rutsValidos')]
    public function test_acepta_ruts_validos_en_distintos_formatos(string $rut): void
    {
        $validator = Validator::make(['rut' => $rut], ['rut' => ['required', Rut::regla()]]);

        $this->assertTrue($validator->passes());
        $this->assertTrue(Rut::isValidRut($rut));
    }

    public static function rutsValidos(): array
    {
        return [
            'sin formato numerico' => ['123456785'],
            'con guion' => ['12345678-5'],
            'con puntos y guion' => ['12.345.678-5'],
            'sin guion ni puntos' => ['209039281'],
            'puntos sin guion' => ['20.903.9281'],
            'K mayuscula' => ['7600000-K'],
            'K minuscula' => ['7.600.000-k'],
            'espacios' => [' 12.345.678 - 5 '],
        ];
    }

    #[DataProvider('rutsInvalidos')]
    public function test_rechaza_ruts_invalidos(string $rut): void
    {
        $validator = Validator::make(['rut' => $rut], ['rut' => ['required', Rut::regla()]]);

        $this->assertFalse($validator->passes());
        $this->assertFalse(Rut::isValidRut($rut));
    }

    public static function rutsInvalidos(): array
    {
        return [
            'digito incorrecto' => ['12.345.678-9'],
            'DV K incorrecto' => ['7.600.000-1'],
            'letra invalida' => ['12.345.67A-5'],
            'cuerpo demasiado corto' => ['123456-5'],
            'cuerpo demasiado largo' => ['123456789-5'],
            'solo letras' => ['abcdefgh-K'],
            'vacio' => [''],
        ];
    }

    public function test_clean_rut_normaliza_el_resultado(): void
    {
        $this->assertSame('7600000K', Rut::cleanRut('7.600.000-k'));
        $this->assertSame('', Rut::cleanRut('12.345.67A-5'));
        $this->assertSame('', Rut::cleanRut(null));
        $this->assertSame('', Rut::cleanRut(''));
    }

    public function test_format_rut_devuelve_formato_visual_o_vacio(): void
    {
        $this->assertSame('12.345.678-5', Rut::formatRut('123456785'));
        $this->assertSame('7.600.000-K', Rut::formatRut('7600000-k'));
        $this->assertSame('', Rut::formatRut('12.345.678-9'));
        $this->assertSame('', Rut::formatRut(null));
    }

    public function test_unicidad_detecta_un_rut_legacy_con_otro_formato(): void
    {
        $id = DB::table('pacientes')->insertGetId([
            'rut' => '12.345.678-5',
            'nombres' => 'Paciente',
            'apellidos' => 'Prueba',
            'activo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $validator = Validator::make(
            ['rut' => '123456785'],
            ['rut' => [Rut::regla(), Rut::uniqueRule('pacientes')]]
        );

        $this->assertFalse($validator->passes());

        $validatorMismoRegistro = Validator::make(
            ['rut' => '123456785'],
            ['rut' => [Rut::regla(), Rut::uniqueRule('pacientes', $id)]]
        );

        $this->assertTrue($validatorMismoRegistro->passes());
    }
}
