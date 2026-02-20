<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class AdminFaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::latest()->paginate(10);
        return view('admin.faqs.index', compact('faqs'));
    }

    public function create()
    {
        return view('admin.faqs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:200',
            'answer'   => 'required|string|max:1000',
            'is_active'=> 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        Faq::create($data);

        return redirect()
            ->route('admin.faqs.index')
            ->with('message', 'FAQ berhasil ditambah.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $data = $request->validate([
            'question' => 'required|string|max:200',
            'answer'   => 'required|string|max:1000',
            'is_active'=> 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $faq->update($data);

        return redirect()
            ->route('admin.faqs.index')
            ->with('message', 'FAQ berhasil diupdate.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()
            ->route('admin.faqs.index')
            ->with('message', 'FAQ berhasil dihapus.');
    }
}
