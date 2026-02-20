<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomOrder;


class CustomOrderController extends Controller
{
    public function index()
    {
        return view('custom.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product' => 'required|in:kaos,kemeja,polo_shirt,hoodie,jaket,celana,tote_bag,pouch,produk_kain_lain,seragam',

            'size'    => 'nullable|in:S,M,L,XL,XXL',

            'color'   => 'required|string|max:30',
            'qty'     => 'required|integer|min:1|max:999',
            'note'    => 'nullable|string|max:500',
            'design'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $path = $request->file('design')->store('custom-designs', 'public');

        $request->session()->put('custom_order', [
            'product' => $validated['product'],
            'size'    => $validated['size'] ?? null,
            'color'   => $validated['color'],
            'qty'     => $validated['qty'],
            'note'    => $validated['note'] ?? '',
            'file'    => $path,
        ]);

        return redirect()->route('custom.index')
            ->with('message', 'File berhasil diupload. Lanjutkan ke WhatsApp ya.');
    }

    public function whatsapp(Request $request)
    {
        $data = $request->session()->get('custom_order');

        if (!$data) {
            return redirect()->route('custom.index')
                ->with('message', 'Isi form custom dulu ya sebelum ke WhatsApp.');
        }

        $labelMap = [
            'kaos' => 'Kaos',
            'kemeja' => 'Kemeja',
            'polo_shirt' => 'Polo Shirt',
            'hoodie' => 'Hoodie',
            'jaket' => 'Jaket',
            'celana' => 'Celana',
            'tote_bag' => 'Tote Bag',
            'pouch' => 'Pouch (Dompet)',
            'produk_kain_lain' => 'Produk kain lainnya',
            'seragam' => 'Seragam',
        ];

        $productLabel = $labelMap[$data['product']] ?? $data['product'];
        $fileUrl = asset('storage/' . $data['file']);

        $lines = [
            "Halo DesainLoe, saya ingin Custom Order.",
            "Produk: {$productLabel}",
            "Ukuran: " . (!empty($data['size']) ? $data['size'] : '-'),
            "Warna: {$data['color']}",
            "Qty: {$data['qty']}",
            "Catatan: " . ($data['note'] !== '' ? $data['note'] : '-'),
            "File desain: {$fileUrl}",
        ];

        $text = rawurlencode(implode("\n", $lines));

        $phone = "6282315577167";

        return redirect("https://wa.me/{$phone}?text={$text}");
    }
}
