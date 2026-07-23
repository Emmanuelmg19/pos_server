<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Exceptions\StockInsuficienteException;

class VentaController extends Controller
{
    public function index()
    {
        return response()->json(Venta::with(['cliente', 'usuario', 'detalles'])->get());
    }

    public function show(Venta $venta)
    {
        return response()->json($venta->load(['cliente', 'usuario', 'detalles']));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cliente_id' => 'nullable|exists:clientes,id',
            'items' => 'required|array|min:1',
            'items.*.producto_id' => 'required|string',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.precio_unitario' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $resultado = DB::transaction(function () use ($request) {
            $total = 0;
            $detallesData = [];

            // 1. Validar stock disponible de cada item ANTES de crear nada
            foreach ($request->items as $item) {
                $inventario = Inventario::where('producto_id', $item['producto_id'])->first();

                if (!$inventario || $inventario->cantidad_disponible < $item['cantidad']) {
                    throw new StockInsuficienteException("Stock insuficiente para el producto {$item['producto_id']}");
                }

                $subtotal = $item['cantidad'] * $item['precio_unitario'];
                $total += $subtotal;

                $detallesData[] = [
                    'producto_id' => $item['producto_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $subtotal,
                    'inventario' => $inventario,
                ];
            }

            // 2. Crear la venta
            $venta = Venta::create([
                'cliente_id' => $request->cliente_id,
                'usuario_id' => auth()->id(),
                'fecha' => now(),
                'total' => $total,
            ]);

            // 3. Crear cada detalle y descontar stock
            foreach ($detallesData as $data) {
                VentaDetalle::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $data['producto_id'],
                    'cantidad' => $data['cantidad'],
                    'precio_unitario' => $data['precio_unitario'],
                    'subtotal' => $data['subtotal'],
                ]);

                $data['inventario']->decrement('cantidad_disponible', $data['cantidad']);
            }

            return $venta;
        });

        return response()->json($resultado->load(['cliente', 'usuario', 'detalles']), 201);
    }

    public function destroy(Venta $venta)
    {
        DB::transaction(function () use ($venta) {
            // Restaurar stock antes de eliminar
            foreach ($venta->detalles as $detalle) {
                $inventario = Inventario::where('producto_id', $detalle->producto_id)->first();
                if ($inventario) {
                    $inventario->increment('cantidad_disponible', $detalle->cantidad);
                }
            }

            $venta->delete(); // cascade elimina venta_detalle automáticamente
        });

        return response()->json(['message' => 'Venta eliminada y stock restaurado']);
    }
}