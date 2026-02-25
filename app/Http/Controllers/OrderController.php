<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Store a newly created order
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $product = Product::findOrFail($request->product_id);
            $quantity = $request->quantity;

            // Check stock availability
            if ($product->stock < $quantity) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Product stock is insufficient. Stock is available.: ' . $product->stock,
                ], 422);
            }

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_date' => now(),
                'total_price' => $product->price * $quantity,
                'status' => 'completed',
            ]);

            // Create order item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
                'subtotal' => $product->price * $quantity,
            ]);

            // Update product stock
            $product->update([
                'stock' => $product->stock - $quantity,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase successful! Your order has been saved.',
                'order' => $order,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }
}
