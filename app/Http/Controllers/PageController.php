<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;

class PageController extends Controller
{
    public function faq()
    {
        $faqs = Faq::where('is_active', true)
                    ->orderBy('id')
                    ->get();

        return view('pages.faq', compact('faqs'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactWhatsapp(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'email' => 'nullable|email|max:120',
            'message' => 'required|string|max:500',
        ]);

        $phone = "6282315577167";

        $text =
            "Halo DesainLoe 👋%0A".
            "Nama: {$data['name']}%0A".
            "Email: ".($data['email'] ?? '-')."%0A%0A".
            "Pesan:%0A{$data['message']}";

        return redirect("https://wa.me/{$phone}?text={$text}");
    }
}
