<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request) {
            $product = Product::findOrFail($request->product_id);

            if ($product->stock < $request->quantity) {
                return response()->json([
                    'message' => 'Stock insuficiente para ' . $product->name
                ], 422);
            }

            $total = $product->price * $request->quantity;

          
            $sale = Sale::create([
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'total' => $total,
            ]);

          
            $product->decrement('stock', $request->quantity);

            
            return response()->json([
                'message' => '¡Venta registrada con éxito!',
                'sale' => $sale,
                'updated_stock' => $product->stock
            ], 201);
        });
    }
}
