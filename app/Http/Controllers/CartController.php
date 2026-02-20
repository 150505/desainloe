<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($data['product_id']);

        $cart = session('cart', []);

        // key = product_id
        $id = (string) $product->id;

        if (!isset($cart[$id])) {
            $cart[$id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'qty' => 0,
            ];
        }

        $cart[$id]['qty'] += (int) $data['qty'];

        session(['cart' => $cart]);

        return back()->with('message', 'Produk ditambahkan ke cart.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required',
            'qty' => 'required|integer|min:1'
        ]);

        $cart = session('cart', []);
        $id = (string) $data['product_id'];

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = (int) $data['qty'];
            session(['cart' => $cart]);
        }

        return back();
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required'
        ]);

        $cart = session('cart', []);
        $id = (string) $data['product_id'];

        unset($cart[$id]);
        session(['cart' => $cart]);

        return back();
    }

public function buyNow(Request $request)
{
    $data = $request->validate([
        'product_id' => ['required', 'exists:products,id'],
        'qty' => ['required', 'integer', 'min:1'],
    ]);

    $product = Product::findOrFail($data['product_id']);
    $qty = (int) $data['qty'];

    // ✅ ambil nomor WA dari env biar gampang ganti
    $phone = config('services.whatsapp.phone');

    // fallback kalau belum diset
    if (!$phone) {
        $phone = '6282315577167';
    }

    $subtotal = $product->price * $qty;

    $text =
        "Halo DesainLoe 👋\n".
        "Saya mau *Buy Now*:\n\n".
        "Produk: {$product->name}\n".
        "Qty: {$qty}\n".
        "Harga: Rp " . number_format($product->price, 0, ',', '.') . "\n".
        "Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "\n\n".
        "Terima kasih.";

    $url = "https://wa.me/{$phone}?text=" . urlencode($text);

    return redirect()->away($url);
}

    public function clear()
    {
        session()->forget('cart');
        return back();
    }
}
