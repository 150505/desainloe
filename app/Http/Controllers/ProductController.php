<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $products = Product::query()
            ->when($q, fn($query) => $query
                ->where('name', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")
            )
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $cart = session('cart', []);

        return view('products.index', compact('products', 'q', 'cart'));
    }

    public function show(Product $product)
    {
        $cart = session('cart', []);
        return view('products.show', compact('product', 'cart'));
    }
}
