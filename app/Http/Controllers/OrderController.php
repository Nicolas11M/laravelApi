<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Guarda la orden y sus productos asociados.
     */
    public function store(Request $request)
    {
        // 1. Validar que lleguen datos del carrito
        // Suponiendo que desde el JS envías un campo 'items' con los productos
        $request->validate([
            'items' => 'required|array',
            'metodo_pago' => 'required|string'
        ]);

        try {
            // Iniciamos una transacción por seguridad
            return DB::transaction(function () use ($request) {
                
                // 2. Crear la cabecera de la Orden
                $orden = new Order();
                $orden->user_id = Auth::id() ?? 1; // Usuario logueado o el ID 1 por defecto
                $orden->metodo_pago = $request->metodo_pago;
                $orden->save();

                // 3. Preparar los productos para la tabla pivote
                // Transformamos el array del carrito al formato que entiende attach()
                $productosData = [];
                foreach ($request->items as $item) {
                    $productosData[$item['id']] = [
                        'cantidad' => $item['cantidad'],
                        'price'    => $item['precio'] // Usamos 'price' porque así está en tu migración
                    ];
                }

                // 4. Guardar la relación en 'order_product'
                $orden->products()->attach($productosData);

                return response()->json([
                    'res' => true,
                    'message' => 'Venta realizada con éxito',
                    'order_id' => $orden->id
                ], 200);
            });

        } catch (\Exception $e) {
            return response()->json([
                'res' => false,
                'message' => 'Error al procesar: ' . $e->getMessage()
            ], 500);
        }
    }
}