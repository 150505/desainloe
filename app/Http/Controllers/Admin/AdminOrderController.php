<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\CustomOrder;
use App\Models\Product;
use App\Models\User;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminOrderController extends Controller
{
    /**
     * Kita pakai 4 status utama untuk UI admin & user:
     * - pending       (Menunggu)
     * - in_production (Diproses)
     * - shipped       (Dikirim)
     * - completed     (Selesai)
     *
     * Catatan: kalau data lama punya confirmed/ready/cancelled, kita tetap tampilkan,
     * tapi UI akan memetakan:
     * confirmed/ready -> in_production (Diproses)
     */

    private function normalizeStatus(?string $status): string
    {
        return match ($status) {
            'pending' => 'pending',
            'confirmed', 'in_production', 'ready' => 'in_production',
            'shipped' => 'shipped',
            'completed' => 'completed',
            // kalau ada cancelled di data lama, biarkan cancelled (tampil tapi tidak kita sediakan dropdown)
            'cancelled' => 'cancelled',
            default => 'pending',
        };
    }

    /**
     * List gabungan: orders (produk) + custom_orders (custom)
     */
    public function index(Request $request)
    {
        // status dari dropdown UI (4 status)
        $status = $request->query('status'); // pending|in_production|shipped|completed|null

        // orders produk
        $productOrders = Order::query()
            ->with('user:id,name,email')
            ->latest()
            ->get()
            ->map(function ($o) use ($status) {
                $uiStatus = $this->normalizeStatus($o->status);

                // kalau filter dipakai, cocokkan dengan status UI
                if ($status && $uiStatus !== $status) return null;

                return (object)[
                    'type' => 'product',
                    'id' => $o->id,
                    'code' => $o->order_number ?? ('DL-ORDER-'.$o->id),
                    'customer' => $o->user?->name ?? '-',
                    'email' => $o->user?->email ?? '-',
                    'status' => $uiStatus, // <- status UI
                    'status_raw' => $o->status, // <- status asli DB (buat debug kalau perlu)
                    'total' => (int)($o->grand_total ?? 0),
                    'created_at' => $o->created_at,
                ];
            })
            ->filter();

        // orders custom
        $customOrders = CustomOrder::query()
            ->with('user:id,name,email')
            ->latest()
            ->get()
            ->map(function ($o) use ($status) {
                $uiStatus = $this->normalizeStatus($o->status);

                if ($status && $uiStatus !== $status) return null;

                return (object)[
                    'type' => 'custom',
                    'id' => $o->id,
                    'code' => 'CUSTOM-'.$o->id,
                    'customer' => $o->user?->name ?? '-',
                    'email' => $o->user?->email ?? '-',
                    'status' => $uiStatus,
                    'status_raw' => $o->status,
                    'total' => 0, // custom_orders belum ada total
                    'created_at' => $o->created_at,
                ];
            })
            ->filter();

        $orders = $productOrders->concat($customOrders)
            ->sortByDesc('created_at')
            ->values();

        return view('admin.orders.index', compact('orders', 'status'));
    }

    /**
     * Form create hanya untuk produk jadi (orders)
     */
    public function create()
    {
        $users = User::query()->select('id', 'name', 'email')->latest()->limit(200)->get();
        $products = Product::query()->select('id', 'name', 'price')->latest()->limit(200)->get();

        return view('admin.orders.create', compact('users', 'products'));
    }

    /**
     * Store order produk jadi (orders) - MULTI ITEM
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'status'  => ['required', 'in:pending,in_production,shipped,completed'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
            'items.*.price' => ['nullable', 'integer', 'min:0'],
        ]);

        $subtotal = 0;
        $computed = [];

        foreach ($data['items'] as $row) {
            $product = Product::findOrFail($row['product_id']);
            $qty = (int) $row['qty'];

            $price = (isset($row['price']) && $row['price'] !== null && $row['price'] !== '')
                ? (int) $row['price']
                : (int) ($product->price ?? 0);

            $total = $qty * $price;
            $subtotal += $total;

            $computed[] = compact('product', 'qty', 'price', 'total');
        }

        $order = Order::create([
            'user_id' => $data['user_id'],
            'order_number' => $this->generateOrderNumber(),
            'status' => $data['status'],
            'subtotal' => $subtotal,
            'shipping_cost' => 0,
            'grand_total' => $subtotal,
            'paid_at' => null,
        ]);

        foreach ($computed as $c) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $c['product']->id,
                'qty' => $c['qty'],
                'price' => $c['price'],
                'total' => $c['total'],
            ]);
        }

        return redirect()->route('admin.orders.show', ['type' => 'product', 'id' => $order->id])
            ->with('success', 'Order berhasil dibuat.');
    }

    /**
     * Detail order (product/custom)
     */
    public function show(string $type, int $id)
    {
        if ($type === 'product') {
            $order = Order::with(['user', 'items.product'])->findOrFail($id);
        } elseif ($type === 'custom') {
            $order = CustomOrder::query()->with('user')->findOrFail($id);
        } else {
            abort(404);
        }

        return view('admin.orders.show', compact('order', 'type'));
    }

    /**
     * Update status untuk product & custom (SENGAJA DIBUAT SIMPLE: BOLEH LONCAT)
     * Dropdown hanya 4 status utama.
     * cancelled tetap bisa muncul dari data lama, tapi tidak kita sediakan di dropdown.
     */
    public function updateStatus(Request $request, string $type, int $id)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,in_production,shipped,completed'],
        ]);

        if ($type === 'product') {
            $order = Order::findOrFail($id);
        } elseif ($type === 'custom') {
            $order = CustomOrder::findOrFail($id);
        } else {
            abort(404);
        }

        $order->update(['status' => $data['status']]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    private function generateOrderNumber(): string
    {
        return 'DL-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    }
}
