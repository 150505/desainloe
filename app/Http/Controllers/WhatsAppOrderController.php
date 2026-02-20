<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WhatsAppOrderController extends Controller
{
    public function order(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('products.index')->with('message', 'Cart masih kosong.');
        }

        $total = 0;
        $lines = [];

        $lines[] = "Halo Admin DesainLoe 👋";
        $lines[] = "Saya mau pesan produk berikut:";
        $lines[] = "";

        $no = 1;
        foreach ($cart as $item) {
            $name = $item['name'] ?? 'Produk';
            $qty  = (int) ($item['qty'] ?? 1);
            $price = (int) ($item['price'] ?? 0);

            $subtotal = $price * $qty;
            $total += $subtotal;

            $lines[] = $no . ". " . $name;
            $lines[] = "   Qty: " . $qty;
            $lines[] = "   Harga: Rp " . number_format($price, 0, ',', '.');
            $lines[] = "   Subtotal: Rp " . number_format($subtotal, 0, ',', '.');
            $lines[] = "";
            $no++;
        }

        $lines[] = "Total: Rp " . number_format($total, 0, ',', '.');
        $lines[] = "";
        $lines[] = "Nama: " . (auth()->check() ? auth()->user()->name : '-');
        $lines[] = "Terima kasih 🙏";

        $text = implode("\n", $lines);

        // nomor WA admin (isi di .env)
        $wa = env('WA_ADMIN', '6282315577167');

        $url = "https://wa.me/{$wa}?text=" . urlencode($text);
        return redirect()->away($url);
    }
}
