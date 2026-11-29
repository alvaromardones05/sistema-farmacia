<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Promocion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PromocionController extends Controller
{
    public function index()
    {
        $promociones = Promocion::with('producto:id,nombre,codigo_interno')
            ->orderByDesc('activo')
            ->orderByDesc('fecha_inicio')
            ->paginate(15);

        return view('promociones.index', compact('promociones'));
    }

    public function create()
    {
        return view('promociones.form', [
            'promocion' => null,
            'productos' => $this->productos(),
        ]);
    }

    public function store(Request $request)
    {
        Promocion::create($this->validar($request));

        return redirect()->route('promociones.index')
            ->with('success', 'Promoción creada correctamente.');
    }

    public function edit(Promocion $promocion)
    {
        return view('promociones.form', [
            'promocion' => $promocion,
            'productos' => $this->productos(),
        ]);
    }

    public function update(Request $request, Promocion $promocion)
    {
        $promocion->update($this->validar($request));

        return redirect()->route('promociones.index')
            ->with('success', 'Promoción actualizada correctamente.');
    }

    public function destroy(Promocion $promocion)
    {
        $promocion->delete();

        return redirect()->route('promociones.index')
            ->with('success', 'Promoción eliminada correctamente.');
    }

    private function productos()
    {
        return Producto::activos()->orderBy('nombre')->get(['id', 'nombre', 'codigo_interno']);
    }

    private function validar(Request $request): array
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'tipo' => ['required', Rule::in(['porcentaje', 'segunda_unidad'])],
            'producto_id' => [
                'required', 'integer',
                Rule::exists('productos', 'id')->whereNull('deleted_at'),
            ],
            'valor' => 'required|numeric|min:0',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'observaciones' => 'nullable|string|max:1000',
        ]);

        if ($datos['tipo'] === 'porcentaje' && ((float) $datos['valor'] <= 0 || (float) $datos['valor'] > 100)) {
            throw ValidationException::withMessages([
                'valor' => 'El porcentaje debe estar entre 0,01 y 100.',
            ]);
        }

        $datos['solo_con_rut'] = $request->boolean('solo_con_rut');
        $datos['activo'] = $request->boolean('activo');

        return $datos;
    }
}
