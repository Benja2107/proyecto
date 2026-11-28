<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

// agregar, editar y eliminar insumos (solo encargado)
class InsumoController extends Controller
{
    public function create()
    {
        return view('insumos.formulario', ['insumo' => new Insumo(['stock' => 0])]);
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);

        // si el sku es de un insumo eliminado se recupera ese
        $insumo = Insumo::onlyTrashed()->where('sku', $datos['sku'])->first();
        $insumo?->restore();
        $insumo ??= new Insumo();

        $insumo->fill($datos)->save();

        return redirect('/')->with('exito', "Insumo agregado: {$insumo->nombre}.");
    }

    public function edit(Insumo $insumo)
    {
        return view('insumos.formulario', ['insumo' => $insumo]);
    }

    public function update(Request $request, Insumo $insumo)
    {
        $insumo->update($this->validar($request, $insumo));

        return redirect('/')->with('exito', "Insumo actualizado: {$insumo->nombre}.");
    }

    public function destroy(Insumo $insumo)
    {
        $insumo->delete(); // soft delete

        return redirect('/')->with('exito', "Insumo eliminado: {$insumo->nombre}.");
    }

    private function validar(Request $request, ?Insumo $insumo = null): array
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'sku' => [
                'required', 'string', 'max:50',
                // unico entre los activos
                Rule::unique('insumos', 'sku')->ignore($insumo?->id)->whereNull('deleted_at'),
            ],
            'estante' => ['nullable', 'string', 'max:10', 'regex:/^[A-Ha-h][A-Za-z0-9]*$/'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'fungible' => ['boolean'],
        ], [
            'sku.unique' => 'Ya existe un insumo con ese SKU.',
            'estante.regex' => 'El estante debe empezar con una letra de la A a la H (ej. A1, B3, HP).',
        ], [
            'nombre' => 'nombre', 'sku' => 'SKU', 'estante' => 'estante', 'stock' => 'stock',
        ]);

        // al editar tampoco se puede usar el sku de uno eliminado
        if ($insumo && Insumo::onlyTrashed()->where('sku', $datos['sku'])->exists()) {
            throw ValidationException::withMessages(['sku' => 'Ese SKU pertenece a un insumo eliminado.']);
        }

        [$estante, $letra] = Insumo::ubicarEstante($datos['estante'] ?? null);

        return [
            'nombre' => Str::ucfirst(trim($datos['nombre'])),
            'sku' => trim($datos['sku']),
            'estante' => $estante,
            'area_codigo' => $letra,
            'area_nombre' => Insumo::AREAS[$letra],
            'stock' => $datos['stock'],
            'valor' => Insumo::VALOR,
            'fungible' => $request->boolean('fungible'),
        ];
    }
}
