<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomItem;
use Illuminate\Http\Request;

class AdminCustomItemController extends Controller
{
    public function index()
    {
        $items = CustomItem::latest()->paginate(10);
        return view('admin.custom-items.index', compact('items'));
    }

    public function create()
    {
        return view('admin.custom-items.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:80',
            'slug'      => 'required|string|max:80|unique:custom_items,slug',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        CustomItem::create($data);

        return redirect()
            ->route('admin.custom-items.index')
            ->with('message', 'Custom item berhasil ditambah.');
    }

    public function edit(CustomItem $custom_item)
    {
        return view('admin.custom-items.edit', ['item' => $custom_item]);
    }

    public function update(Request $request, CustomItem $custom_item)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:80',
            'slug'      => 'required|string|max:80|unique:custom_items,slug,' . $custom_item->id,
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $custom_item->update($data);

        return redirect()
            ->route('admin.custom-items.index')
            ->with('message', 'Custom item berhasil diupdate.');
    }

    public function destroy(CustomItem $custom_item)
    {
        $custom_item->delete();

        return redirect()
            ->route('admin.custom-items.index')
            ->with('message', 'Custom item berhasil dihapus.');
    }
}
