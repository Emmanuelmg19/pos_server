<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class InventarioController extends Controller
{
    public function index()
    {
        return response()->json(Inventario::all());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'producto_id' => 'required|string',
            'cantidad_disponible' => 'required|integer|min:0',
            'ubicacion' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $inventario = Inventario::create($request->only(['producto_id', 'cantidad_disponible', 'ubicacion']));

        return response()->json($inventario, 201);
    }

    public function show(Inventario $inventario)
    {
        return response()->json($inventario);
    }

    public function update(Request $request, Inventario $inventario)
    {
        $validator = Validator::make($request->all(), [
            'producto_id' => 'sometimes|required|string',
            'cantidad_disponible' => 'sometimes|required|integer|min:0',
            'ubicacion' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $inventario->update($request->only(['producto_id', 'cantidad_disponible', 'ubicacion']));

        return response()->json($inventario);
    }

    public function destroy(Inventario $inventario)
    {
        $inventario->delete();

        return response()->json(['message' => 'Registro de inventario eliminado correctamente']);
    }

    /**
     * Ajusta el stock de forma controlada (suma o resta),
     * en vez de sobreescribir cantidad_disponible directamente.
     */
    public function ajustarStock(Request $request, Inventario $inventario)
    {
        $validator = Validator::make($request->all(), [
            'cantidad' => 'required|integer', // positivo suma, negativo resta
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $resultado = DB::transaction(function () use ($inventario, $request) {
            $inventario->refresh();
            $nuevaCantidad = $inventario->cantidad_disponible + $request->cantidad;

            if ($nuevaCantidad < 0) {
                return null;
            }

            $inventario->update(['cantidad_disponible' => $nuevaCantidad]);
            return $inventario;
        });

        if ($resultado === null) {
            return response()->json(['message' => 'Stock insuficiente para este ajuste'], 422);
        }

        return response()->json($resultado);
    }
}