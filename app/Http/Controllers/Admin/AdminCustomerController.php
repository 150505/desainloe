<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CustomOrder;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        // List customer yg punya order produk + statistik
        $customers = User::query()
            ->leftJoin('orders', 'orders.user_id', '=', 'users.id')
            ->select([
                'users.id',
                'users.name',
                'users.email',
                DB::raw('COUNT(orders.id) as orders_count'),
                DB::raw('COALESCE(SUM(orders.grand_total), 0) as total_spent'),
                DB::raw('MAX(orders.created_at) as last_order_at'),
            ])
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('users.name', 'like', "%{$q}%")
                    ->orWhere('users.email', 'like', "%{$q}%");
                });
            })
            ->groupBy('users.id', 'users.name', 'users.email')
            ->havingRaw('COUNT(orders.id) > 0')
            ->orderByDesc('last_order_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'q'));
    }

public function show(User $user, Request $request)
{
    // Order produk
    $orders = Order::query()
        ->where('user_id', $user->id)
        ->with(['items.product'])
        ->withCount('items')
        ->latest()
        ->paginate(10, ['*'], 'orders_page')
        ->withQueryString();

    // Custom order
    $customOrders = CustomOrder::query()
        ->where('user_id', $user->id)
        ->latest()
        ->paginate(10, ['*'], 'custom_page')
        ->withQueryString();

    // Statistik gabungan (produk + custom)
    $statsProduct = Order::query()
        ->where('user_id', $user->id)
        ->selectRaw('COUNT(*) as orders_count, COALESCE(SUM(grand_total),0) as total_spent, MAX(created_at) as last_order_at')
        ->first();

    $statsCustom = CustomOrder::query()
        ->where('user_id', $user->id)
        ->selectRaw('COUNT(*) as custom_count, MAX(created_at) as last_custom_at')
        ->first();

    return view('admin.customers.show', compact('user', 'orders', 'customOrders', 'statsProduct', 'statsCustom'));
}



}
