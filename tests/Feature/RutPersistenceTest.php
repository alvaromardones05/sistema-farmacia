<?php

namespace Tests\Feature;

use App\Http\Controllers\MedicoController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\Web\UsuarioController;
use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RutPersistenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_altas_guardan_el_rut_en_formato_canonico(): void
    {
        app(PacienteController::class)->store(Request::create('/pacientes', 'POST', [
            'rut' => '123456785',
            'nombres' => 'Paciente',
            'apellidos' => 'Prueba',
        ]));

        app(ProveedorController::class)->store(Request::create('/proveedores', 'POST', [
            'rut' => '7600000-k',
            'nombre_razon_social' => 'Proveedor de prueba',
        ]));

        app(MedicoController::class)->store(Request::create('/medicos', 'POST', [
            'rut' => '209039281',
            'nombres' => 'Medico',
            'apellidos' => 'Prueba',
        ]));

        $role = Role::create(['name' => 'RUT Persistence Tester', 'guard_name' => 'web']);
        app(UsuarioController::class)->store(Request::create('/usuarios', 'POST', [
            'rut' => '219201923',
            'name' => 'Usuario',
            'apellidos' => 'Prueba',
            'email' => 'rut-persistence@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => $role->name,
        ]));

        $this->assertDatabaseHas('pacientes', ['rut' => '12.345.678-5']);
        $this->assertDatabaseHas('proveedores', ['rut' => '7.600.000-K']);
        $this->assertDatabaseHas('medicos', ['rut' => '20.903.928-1']);
        $this->assertDatabaseHas('users', ['rut' => '21.920.192-3']);
    }

    public function test_ediciones_normalizan_rut_y_permiten_conservar_el_del_mismo_registro(): void
    {
        $proveedor = Proveedor::create([
            'rut' => '12.345.678-5',
            'nombre_razon_social' => 'Proveedor de prueba',
            'activo' => true,
        ]);

        app(ProveedorController::class)->update(Request::create('/proveedores/1', 'PUT', [
            'rut' => '123456785',
            'nombre_razon_social' => 'Proveedor actualizado',
        ]), $proveedor);

        $usuario = User::factory()->create(['rut' => '7.600.000-K']);
        $role = Role::create(['name' => 'RUT Update Tester', 'guard_name' => 'web']);
        $usuario->assignRole($role);

        app(UsuarioController::class)->update(Request::create('/usuarios/1', 'PUT', [
            'rut' => '7600000-k',
            'name' => $usuario->name,
            'apellidos' => $usuario->apellidos,
            'email' => $usuario->email,
            'role' => $role->name,
        ]), $usuario);

        $this->assertSame('12.345.678-5', $proveedor->fresh()->rut);
        $this->assertSame('7.600.000-K', $usuario->fresh()->rut);
    }
}
