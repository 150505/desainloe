<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderApiController extends Controller
{
 public function index(Request $request)
{
    $orders = Order::with('items.product')
        ->where('user_id', $request->user()->id)
        ->latest()
        ->get();

    return response()->json([
        'success' => true,
        'data' => $orders
    ]);
}

    public function show(Order $order)
    {
        $order->load('items.product');

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    public function checkout(Request $request)
    {
        $user = $request->user();

        $cartItems = Cart::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cart kosong.'
            ], 400);
        }

        DB::beginTransaction();

        try {

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . now()->format('YmdHis'),
                'status' => 'pending',
                'subtotal' => 0,
                'shipping_cost' => 0,
                'grand_total' => 0,
            ]);

            $subtotal = 0;

            foreach ($cartItems as $item) {

                $total = $item->product->price * $item->quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'qty' => $item->quantity,
                    'price' => $item->product->price,
                    'total' => $total,
                ]);

                $subtotal += $total;
            }

            $order->update([
                'subtotal' => $subtotal,
                'shipping_cost' => 0,
                'grand_total' => $subtotal,
            ]);

            Cart::where('user_id', $user->id)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Checkout berhasil.',
                'data' => $order->load('items.product'),
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);

        }
    }
}