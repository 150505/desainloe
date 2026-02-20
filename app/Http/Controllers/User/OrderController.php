<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\CustomOrder;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // UI status (dari dropdown) -> DB status
        $statusMap = [
            'menunggu' => ['pending'],
            'diproses' => ['confirmed', 'in_production', 'ready'],
            'dikirim'  => ['shipped'],
            'selesai'  => ['completed'],
        ];

        $filter = $request->query('status'); // menunggu|diproses|dikirim|selesai|null

        $ordersQuery = Order::where('user_id', auth()->id());
        $customQuery = CustomOrder::where('user_id', auth()->id());

        if (!empty($filter) && isset($statusMap[$filter])) {
            $ordersQuery->whereIn('status', $statusMap[$filter]);
            $customQuery->whereIn('status', $statusMap[$filter]);
        }

        $orders = $ordersQuery->latest()->get();
        $customOrders = $customQuery->latest()->get();

        return view('orders.index', compact('orders', 'customOrders'));
    }

   public function show(Order $order)
{
    abort_unless($order->user_id === auth()->id(), 403);

    // Load yang memang ada (items + product/variant), JANGAN load statusHistories
    $order->load([
        'items.product',
        'items.variant',
    ]);

    return view('orders.show', compact('order'));
}


    
}
