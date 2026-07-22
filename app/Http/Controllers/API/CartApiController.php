<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;

class CartApiController extends Controller
{
    /**
     * Menampilkan semua cart milik user login
     */
    public function index(Request $request)
    {
        $cart = Cart::with('product')
            ->where('user_id', $request->user()->id)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $cart
        ]);
    }

    /**
     * Tambah produk ke cart
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $validated['product_id'])
            ->first();

        if ($cart) {

            // Kalau produk sudah ada, tambah quantity
            $cart->quantity += $validated['quantity'];
            $cart->save();

        } else {

            // Kalau belum ada, buat baru
            $cart = Cart::create([
                'user_id' => $request->user()->id,
                'product_id' => $validated['product_id'],
                'quantity' => $validated['quantity'],
            ]);

        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke cart.',
            'data' => $cart
        ]);
    }

    /**
     * Update quantity
     */
    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id != $request->user()->id) {

            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);

        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart->update([
            'quantity' => $validated['quantity']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cart berhasil diperbarui.',
            'data' => $cart
        ]);
    }

    /**
     * Hapus item cart
     */
    public function destroy(Request $request, Cart $cart)
    {
        if ($cart->user_id != $request->user()->id) {

            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);

        }

        $cart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus dari cart.'
        ]);
    }

    /**
     * Kosongkan seluruh cart
     */
    public function clear(Request $request)
    {
        Cart::where(
            'user_id',
            $request->user()->id
        )->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart berhasil dikosongkan.'
        ]);
    }
}